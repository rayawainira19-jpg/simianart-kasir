<?php

namespace App\Support;

use ZipArchive;

/**
 * Penulis file .xlsx sederhana (multi-sheet) tanpa pustaka eksternal.
 * Menghasilkan Office Open XML yang dibuka Excel/LibreOffice/Google Sheets.
 * Sel teks ditulis sebagai inlineStr sehingga tidak perlu sharedStrings.
 */
class TulisXlsx
{
    /** @var array<int, array{name: string, cols: array<int, float>, rows: array<int, array<int, array{t: string, v: string|int|float|null, g: int}>>}> */
    private array $sheets = [];

    public function __construct()
    {
        if (! class_exists(ZipArchive::class)) {
            abort(500, 'Ekstensi PHP zip tidak tersedia di server.');
        }
    }

    /** Mulai sheet baru; $lebarKolom berupa array lebar huruf per kolom, mis. [12, 18, 10]. */
    public function sheet(string $nama, array $lebarKolom = []): void
    {
        $this->sheets[] = [
            'name' => $this->namaSheetAman($nama),
            'cols' => array_values($lebarKolom),
            'rows' => [],
        ];
    }

    /** Tambah baris ke sheet terakhir. $sel: nilai scalar atau array [nilai, gaya]. */
    public function baris(array $sel): void
    {
        $cells = [];
        foreach (array_values($sel) as $i => $nilai) {
            $gaya = 0;
            if (is_array($nilai)) {
                [$nilai, $gaya] = $nilai;
            }

            $isAngka = is_int($nilai) || is_float($nilai)
                || (is_string($nilai) && $nilai !== '' && is_numeric($nilai) && ! str_starts_with($nilai, '0'));

            if ($isAngka) {
                $cells[] = ['t' => 'n', 'v' => 0 + $nilai, 'g' => $gaya];
            } else {
                $cells[] = ['t' => 's', 'v' => (string) $nilai, 'g' => $gaya];
            }
        }

        $this->sheets[count($this->sheets) - 1]['rows'][] = $cells;
    }

