<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PromoQuizExcelService
{
    public const REQUIRED_HEADERS = [
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'kunci_jawaban',
        'pembahasan',
    ];

    public const TEMPLATE_HEADERS = [
        'no_urut',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'kunci_jawaban',
        'pembahasan',
    ];

    public const MAX_IMPORT_ROWS = 200;

    /**
     * Build the official downloadable Excel template (.xlsx) for importing quiz questions.
     */
    public function buildTemplateSpreadsheet(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Matla Islamic Academy')
            ->setTitle('Template Soal Quiz MATLA')
            ->setSubject('Import Soal Quiz');

        // Sheet 1: Soal Quiz
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Soal Quiz');

        foreach (self::TEMPLATE_HEADERS as $index => $header) {
            $col = Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue("{$col}1", $header);
        }

        $headerRange = 'A1:H1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0B4F30'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '083D24'],
                ],
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->freezePane('A2');

        // Sample rows so admin can immediately see the expected format
        $samples = [
            [
                1,
                'Dalam ilmu Nahwu dasar, pembagian kata (الكَلِمَة) dalam Bahasa Arab terbagi menjadi tiga jenis utama, yaitu...',
                "Isim, Fi'il, dan Harf",
                "Mubtada', Khabar, dan Fa'il",
                'Madhi, Mudhari, dan Amr',
                "Mu'rab, Mabni, dan Majzum",
                'A',
                "Menurut kaidah dasar Nahwu (Al-Ajurrumiyyah), kalimat dalam Bahasa Arab terdiri dari Isim (kata benda), Fi'il (kata kerja), dan Harf (kata sambung/partikel).",
            ],
            [
                2,
                "Kata kerja dalam Bahasa Arab yang menunjukkan peristiwa pada masa lampau disebut...",
                "Fi'il Mudhari'",
                "Fi'il Madhi",
                "Fi'il Amr",
                "Isim Fa'il",
                'B',
                "Fi'il Madhi menunjukkan perbuatan yang telah terjadi di masa lampau, misalnya كَتَبَ (telah menulis).",
            ],
        ];

        $rowNum = 2;
        foreach ($samples as $sample) {
            foreach ($sample as $index => $value) {
                $col = Coordinate::stringFromColumnIndex($index + 1);
                $sheet->setCellValue("{$col}{$rowNum}", $value);
            }
            $sheet->getRowDimension($rowNum)->setRowHeight(42);
            $rowNum++;
        }

        // Column widths & wrapping
        $widths = [
            'A' => 10,
            'B' => 48,
            'C' => 26,
            'D' => 26,
            'E' => 26,
            'F' => 26,
            'G' => 16,
            'H' => 48,
        ];
        foreach ($widths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }

        $sheet->getStyle('A2:H3')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DCE2DF'],
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FAFBFB'],
            ],
        ]);
        $sheet->getStyle('A2:H201')->getAlignment()
            ->setVertical(Alignment::VERTICAL_TOP)
            ->setWrapText(true);
        $sheet->getStyle('A2:A201')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G2:G201')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Dropdown validation for kunci_jawaban (A, B, C, D) on rows 2..201
        $validation = new DataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Kunci Jawaban Tidak Valid');
        $validation->setError('Pilih salah satu: A, B, C, atau D.');
        $validation->setPromptTitle('Pilih Kunci Jawaban');
        $validation->setPrompt('Gunakan huruf A, B, C, atau D.');
        $validation->setFormula1('"A,B,C,D"');
        $sheet->setDataValidation('G2:G201', $validation);

        // Sheet 2: Panduan
        $guide = $spreadsheet->createSheet();
        $guide->setTitle('Panduan');

        $guide->setCellValue('A1', 'Kolom');
        $guide->setCellValue('B1', 'Wajib?');
        $guide->setCellValue('C1', 'Aturan Pengisian');
        $guide->getStyle('A1:C1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B4F30']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $guide->getRowDimension(1)->setRowHeight(24);

        $guideRows = [
            ['no_urut', 'Opsional', 'Angka bulat 1 sampai 500. Jika dikosongkan, sistem otomatis melanjutkan nomor urut secara berurutan.'],
            ['pertanyaan', 'Wajib', 'Teks pertanyaan soal, maksimal 2.000 karakter. Mendukung huruf Arab (RTL) maupun Latin.'],
            ['opsi_a', 'Wajib', 'Isi pilihan jawaban A, maksimal 500 karakter.'],
            ['opsi_b', 'Wajib', 'Isi pilihan jawaban B, maksimal 500 karakter.'],
            ['opsi_c', 'Wajib', 'Isi pilihan jawaban C, maksimal 500 karakter.'],
            ['opsi_d', 'Wajib', 'Isi pilihan jawaban D, maksimal 500 karakter.'],
            ['kunci_jawaban', 'Wajib', 'Isi salah satu huruf: A, B, C, atau D (tidak sensitif huruf besar/kecil).'],
            ['pembahasan', 'Wajib', 'Penjelasan jawaban yang benar untuk peserta setelah quiz selesai, maksimal 3.000 karakter.'],
            ['Catatan 1', '-', 'Jangan ubah atau hapus nama kolom di baris 1 pada sheet "Soal Quiz".'],
            ['Catatan 2', '-', 'Hapus atau timpa 2 baris contoh sebelum file diunggah agar soal contoh tidak ikut tersimpan.'],
            ['Catatan 3', '-', 'Maksimal 200 baris soal per satu kali upload (.xlsx, .xls, atau .csv, maks 5 MB).'],
        ];

        $gRow = 2;
        foreach ($guideRows as $item) {
            $guide->setCellValue("A{$gRow}", $item[0]);
            $guide->setCellValue("B{$gRow}", $item[1]);
            $guide->setCellValue("C{$gRow}", $item[2]);
            $guide->getRowDimension($gRow)->setRowHeight(26);
            $gRow++;
        }

        $guide->getColumnDimension('A')->setWidth(18);
        $guide->getColumnDimension('B')->setWidth(12);
        $guide->getColumnDimension('C')->setWidth(78);
        $guide->getStyle('A2:C' . ($gRow - 1))->applyFromArray([
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DCE2DF'],
                ],
            ],
        ]);
        $guide->getStyle('A2:A' . ($gRow - 1))->getFont()->setBold(true);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    /**
     * Parse and validate an uploaded Excel/CSV file of quiz questions.
     *
     * @return array{rows: array<int, array<string, mixed>>, errors: array<int, string>}
     */
    public function parseAndValidate(string $filePath, int $startingSortOrder = 1): array
    {
        $reader = IOFactory::createReaderForFile($filePath);
        if (method_exists($reader, 'setReadDataOnly')) {
            $reader->setReadDataOnly(true);
        }

        $spreadsheet = $reader->load($filePath);
        $sheet = $spreadsheet->getSheet(0);
        $rawRows = $sheet->toArray(null, true, false, false);

        if (empty($rawRows)) {
            return [
                'rows' => [],
                'errors' => ['File Excel kosong. Gunakan tombol Download Template Excel untuk format yang benar.'],
            ];
        }

        $headerRow = array_shift($rawRows);
        $headerMap = [];
        foreach ($headerRow as $colIndex => $headerValue) {
            $normalized = $this->normalizeHeader((string) ($headerValue ?? ''));
            if ($normalized !== '' && !isset($headerMap[$normalized])) {
                $headerMap[$normalized] = $colIndex;
            }
        }

        $missing = array_values(array_diff(self::REQUIRED_HEADERS, array_keys($headerMap)));
        if (!empty($missing)) {
            return [
                'rows' => [],
                'errors' => [
                    'Format header tidak sesuai template. Kolom wajib yang belum ada: '
                    . implode(', ', $missing)
                    . '. Gunakan tombol Download Template Excel.',
                ],
            ];
        }

        $rows = [];
        $errors = [];
        $nextOrder = max(1, $startingSortOrder);
        $nonEmptyCount = 0;

        foreach ($rawRows as $index => $rawRow) {
            $excelRow = $index + 2; // +1 for 1-based Excel row, +1 for shifted header

            $noUrutRaw = isset($headerMap['no_urut']) ? trim((string) ($rawRow[$headerMap['no_urut']] ?? '')) : '';
            $questionText = trim((string) ($rawRow[$headerMap['pertanyaan']] ?? ''));
            $optionA = trim((string) ($rawRow[$headerMap['opsi_a']] ?? ''));
            $optionB = trim((string) ($rawRow[$headerMap['opsi_b']] ?? ''));
            $optionC = trim((string) ($rawRow[$headerMap['opsi_c']] ?? ''));
            $optionD = trim((string) ($rawRow[$headerMap['opsi_d']] ?? ''));
            $correctRaw = trim((string) ($rawRow[$headerMap['kunci_jawaban']] ?? ''));
            $explanation = trim((string) ($rawRow[$headerMap['pembahasan']] ?? ''));

            // Skip completely blank rows
            if (
                $noUrutRaw === ''
                && $questionText === ''
                && $optionA === ''
                && $optionB === ''
                && $optionC === ''
                && $optionD === ''
                && $correctRaw === ''
                && $explanation === ''
            ) {
                continue;
            }

            $nonEmptyCount++;
            if ($nonEmptyCount > self::MAX_IMPORT_ROWS) {
                $errors[] = 'Jumlah soal melebihi batas maksimal ' . self::MAX_IMPORT_ROWS . ' baris per satu kali upload.';
                break;
            }

            $rowHasError = false;

            if ($questionText === '') {
                $errors[] = "Baris {$excelRow}: Kolom pertanyaan wajib diisi.";
                $rowHasError = true;
            } elseif (mb_strlen($questionText) > 2000) {
                $errors[] = "Baris {$excelRow}: Teks pertanyaan maksimal 2.000 karakter.";
                $rowHasError = true;
            }

            $options = [
                'opsi_a' => $optionA,
                'opsi_b' => $optionB,
                'opsi_c' => $optionC,
                'opsi_d' => $optionD,
            ];
            foreach ($options as $label => $value) {
                if ($value === '') {
                    $errors[] = "Baris {$excelRow}: Kolom {$label} wajib diisi.";
                    $rowHasError = true;
                } elseif (mb_strlen($value) > 500) {
                    $errors[] = "Baris {$excelRow}: Kolom {$label} maksimal 500 karakter.";
                    $rowHasError = true;
                }
            }

            $correctOption = $this->normalizeCorrectOption($correctRaw);
            if ($correctOption === null) {
                $errors[] = "Baris {$excelRow}: Kunci jawaban harus A, B, C, atau D (terbaca: '{$correctRaw}').";
                $rowHasError = true;
            }

            if ($explanation === '') {
                $errors[] = "Baris {$excelRow}: Kolom pembahasan wajib diisi.";
                $rowHasError = true;
            } elseif (mb_strlen($explanation) > 3000) {
                $errors[] = "Baris {$excelRow}: Teks pembahasan maksimal 3.000 karakter.";
                $rowHasError = true;
            }

            $sortOrder = $nextOrder;
            if ($noUrutRaw !== '') {
                if (!ctype_digit($noUrutRaw) || (int) $noUrutRaw < 1 || (int) $noUrutRaw > 500) {
                    $errors[] = "Baris {$excelRow}: Kolom no_urut harus angka bulat antara 1 sampai 500 (terbaca: '{$noUrutRaw}').";
                    $rowHasError = true;
                } else {
                    $sortOrder = (int) $noUrutRaw;
                    $nextOrder = max($nextOrder, $sortOrder + 1);
                }
            } else {
                $nextOrder++;
            }

            if (!$rowHasError) {
                $rows[] = [
                    'question_text' => $questionText,
                    'option_a' => $optionA,
                    'option_b' => $optionB,
                    'option_c' => $optionC,
                    'option_d' => $optionD,
                    'correct_option' => $correctOption,
                    'explanation' => $explanation,
                    'sort_order' => $sortOrder,
                ];
            }
        }

        if (empty($errors) && empty($rows)) {
            $errors[] = 'File Excel tidak berisi baris soal. Pastikan data mulai diisi di baris ke-2 di bawah header.';
        }

        return [
            'rows' => $rows,
            'errors' => $errors,
        ];
    }

    private function normalizeHeader(string $header): string
    {
        // Remove UTF-8 BOM if present in CSV exports
        $header = preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header;
        $header = strtolower(trim($header));
        $header = preg_replace('/[\s-]+/', '_', $header) ?? $header;

        return $header;
    }

    private function normalizeCorrectOption(string $raw): ?string
    {
        $normalized = strtolower(trim($raw));
        $normalized = preg_replace('/^(opsi|jawaban)\s+/', '', $normalized) ?? $normalized;
        $normalized = trim($normalized);

        return in_array($normalized, ['a', 'b', 'c', 'd'], true) ? $normalized : null;
    }
}
