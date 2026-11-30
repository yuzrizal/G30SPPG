<?php

namespace App\Support;

class XlsxWriter
{
    /**
     * Build a genuine .xlsx (OOXML) workbook binary in memory using raw DEFLATE (zlib).
     *
     * @param  array<int, array<int, array{v: string|int|float, s?: int, n?: bool}|string|int|float>>  $rows
     * @param  array<int, float>  $colWidths
     */
    public static function build(string $sheetName, array $rows, array $colWidths = []): string
    {
        $safeSheet = htmlspecialchars(mb_substr($sheetName, 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $files = [
            '[Content_Types].xml'        => self::contentTypesXml(),
            '_rels/.rels'                => self::relsXml(),
            'xl/workbook.xml'            => self::workbookXml($safeSheet),
            'xl/_rels/workbook.xml.rels' => self::workbookRelsXml(),
            'xl/styles.xml'              => self::stylesXml(),
            'xl/worksheets/sheet1.xml'   => self::sheetXml($rows, $colWidths),
        ];

        return self::zip($files);
    }

    private static function colLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }

        return $letter;
    }

    private static function esc(string $text): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function sheetXml(array $rows, array $colWidths): string
    {
        $colsXml = '';
        if ($colWidths !== []) {
            $colsXml = '<cols>';
            foreach ($colWidths as $idx => $width) {
                $colNum = $idx + 1;
                $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$width}\" customWidth=\"1\"/>";
            }
            $colsXml .= '</cols>';
        }

        $rowsXml = '';
        foreach ($rows as $rIdx => $row) {
            $rNum = $rIdx + 1;
            $rowsXml .= "<row r=\"{$rNum}\">";
            foreach ($row as $cIdx => $cell) {
                $ref = self::colLetter($cIdx) . $rNum;
                if (is_array($cell)) {
                    $val = $cell['v'] ?? '';
                    $style = (int) ($cell['s'] ?? 0);
                    $isNum = (bool) ($cell['n'] ?? (is_int($val) || is_float($val)));
                } else {
                    $val = $cell;
                    $style = 0;
                    $isNum = is_int($val) || is_float($val);
                }

                if ($isNum) {
                    $num = (float) $val;
                    $rowsXml .= "<c r=\"{$ref}\" s=\"{$style}\"><v>{$num}</v></c>";
                } else {
                    $text = self::esc((string) $val);
                    $rowsXml .= "<c r=\"{$ref}\" t=\"inlineStr\" s=\"{$style}\"><is><t>{$text}</t></is></c>";
                }
            }
            $rowsXml .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '</worksheet>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0"/></numFmts>'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0C3B5C"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFDBE8EE"/></left><right style="thin"><color rgb="FFDBE8EE"/></right><top style="thin"><color rgb="FFDBE8EE"/></top><bottom style="thin"><color rgb="FFDBE8EE"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="6">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="1" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private static function workbookXml(string $sheetName): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . "<sheets><sheet name=\"{$sheetName}\" sheetId=\"1\" r:id=\"rId1\"/></sheets>"
            . '</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private static function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    /**
     * @param  array<string, string>  $entries
     */
    private static function zip(array $entries): string
    {
        $data = '';
        $cd = '';
        $offset = 0;
        $count = 0;

        foreach ($entries as $name => $content) {
            $crc = crc32($content);
            $uncompressedSize = strlen($content);
            $compressed = gzdeflate($content, 6);
            $compressedSize = strlen($compressed);
            $nameLen = strlen($name);

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034B50, // local file header signature
                20,         // version needed to extract
                0,          // general purpose bit flag
                8,          // compression method (DEFLATE)
                0,          // last mod file time
                0,          // last mod file date
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLen,
                0           // extra field length
            );

            $data .= $localHeader . $name . $compressed;

            $cd .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50, // central file header signature
                20,         // version made by
                20,         // version needed to extract
                0,          // general purpose bit flag
                8,          // compression method (DEFLATE)
                0,          // last mod file time
                0,          // last mod file date
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLen,
                0,          // extra field length
                0,          // file comment length
                0,          // disk number start
                0,          // internal file attributes
                0,          // external file attributes
                $offset     // relative offset of local header
            ) . $name;

            $offset = strlen($data);
            $count++;
        }

        $eocd = pack(
            'VvvvvVVv',
            0x06054B50, // end of central dir signature
            0,          // number of this disk
            0,          // disk where central directory starts
            $count,     // entries on this disk
            $count,     // total entries
            strlen($cd),
            $offset,
            0           // comment length
        );

        return $data . $cd . $eocd;
    }
}
