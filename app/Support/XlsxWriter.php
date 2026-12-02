<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Penulis berkas Excel (.xlsx) sederhana tanpa paket tambahan (memakai ekstensi zip bawaan PHP).
 * Baris pertama setiap sheet dianggap judul kolom (tebal + latar emas).
 */
class XlsxWriter
{
    /** @var array<int, array{0: string, 1: array, 2: array}> */
    private array $sheets = [];

    public function sheet(string $nama, array $rows, array $lebar = []): static
    {
        $nama = preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', $nama);
        $this->sheets[] = [mb_substr($nama, 0, 31), $rows, $lebar];

        return $this;
    }

    public function simpan(string $path): void
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP zip belum aktif (aktifkan extension=zip di php.ini).');
        }
        if (! $this->sheets) {
            $this->sheets[] = ['Sheet1', [], []];
        }

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Tidak dapat membuat berkas Excel.');
        }

        $h = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $override = '';
        $sheetTags = '';
        $rels = '';

        foreach ($this->sheets as $i => [$nama, $rows, $lebar]) {
            $n = $i + 1;
            $override .= '<Override PartName="/xl/worksheets/sheet' . $n . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $sheetTags .= '<sheet name="' . self::esc($nama) . '" sheetId="' . $n . '" r:id="rId' . $n . '"/>';
            $rels .= '<Relationship Id="rId' . $n . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $n . '.xml"/>';
            $zip->addFromString('xl/worksheets/sheet' . $n . '.xml', $this->xmlSheet($rows, $lebar));
        }
        $rels .= '<Relationship Id="rId' . (count($this->sheets) + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $zip->addFromString('[Content_Types].xml', $h
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $override . '</Types>');

        $zip->addFromString('_rels/.rels', $h
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', $h
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetTags . '</sheets></workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', $h
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $rels . '</Relationships>');

        $zip->addFromString('xl/styles.xml', $h
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFD4AF37"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '<xf numFmtId="3" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            . '</cellXfs></styleSheet>');

        $zip->close();
    }

    private function xmlSheet(array $rows, array $lebar): string
    {
        $x = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';

        if ($lebar) {
            $x .= '<cols>';
            foreach (array_values($lebar) as $i => $w) {
                $n = $i + 1;
                $x .= '<col min="' . $n . '" max="' . $n . '" width="' . $w . '" customWidth="1"/>';
            }
            $x .= '</cols>';
        }

        $x .= '<sheetData>';
        foreach (array_values($rows) as $ri => $row) {
            $r = $ri + 1;
            $x .= '<row r="' . $r . '">';
            foreach (array_values($row) as $ci => $v) {
                $ref = self::kol($ci) . $r;
                $head = $ri === 0;
                if (is_int($v) || is_float($v)) {
                    $x .= '<c r="' . $ref . '" s="' . ($head ? 1 : 2) . '"><v>' . $v . '</v></c>';
                } elseif ($v === null || $v === '') {
                    $x .= '<c r="' . $ref . '"' . ($head ? ' s="1"' : '') . '/>';
                } else {
                    $x .= '<c r="' . $ref . '" t="inlineStr"' . ($head ? ' s="1"' : '') . '><is><t xml:space="preserve">'
                        . self::esc((string) $v) . '</t></is></c>';
                }
            }
            $x .= '</row>';
        }

        return $x . '</sheetData></worksheet>';
    }

    private static function kol(int $i): string
    {
        $s = '';
        $i++;
        while ($i > 0) {
            $m = ($i - 1) % 26;
            $s = chr(65 + $m) . $s;
            $i = intdiv($i - 1, 26);
        }

        return $s;
    }

    private static function esc(string $v): string
    {
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $v);

        return htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