    /** Tulis file ke path tujuan. */
    public function simpan(string $path): void
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Tidak dapat membuat berkas Excel.');
        }

        $zip->addFromString('[Content_Types].xml', $this->xmlContentTypes());
        $zip->addFromString('_rels/.rels', $this->xmlRelsRoot());
        $zip->addFromString('xl/workbook.xml', $this->xmlWorkbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->xmlWorkbookRels());
        $zip->addFromString('xl/styles.xml', $this->xmlStyles());

        foreach ($this->sheets as $i => $sheet) {
            $zip->addFromString('xl/worksheets/sheet'.($i + 1).'.xml', $this->xmlSheet($sheet));
        }

        $zip->close();
    }

    private function namaSheetAman(string $nama): string
    {
        $nama = preg_replace('/[\\[\\]\\*\\?\\/:\\\\]/', ' ', $nama) ?? $nama;

        return mb_substr(trim($nama), 0, 31);
    }

    private function xmlContentTypes(): string
    {
        $override = '';
        foreach ($this->sheets as $i => $sheet) {
            $override .= '<Override PartName="/xl/worksheets/sheet'.($i + 1)
                .'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .$override
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function xmlRelsRoot(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function xmlWorkbook(): string
    {
        $sheets = '';
        foreach ($this->sheets as $i => $sheet) {
            $sheets .= '<sheet name="'.htmlspecialchars($sheet['name'], ENT_XML1)
                .'" sheetId="'.($i + 1).'" r:id="rId'.($i + 1).'"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'.$sheets.'</sheets></workbook>';
    }

    private function xmlWorkbookRels(): string
    {
        $rels = '';
        foreach ($this->sheets as $i => $sheet) {
            $rels .= '<Relationship Id="rId'.($i + 1).'" '
                .'Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" '
                .'Target="worksheets/sheet'.($i + 1).'.xml"/>';
        }
        $rels .= '<Relationship Id="rId'.(count($this->sheets) + 1).'" '
            .'Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" '
            .'Target="styles.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .$rels.'</Relationships>';
    }

    /**
     * Gaya sel: 0 normal, 1 judul (bold 12), 2 kepala tabel (bold, putih, latar navy),
     * 3 teks wrap, 4 angka ribuan, 5 angka ribuan bold (total), 6 teks bold (total),
     * 7 latar kuning lembut, 8 teks abu kecil.
     */
    private function xmlStyles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0"/></numFmts>'
            .'<fonts count="6">'
            .'<font><sz val="10"/><name val="Segoe UI"/></font>'
            .'<font><b/><sz val="12"/><name val="Segoe UI"/></font>'
            .'<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>'
            .'<font><b/><sz val="10"/><name val="Segoe UI"/></font>'
            .'<font><sz val="10"/><color rgb="FF5A6472"/><name val="Segoe UI"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFB42318"/><name val="Segoe UI"/></font>'
            .'</fonts>'
            .'<fills count="5">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF14181F"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFDF6E7"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFF2F6FF"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border><left style="thin"><color rgb="FFE4E7EC"/></left><right style="thin"><color rgb="FFE4E7EC"/></right>'
            .'<top style="thin"><color rgb="FFE4E7EC"/></top><bottom style="thin"><color rgb="FFE4E7EC"/></bottom><diagonal/></border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="9">'
            // 0: normal
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            // 1: judul
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            // 2: kepala tabel
            .'<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            .'<alignment vertical="center" wrapText="1"/></xf>'
            // 3: teks normal bergaris (sel tabel)
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1">'
            .'<alignment vertical="center"/></xf>'
            // 4: angka ribuan
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1">'
            .'<alignment horizontal="right" vertical="center"/></xf>'
            // 5: angka ribuan bold + latar kuning (total)
            .'<xf numFmtId="164" fontId="3" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            .'<alignment horizontal="right" vertical="center"/></xf>'
            // 6: teks bold + latar kuning (total)
            .'<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            .'<alignment vertical="center"/></xf>'
            // 7: teks wrap
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1">'
            .'<alignment vertical="center" wrapText="1"/></xf>'
            // 8: keterangan abu kecil
            .'<xf numFmtId="0" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    /** @param array{name: string, cols: array<int, float>, rows: array} $sheet */
    private function xmlSheet(array $sheet): string
    {
        $rowsXml = '';
        foreach ($sheet['rows'] as $r => $cells) {
            $rowXml = '';
            foreach ($cells as $c => $cell) {
                $ref = $this->hurufKolom($c).($r + 1);
                if ($cell['t'] === 'n') {
                    $rowXml .= '<c r="'.$ref.'" s="'.$cell['g'].'"><v>'
                        .htmlspecialchars((string) $cell['v'], ENT_XML1).'</v></c>';
                } else {
                    $rowXml .= '<c r="'.$ref.'" s="'.$cell['g'].'" t="inlineStr"><is><t xml:space="preserve">'
                        .htmlspecialchars((string) $cell['v'], ENT_XML1).'</t></is></c>';
                }
            }
            $rowsXml .= '<row r="'.($r + 1).'">'.$rowXml.'</row>';
        }

        $colsXml = '';
        foreach ($sheet['cols'] as $i => $lebar) {
            $colsXml .= '<col min="'.($i + 1).'" max="'.($i + 1).'" width="'.$lebar.'" customWidth="1"/>';
        }

        // Baris kepala dibekukan agar tetap terlihat saat digulir.
        $view = count($sheet['rows']) > 1
            ? '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            : '<sheetViews><sheetView workbookViewId="0"/></sheetViews>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .$view
            .($colsXml !== '' ? '<cols>'.$colsXml.'</cols>' : '')
            .'<sheetData>'.$rowsXml.'</sheetData>'
            .'</worksheet>';
    }

    private function hurufKolom(int $index): string
    {
        $huruf = '';
        $index += 1;
        while ($index > 0) {
            $sisa = ($index - 1) % 26;
            $huruf = chr(65 + $sisa).$huruf;
            $index = intdiv($index - 1, 26);
        }

        return $huruf;
    }
}
