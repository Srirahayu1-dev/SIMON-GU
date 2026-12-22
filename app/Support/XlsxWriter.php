<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

// Penulis berkas Excel (.xlsx) sederhana, tanpa pustaka tambahan. Memerlukan ekstensi zip PHP.
class XlsxWriter
{
    /**
     * @param array $lembar Daftar lembar: ['nama' => string, 'baris' => array of array, 'tebal' => array nomor baris (mulai 0) yang dicetak tebal]
     * @return string Lokasi berkas sementara (.xlsx)
     */
    public static function buatBerkas(array $lembar): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi zip PHP belum aktif.');
        }

        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();

        if ($zip->open($path, ZipArchive::OVERWRITE | ZipArchive::CREATE) !== true) {
            throw new RuntimeException('Berkas Excel gagal dibuat.');
        }

        $jumlah = count($lembar);
        $override = '';
        $daftarSheet = '';
        $relasi = '';

        foreach (array_values($lembar) as $i => $s) {
            $no = $i + 1;
            $override .= '<Override PartName="/xl/worksheets/sheet' . $no . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $daftarSheet .= '<sheet name="' . self::esc(self::namaLembar($s['nama'])) . '" sheetId="' . $no . '" r:id="rId' . $no . '"/>';
            $relasi .= '<Relationship Id="rId' . $no . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $no . '.xml"/>';
            $zip->addFromString('xl/worksheets/sheet' . $no . '.xml', self::xmlLembar($s['baris'], $s['tebal'] ?? [0]));
        }

        $relasi .= '<Relationship Id="rId' . ($jumlah + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $kepala = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

        $zip->addFromString('[Content_Types].xml', $kepala
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $override . '</Types>');

        $zip->addFromString('_rels/.rels', $kepala
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', $kepala
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $daftarSheet . '</sheets></workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', $kepala
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $relasi . '</Relationships>');

        $zip->addFromString('xl/styles.xml', $kepala
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>');

        $zip->close();

        return $path;
    }

    private static function xmlLembar(array $baris, array $tebal): string
    {
        $lebar = [];
        $xml = '';

        foreach (array_values($baris) as $r => $kolom) {
            $xml .= '<row r="' . ($r + 1) . '">';
            $gaya = in_array($r, $tebal, true) ? ' s="1"' : '';

            foreach (array_values($kolom) as $c => $nilai) {
                $ref = self::namaKolom($c) . ($r + 1);

                if ($nilai === null || $nilai === '') {
                    if ($gaya !== '') {
                        $xml .= '<c r="' . $ref . '"' . $gaya . '/>';
                    }
                    continue;
                }

                if (is_int($nilai) || is_float($nilai)) {
                    $xml .= '<c r="' . $ref . '"' . $gaya . '><v>' . $nilai . '</v></c>';
                    $panjang = strlen((string) $nilai);
                } else {
                    $teks = self::bersihkan((string) $nilai);
                    $xml .= '<c r="' . $ref . '"' . $gaya . ' t="inlineStr"><is><t xml:space="preserve">'
                          . self::esc($teks) . '</t></is></c>';
                    $panjang = mb_strlen($teks);
                }

                $lebar[$c] = max($lebar[$c] ?? 8, min($panjang + 2, 60));
            }

            $xml .= '</row>';
        }

        $kolomXml = '';
        foreach ($lebar as $c => $w) {
            $kolomXml .= '<col min="' . ($c + 1) . '" max="' . ($c + 1) . '" width="' . $w . '" customWidth="1"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . ($kolomXml !== '' ? '<cols>' . $kolomXml . '</cols>' : '')
            . '<sheetData>' . $xml . '</sheetData></worksheet>';
    }

    // 0 => A, 25 => Z, 26 => AA
    private static function namaKolom(int $i): string
    {
        $nama = '';
        $i++;
        while ($i > 0) {
            $sisa = ($i - 1) % 26;
            $nama = chr(65 + $sisa) . $nama;
            $i = intdiv($i - 1, 26);
        }

        return $nama;
    }

    private static function namaLembar(string $nama): string
    {
        $nama = preg_replace('/[\[\]:*?\/\\\\]/', ' ', $nama);

        return mb_substr($nama, 0, 31);
    }

    private static function bersihkan(string $teks): string
    {
        return preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $teks) ?? '';
    }

    private static function esc(string $teks): string
    {
        return htmlspecialchars($teks, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}