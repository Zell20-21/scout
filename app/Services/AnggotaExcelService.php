<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class AnggotaExcelService
{
    /**
     * Kolom resmi untuk template dan impor sesuai jenis anggota (MUDA / DEWASA).
     *
     * @return list<string>
     */
    public function columnsFor(string $jenis): array
    {
        $common = [
            'Kecamatan',
            'Desa / Kelurahan',
            'Kwartir',
            'Nomor Anggota',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Email',
            'Telpon',
            'Status',
            'Jenjang',
        ];

        if (strtoupper($jenis) === 'DEWASA') {
            return [
                ...$common,
                'Unit Tugas',
                'Masa Bakti',
                'Pendidikan Kepramukaan',
                'Keterangan',
            ];
        }

        return [
            ...$common,
            'Gudep',
            'Tahun Masuk',
            'Tingkat SKU',
            'Jumlah SKK',
            'Keterangan',
        ];
    }

    /**
     * Kolom default (Anggota Muda) untuk kompatibilitas.
     *
     * @return list<string>
     */
    public function columns(): array
    {
        return $this->columnsFor('MUDA');
    }

    /**
     * Buat file Excel (.xlsx) kosong yang hanya berisi baris header kolom
     * beserta dropdown validasi data dari database pada sheet Referensi.
     *
     * @param  array{kwartirs?: list<string>, gudeps?: list<string>, levels?: list<string>, kecamatans?: list<string>, kels?: list<string>, skus?: list<string>}  $dropdownOptions
     */
    public function generateEmptyTemplate(string $jenis, array $dropdownOptions = []): string
    {
        $sheetName = strtoupper($jenis) === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda';
        $columns = $this->columnsFor($jenis);

        $kwartirs = array_values(array_filter(array_map('trim', $dropdownOptions['kwartirs'] ?? [])));
        $gudeps = array_values(array_filter(array_map('trim', $dropdownOptions['gudeps'] ?? [])));
        $levels = array_values(array_filter(array_map('trim', $dropdownOptions['levels'] ?? [])));
        $kecamatans = array_values(array_filter(array_map('trim', $dropdownOptions['kecamatans'] ?? [])));
        $kels = array_values(array_filter(array_map('trim', $dropdownOptions['kels'] ?? [])));
        $skus = array_values(array_filter(array_map('trim', $dropdownOptions['skus'] ?? [])));

        $tempPath = tempnam(sys_get_temp_dir(), 'anggota_tpl_');
        if ($tempPath === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk template Excel.');
        }

        $xlsxPath = $tempPath.'.xlsx';
        @unlink($tempPath);

        $zip = new ZipArchive;
        if ($zip->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal mengemas file template Excel (.xlsx).');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbookXml($sheetName));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->buildStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->buildSheetXml($jenis, $columns, [
            'kwartirs' => count($kwartirs),
            'gudeps' => count($gudeps),
            'levels' => count($levels),
            'kecamatans' => count($kecamatans),
            'kels' => count($kels),
            'skus' => count($skus),
        ]));
        $zip->addFromString('xl/worksheets/sheet2.xml', $this->buildReferenceSheetXml($kwartirs, $gudeps, $levels, $kecamatans, $skus, $kels));
        $zip->close();

        return $xlsxPath;
    }

    /**
     * Parse file Excel (.xlsx) atau CSV menjadi daftar baris asosiatif.
     *
     * @return list<array<string, string>>
     */
    public function parseUploadedFile(UploadedFile $file): array
    {
        return $this->parseUploadedFileWithMeta($file)['rows'];
    }

    /**
     * Parse file Excel (.xlsx) atau CSV beserta deteksi jenis template (MUDA / DEWASA).
     *
     * @return array{detected_jenis: ?string, rows: list<array<string, string>>}
     */
    public function parseUploadedFileWithMeta(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if ($path === false || ! is_file($path)) {
            throw new RuntimeException('File yang diunggah tidak dapat dibaca.');
        }

        if (in_array($extension, ['csv', 'txt'], true)) {
            return [
                'detected_jenis' => null,
                'rows' => $this->parseCsv($path),
            ];
        }

        return $this->parseXlsxWithMeta($path);
    }

    /**
     * Konversi nilai sel tanggal Excel (serial number atau teks) ke Y-m-d.
     */
    public function normalizeDate(?string $raw): string
    {
        $value = trim((string) $raw);
        if ($value === '' || $value === '-') {
            return '2010-01-01';
        }

        if (is_numeric($value)) {
            $serial = (float) $value;
            if ($serial > 1 && $serial < 100000) {
                $unix = (int) round(($serial - 25569) * 86400);

                return gmdate('Y-m-d', $unix);
            }
        }

        $normalized = str_replace('/', '-', $value);
        $timestamp = strtotime($normalized);
        if ($timestamp !== false) {
            return date('Y-m-d', $timestamp);
        }

        return '2010-01-01';
    }

    /**
     * @return array{detected_jenis: ?string, rows: list<array<string, string>>}
     */
    private function parseXlsxWithMeta(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel (.xlsx) tidak valid atau rusak.');
        }

        try {
            $sharedStrings = $this->readSharedStrings($zip);
            $sheetXmlString = $this->readFirstWorksheetXml($zip);
            $workbookXmlString = $zip->getFromName('xl/workbook.xml');
        } finally {
            $zip->close();
        }

        if ($sheetXmlString === null) {
            throw new RuntimeException('Worksheet tidak ditemukan di dalam file Excel.');
        }

        $prevUseErrors = libxml_use_internal_errors(true);
        $sheetXml = simplexml_load_string($sheetXmlString, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        if (! $sheetXml instanceof SimpleXMLElement || ! isset($sheetXml->sheetData->row)) {
            throw new RuntimeException('Isi worksheet Excel tidak dapat dibaca.');
        }

        $matrix = [];
        foreach ($sheetXml->sheetData->row as $rowNode) {
            $rowNumber = (int) ($rowNode['r'] ?? (count($matrix) + 1));
            $rowValues = [];
            foreach ($rowNode->c as $cellNode) {
                $ref = (string) ($cellNode['r'] ?? '');
                $colIndex = $ref !== '' ? $this->columnRefToIndex($ref) : count($rowValues);
                $rowValues[$colIndex] = $this->extractCellValue($cellNode, $sharedStrings);
            }
            if ($rowValues !== []) {
                $maxCol = max(array_keys($rowValues));
                $denseRow = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $denseRow[] = trim((string) ($rowValues[$i] ?? ''));
                }
                if (implode('', $denseRow) !== '') {
                    $matrix[] = ['row_number' => $rowNumber, 'cells' => $denseRow];
                }
            }
        }

        $detectedJenis = $this->detectJenisFromSheet($matrix, is_string($workbookXmlString) ? $workbookXmlString : '');

        return [
            'detected_jenis' => $detectedJenis,
            'rows' => $this->mapMatrixToAssociativeRows($matrix),
        ];
    }

    /**
     * @param  list<array{row_number: int, cells: list<string>}>  $matrix
     */
    private function detectJenisFromSheet(array $matrix, string $workbookXmlString): ?string
    {
        if ($matrix !== []) {
            $firstRowText = strtoupper(implode(' ', $matrix[0]['cells']));
            if (str_contains($firstRowText, 'ANGGOTA MUDA')) {
                return 'MUDA';
            }
            if (str_contains($firstRowText, 'ANGGOTA DEWASA')) {
                return 'DEWASA';
            }
        }

        if ($workbookXmlString !== '') {
            $upperWorkbook = strtoupper($workbookXmlString);
            if (str_contains($upperWorkbook, 'ANGGOTA MUDA')) {
                return 'MUDA';
            }
            if (str_contains($upperWorkbook, 'ANGGOTA DEWASA')) {
                return 'DEWASA';
            }
        }

        return null;
    }

    /**
     * @return list<array<string, string>>
     */
    private function parseCsv(string $path): array
    {
        $content = file_get_contents($path);
        if ($content === false) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
        $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];
        $firstNonEmpty = '';
        foreach ($lines as $line) {
            if (trim($line) !== '') {
                $firstNonEmpty = $line;
                break;
            }
        }

        if ($firstNonEmpty === '') {
            return [];
        }

        $delimiter = substr_count($firstNonEmpty, ';') > substr_count($firstNonEmpty, ',') ? ';' : ',';
        $matrix = [];

        foreach ($lines as $lineIdx => $line) {
            if (trim($line) === '') {
                continue;
            }
            $parsed = str_getcsv($line, $delimiter);
            $cleaned = array_map(static fn (?string $cell): string => trim((string) $cell), $parsed);
            if (implode('', $cleaned) !== '') {
                $matrix[] = ['row_number' => $lineIdx + 1, 'cells' => $cleaned];
            }
        }

        return $this->mapMatrixToAssociativeRows($matrix);
    }

    /**
     * @param  list<array{row_number: int, cells: list<string>}>  $matrix
     * @return list<array<string, string>>
     */
    private function mapMatrixToAssociativeRows(array $matrix): array
    {
        if (count($matrix) < 2) {
            return [];
        }

        $headerIndex = 0;
        foreach ($matrix as $idx => $candidateRow) {
            $lowered = array_map(static fn (string $cell): string => strtolower(trim($cell)), $candidateRow['cells']);
            if (
                in_array('nama lengkap', $lowered, true)
                || in_array('name_anggota', $lowered, true)
                || in_array('nomor anggota', $lowered, true)
            ) {
                $headerIndex = $idx;
                break;
            }
        }

        $dataRows = array_slice($matrix, $headerIndex + 1);
        if ($dataRows === []) {
            return [];
        }

        $rawHeaders = $matrix[$headerIndex]['cells'];
        $headers = array_map(static fn (string $header): string => strtolower(trim($header)), $rawHeaders);

        $rows = [];
        foreach ($dataRows as $entry) {
            $assoc = ['_row_number' => (string) $entry['row_number']];
            $hasValue = false;
            foreach ($headers as $idx => $header) {
                if ($header === '') {
                    continue;
                }
                $cellVal = trim((string) ($entry['cells'][$idx] ?? ''));
                if ($cellVal !== '') {
                    $hasValue = true;
                }
                $assoc[$header] = $cellVal;
            }
            if ($hasValue) {
                $rows[] = $assoc;
            }
        }

        return $rows;
    }

    /**
     * @return list<string>
     */
    private function readSharedStrings(ZipArchive $zip): array
    {
        $xmlString = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlString === false) {
            return [];
        }

        $prevUseErrors = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlString, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        if (! $xml instanceof SimpleXMLElement) {
            return [];
        }

        $strings = [];
        foreach ($xml->si as $si) {
            if (isset($si->t)) {
                $strings[] = (string) $si->t;
            } elseif (isset($si->r)) {
                $text = '';
                foreach ($si->r as $run) {
                    $text .= (string) ($run->t ?? '');
                }
                $strings[] = $text;
            } else {
                $strings[] = '';
            }
        }

        return $strings;
    }

    private function readFirstWorksheetXml(ZipArchive $zip): ?string
    {
        $direct = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($direct !== false) {
            return $direct;
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if ($name !== false && preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name) === 1) {
                $content = $zip->getFromIndex($i);
                if ($content !== false) {
                    return $content;
                }
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $sharedStrings
     */
    private function extractCellValue(SimpleXMLElement $cellNode, array $sharedStrings): string
    {
        $type = (string) ($cellNode['t'] ?? '');

        if ($type === 's') {
            $index = (int) ($cellNode->v ?? -1);

            return $sharedStrings[$index] ?? '';
        }

        if ($type === 'inlineStr') {
            if (isset($cellNode->is->t)) {
                return (string) $cellNode->is->t;
            }
            if (isset($cellNode->is->r)) {
                $text = '';
                foreach ($cellNode->is->r as $run) {
                    $text .= (string) ($run->t ?? '');
                }

                return $text;
            }
        }

        return (string) ($cellNode->v ?? '');
    }

    private function columnRefToIndex(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef)) ?? 'A';
        $index = 0;
        $length = strlen($letters);
        for ($i = 0; $i < $length; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - ord('A') + 1);
        }

        return max(0, $index - 1);
    }

    private function indexToColumnLetter(int $index): string
    {
        $letter = '';
        $num = $index + 1;
        while ($num > 0) {
            $modulo = ($num - 1) % 26;
            $letter = chr(65 + $modulo).$letter;
            $num = intdiv($num - $modulo, 26);
        }

        return $letter;
    }

    private function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function buildWorkbookXml(string $sheetName): string
    {
        $escapedName = htmlspecialchars($sheetName, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'
            ."<sheet name=\"{$escapedName}\" sheetId=\"1\" r:id=\"rId1\"/>"
            .'<sheet name="Referensi" sheetId="2" r:id="rId2" state="hidden"/>'
            .'</sheets>'
            .'</workbook>';
    }

    private function buildWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="4">'
            .'<font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FF17110C"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="12"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="5">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFF5C451"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF10B981"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF17110C"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="6">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            .'<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            .'</cellXfs>'
            .'</styleSheet>';
    }

    /**
     * @param  list<string>  $columns
     * @param  array{kwartirs: int, gudeps: int, levels: int, kecamatans: int, kels: int, skus: int}  $counts
     */
    private function buildSheetXml(string $jenis, array $columns, array $counts): string
    {
        $isDewasa = strtoupper($jenis) === 'DEWASA';
        $bannerText = $isDewasa
            ? 'INPUTAN DATA ANGGOTA DEWASA - KWARTIR CABANG KABUPATEN BOGOR'
            : 'INPUTAN DATA ANGGOTA MUDA - KWARTIR CABANG KABUPATEN BOGOR';
        $bannerStyle = $isDewasa ? '4' : '3';
        $headerStyle = $isDewasa ? '2' : '1';
        $lastColLetter = $this->indexToColumnLetter(count($columns) - 1);

        $colsXml = '';
        $cellsXml = '';

        foreach ($columns as $idx => $heading) {
            $colNum = $idx + 1;
            $width = max(16, strlen($heading) + 6);
            $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$width}\" customWidth=\"1\" style=\"5\"/>";

            $ref = $this->indexToColumnLetter($idx).'2';
            $escapedHeading = htmlspecialchars($heading, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $cellsXml .= "<c r=\"{$ref}\" t=\"inlineStr\" s=\"{$headerStyle}\"><is><t>{$escapedHeading}</t></is></c>";
        }

        $escapedBanner = htmlspecialchars($bannerText, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $bannerRowXml = "<row r=\"1\" ht=\"26\" customHeight=\"1\"><c r=\"A1\" t=\"inlineStr\" s=\"{$bannerStyle}\"><is><t>{$escapedBanner}</t></is></c></row>";
        $mergeCellsXml = "<mergeCells count=\"1\"><mergeCell ref=\"A1:{$lastColLetter}1\"/></mergeCells>";

        $colLetters = [];
        foreach ($columns as $idx => $unused) {
            $colLetters[] = $this->indexToColumnLetter($idx);
        }

        $emptyBorderedRowsXml = '';
        for ($rowNum = 3; $rowNum <= 1000; $rowNum++) {
            $rowCells = '';
            foreach ($colLetters as $letter) {
                $rowCells .= "<c r=\"{$letter}{$rowNum}\" s=\"5\"/>";
            }
            $emptyBorderedRowsXml .= "<row r=\"{$rowNum}\">{$rowCells}</row>";
        }

        $validations = [];

        // A: Kecamatan (dropdown DB + placeholder)
        if ($counts['kecamatans'] > 0) {
            $endRow = $counts['kecamatans'] + 1;
            $validations[] = "<dataValidation type=\"list\" allowBlank=\"1\" showInputMessage=\"1\" showErrorMessage=\"1\" promptTitle=\"Kecamatan\" prompt=\"Pilih Kecamatan dari daftar dropdown\" sqref=\"A3:A1000\"><formula1>Referensi!\$D\$2:\$D\${$endRow}</formula1></dataValidation>";
        } else {
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Kecamatan" prompt="Contoh: Cibinong" sqref="A3:A1000"/>';
        }

        // B: Desa / Kelurahan (dropdown DB + placeholder)
        if ($counts['kels'] > 0) {
            $endRow = $counts['kels'] + 1;
            $validations[] = "<dataValidation type=\"list\" allowBlank=\"1\" showInputMessage=\"1\" showErrorMessage=\"1\" promptTitle=\"Desa / Kelurahan\" prompt=\"Pilih Desa / Kelurahan dari daftar dropdown\" sqref=\"B3:B1000\"><formula1>Referensi!\$F\$2:\$F\${$endRow}</formula1></dataValidation>";
        } else {
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Desa / Kelurahan" prompt="Contoh: Ciriung" sqref="B3:B1000"/>';
        }

        // C: Kwartir (dropdown DB + placeholder)
        if ($counts['kwartirs'] > 0) {
            $endRow = $counts['kwartirs'] + 1;
            $validations[] = "<dataValidation type=\"list\" allowBlank=\"1\" showInputMessage=\"1\" showErrorMessage=\"1\" promptTitle=\"Kwartir\" prompt=\"Pilih Kwartir dari daftar dropdown\" sqref=\"C3:C1000\"><formula1>Referensi!\$A\$2:\$A\${$endRow}</formula1></dataValidation>";
        } else {
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Kwartir" prompt="Contoh: KWARRAN CIBINONG" sqref="C3:C1000"/>';
        }

        // D..K: Identitas (placeholder untuk setiap kolom)
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Nomor Anggota" prompt="Contoh: 0901.01.0001 (isi - jika belum ada)" sqref="D3:D1000"/>';
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Nama Lengkap" prompt="Wajib diisi. Contoh: Budi Santoso" sqref="E3:E1000"/>';
        $validations[] = '<dataValidation type="list" allowBlank="1" showInputMessage="1" showErrorMessage="1" promptTitle="Jenis Kelamin" prompt="Pilih LAKI-LAKI atau PEREMPUAN" sqref="F3:F1000"><formula1>"LAKI-LAKI,PEREMPUAN"</formula1></dataValidation>';
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Tempat Lahir" prompt="Contoh: BOGOR" sqref="G3:G1000"/>';
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Format Tanggal Lahir" prompt="Gunakan format YYYY-MM-DD (contoh: 2010-01-01)" sqref="H3:H1000"/>';
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Alamat" prompt="Contoh: Jl. Tegar Beriman No. 1, Cibinong" sqref="I3:I1000"/>';
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Email" prompt="Contoh: nama@email.com (kosongkan jika tidak ada)" sqref="J3:J1000"/>';
        $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Telpon" prompt="Contoh: 081234567890" sqref="K3:K1000"/>';

        // L: Status (dropdown AKTIF / TIDAK AKTIF + placeholder)
        $validations[] = '<dataValidation type="list" allowBlank="1" showInputMessage="1" showErrorMessage="1" promptTitle="Status" prompt="Pilih AKTIF atau TIDAK AKTIF" sqref="L3:L1000"><formula1>"AKTIF,TIDAK AKTIF"</formula1></dataValidation>';

        // M: Jenjang (dropdown DB + placeholder)
        if ($counts['levels'] > 0) {
            $endRow = $counts['levels'] + 1;
            $validations[] = "<dataValidation type=\"list\" allowBlank=\"1\" showInputMessage=\"1\" showErrorMessage=\"1\" promptTitle=\"Jenjang\" prompt=\"Pilih Jenjang dari daftar dropdown\" sqref=\"M3:M1000\"><formula1>Referensi!\$C\$2:\$C\${$endRow}</formula1></dataValidation>";
        } else {
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Jenjang" prompt="Pilih Jenjang sesuai kategori anggota" sqref="M3:M1000"/>';
        }

        if ($isDewasa) {
            // N..Q Khusus Dewasa
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Unit Tugas" prompt="Contoh: Kwarcab Kab. Bogor / Kwarran Cibinong" sqref="N3:N1000"/>';
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Format Masa Bakti" prompt="Contoh: 2023-2028" sqref="O3:O1000"/>';
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Pendidikan Kepramukaan" prompt="Contoh: KMD / KML / KPD / KPL" sqref="P3:P1000"/>';
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Keterangan" prompt="Opsional. Catatan tambahan anggota" sqref="Q3:Q1000"/>';
        } else {
            // N..R Khusus Muda
            if ($counts['gudeps'] > 0) {
                $endRow = $counts['gudeps'] + 1;
                $validations[] = "<dataValidation type=\"list\" allowBlank=\"1\" showInputMessage=\"1\" showErrorMessage=\"1\" promptTitle=\"Gudep\" prompt=\"Pilih Gudep dari daftar dropdown\" sqref=\"N3:N1000\"><formula1>Referensi!\$B\$2:\$B\${$endRow}</formula1></dataValidation>";
            } else {
                $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Gudep" prompt="Contoh: GUDEP SMAN 1 CIBINONG" sqref="N3:N1000"/>';
            }

            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Tahun Masuk" prompt="Isi 4 digit tahun. Contoh: 2024" sqref="O3:O1000"/>';

            if ($counts['skus'] > 0) {
                $endRow = $counts['skus'] + 1;
                $validations[] = "<dataValidation type=\"list\" allowBlank=\"1\" showInputMessage=\"1\" showErrorMessage=\"1\" promptTitle=\"Tingkat SKU\" prompt=\"Pilih Tingkat SKU dari daftar dropdown\" sqref=\"P3:P1000\"><formula1>Referensi!\$E\$2:\$E\${$endRow}</formula1></dataValidation>";
            } else {
                $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Tingkat SKU" prompt="Contoh: RAMU / RAKIT / TERAP" sqref="P3:P1000"/>';
            }

            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Jumlah SKK" prompt="Isi angka. Contoh: 5" sqref="Q3:Q1000"/>';
            $validations[] = '<dataValidation allowBlank="1" showInputMessage="1" promptTitle="Keterangan" prompt="Opsional. Catatan tambahan anggota" sqref="R3:R1000"/>';
        }

        $validationCount = count($validations);
        $validationsXml = "<dataValidations count=\"{$validationCount}\">".implode('', $validations).'</dataValidations>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0" showGridLines="1"/></sheetViews>'
            ."<cols>{$colsXml}</cols>"
            .'<sheetData>'
            .$bannerRowXml
            ."<row r=\"2\" ht=\"22\" customHeight=\"1\">{$cellsXml}</row>"
            .$emptyBorderedRowsXml
            .'</sheetData>'
            .$mergeCellsXml
            .$validationsXml
            .'</worksheet>';
    }

    /**
     * @param  list<string>  $kwartirs
     * @param  list<string>  $gudeps
     * @param  list<string>  $levels
     * @param  list<string>  $kecamatans
     * @param  list<string>  $skus
     * @param  list<string>  $kels
     */
    private function buildReferenceSheetXml(array $kwartirs, array $gudeps, array $levels, array $kecamatans, array $skus, array $kels): string
    {
        $headers = ['Kwartir', 'Gudep', 'Jenjang', 'Kecamatan', 'Tingkat SKU', 'Desa / Kelurahan'];
        $headerCells = '';
        foreach ($headers as $colIdx => $heading) {
            $ref = $this->indexToColumnLetter($colIdx).'1';
            $escaped = htmlspecialchars($heading, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $headerCells .= "<c r=\"{$ref}\" t=\"inlineStr\" s=\"1\"><is><t>{$escaped}</t></is></c>";
        }

        $rowsXml = "<row r=\"1\">{$headerCells}</row>";
        $maxRows = max(count($kwartirs), count($gudeps), count($levels), count($kecamatans), count($skus), count($kels));

        for ($i = 0; $i < $maxRows; $i++) {
            $rowNum = $i + 2;
            $rowCells = '';
            $values = [
                $kwartirs[$i] ?? null,
                $gudeps[$i] ?? null,
                $levels[$i] ?? null,
                $kecamatans[$i] ?? null,
                $skus[$i] ?? null,
                $kels[$i] ?? null,
            ];

            foreach ($values as $colIdx => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $ref = $this->indexToColumnLetter($colIdx).$rowNum;
                $escaped = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $rowCells .= "<c r=\"{$ref}\" t=\"inlineStr\"><is><t>{$escaped}</t></is></c>";
            }

            if ($rowCells !== '') {
                $rowsXml .= "<row r=\"{$rowNum}\">{$rowCells}</row>";
            }
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            ."<sheetData>{$rowsXml}</sheetData>"
            .'</worksheet>';
    }
}
