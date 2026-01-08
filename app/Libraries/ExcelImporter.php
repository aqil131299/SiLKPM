<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

/**
 * Excel Importer Library
 * Menggunakan PhpSpreadsheet (composer require phpoffice/phpspreadsheet)
 */
class ExcelImporter
{
    protected $allowedExtensions = ['xlsx', 'xls', 'csv'];
    protected $maxFileSize = 10485760; // 10MB

    /**
     * Validasi file Excel dengan error detail
     */
    public function validateFile($file)
    {
        $errors = [];

        // Cek apakah file ada
        if (!$file) {
            $errors[] = 'File tidak ditemukan atau tidak diupload';
            return $errors;
        }

        // Cek error upload PHP
        $uploadError = $file->getError();
        if ($uploadError !== UPLOAD_ERR_OK) {
            $errors[] = $this->getUploadErrorMessage($uploadError);
            return $errors;
        }

        // Cek apakah file valid (setelah upload)
        if (!$file->isValid()) {
            $errors[] = 'File tidak valid. Pastikan file berhasil diupload dan belum dipindahkan.';
            return $errors;
        }

        // Cek ukuran file
        $fileSize = $file->getSize();
        if ($fileSize === 0) {
            $errors[] = 'File kosong (0 bytes)';
            return $errors;
        }

        if ($fileSize > $this->maxFileSize) {
            $maxSizeMB = round($this->maxFileSize / 1048576, 2);
            $fileSizeMB = round($fileSize / 1048576, 2);
            $errors[] = "Ukuran file terlalu besar ({$fileSizeMB}MB). Maksimal {$maxSizeMB}MB";
        }

        // Cek ekstensi file
        $extension = strtolower($file->getClientExtension());
        if (!in_array($extension, $this->allowedExtensions)) {
            $errors[] = "Format file tidak didukung (.{$extension}). Gunakan: " . implode(', ', $this->allowedExtensions);
        }

        // Cek MIME type
        $mimeType = $file->getMimeType();
        $allowedMimes = [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // xlsx
            'application/vnd.ms-excel', // xls
            'text/csv',
            'text/plain',
            'application/csv'
        ];

        if (!in_array($mimeType, $allowedMimes)) {
            $errors[] = "MIME type tidak valid ({$mimeType}). File mungkin rusak atau bukan file Excel/CSV yang valid";
        }

        return $errors;
    }

    /**
     * Get detailed upload error message
     */
    private function getUploadErrorMessage($errorCode)
    {
        $phpUploadErrors = [
            UPLOAD_ERR_INI_SIZE => 'File melebihi upload_max_filesize di php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File melebihi MAX_FILE_SIZE di form HTML',
            UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian',
            UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ditemukan di server',
            UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk server',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP'
        ];

        return $phpUploadErrors[$errorCode] ?? "Error upload tidak diketahui (kode: {$errorCode})";
    }

    /**
     * Import data Perusahaan dari Excel
     */
    public function importPerusahaan($filePath)
    {
        try {
            // Validasi file exists
            if (!file_exists($filePath)) {
                return [
                    'success' => false,
                    'error' => 'File tidak ditemukan di server'
                ];
            }

            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $data = [];
            $row = 2; // Mulai dari baris 2 (skip header)
            $emptyRowCount = 0;
            $maxEmptyRows = 10; // Stop jika ada 10 baris kosong berturut-turut

            while ($emptyRowCount < $maxEmptyRows) {
                $nib = $this->cleanValue($sheet->getCell("E{$row}")->getValue());
                
                if (empty($nib)) {
                    $emptyRowCount++;
                    $row++;
                    continue;
                }

                $emptyRowCount = 0; // Reset counter

                $data[] = [
                    'nib' => $nib,
                    'nama_perusahaan' => $this->cleanValue($sheet->getCell("F{$row}")->getValue()),
                    'kbli' => $this->cleanValue($sheet->getCell("Q{$row}")->getValue()),
                    'skala_risiko' => $this->cleanValue($sheet->getCell("D{$row}")->getValue()),
                    'alamat' => $this->cleanValue($sheet->getCell("I{$row}")->getValue()),
                    'kecamatan' => $this->cleanValue($sheet->getCell("K{$row}")->getValue()),
                    'kelurahan' => $this->cleanValue($sheet->getCell("L{$row}")->getValue()),
                    'kab_kota' => $this->cleanValue($sheet->getCell("J{$row}")->getValue()),
                    'provinsi' => 'Kalimantan Selatan',
                    'email_petugas' => $this->cleanValue($sheet->getCell("T{$row}")->getValue()),
                    'no_telp_petugas' => $this->cleanValue($sheet->getCell("S{$row}")->getValue()),
                    'status_laporan' => 'tidak_pernah',
                    'jumlah_laporan' => 0
                ];

                $row++;
            }

            if (empty($data)) {
                return [
                    'success' => false,
                    'error' => 'Tidak ada data valid yang ditemukan di file Excel. Pastikan format sesuai template.'
                ];
            }

            return [
                'success' => true,
                'data' => $data,
                'total' => count($data)
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Gagal membaca file Excel: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Import data LKPM dari Excel
     */
    public function importLkpm($filePath)
    {
        try {
            // Validasi file exists
            if (!file_exists($filePath)) {
                return [
                    'success' => false,
                    'error' => 'File tidak ditemukan di server'
                ];
            }

            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $data = [];
            $row = 2; // Skip header
            $emptyRowCount = 0;
            $maxEmptyRows = 10;

            while ($emptyRowCount < $maxEmptyRows) {
                $idLaporan = $this->cleanValue($sheet->getCell("A{$row}")->getValue());
                
                if (empty($idLaporan)) {
                    $emptyRowCount++;
                    $row++;
                    continue;
                }

                $emptyRowCount = 0;

                $nib = $this->cleanValue($sheet->getCell("J{$row}")->getValue());
                $periodeStr = $this->cleanValue($sheet->getCell("G{$row}")->getValue());
                $triwulan = $this->getTriwulanFromPeriode($periodeStr);

                $data[] = [
                    'id_laporan' => $idLaporan,
                    'nib' => $nib,
                    'nama_pelaku_usaha' => $this->cleanValue($sheet->getCell("I{$row}")->getValue()),
                    'kode_proyek' => $this->cleanValue($sheet->getCell("B{$row}")->getValue()),
                    'skala_risiko' => $this->cleanValue($sheet->getCell("C{$row}")->getValue()),
                    'kbli' => $this->cleanValue($sheet->getCell("D{$row}")->getValue()),
                    'tanggal_laporan' => $this->parseDate($sheet->getCell("E{$row}")->getValue()),
                    'periode_laporan' => $periodeStr,
                    'tahun_laporan' => (int)$this->cleanValue($sheet->getCell("H{$row}")->getValue()),
                    'triwulan' => $triwulan,
                    'modal_kerja_sebelum' => (int)$this->cleanValue($sheet->getCell("K{$row}")->getValue()),
                    'modal_tetap_sebelum' => (int)$this->cleanValue($sheet->getCell("L{$row}")->getValue()),
                    'modal_tetap_periode' => (int)$this->cleanValue($sheet->getCell("M{$row}")->getValue()),
                    'modal_kerja_periode' => (int)$this->cleanValue($sheet->getCell("N{$row}")->getValue()),
                    'akumulasi_modal_kerja' => (int)$this->cleanValue($sheet->getCell("O{$row}")->getValue()),
                    'akumulasi_modal_tetap' => (int)$this->cleanValue($sheet->getCell("P{$row}")->getValue()),
                    'tenaga_kerja_laki' => (int)$this->cleanValue($sheet->getCell("Q{$row}")->getValue()),
                    'tenaga_kerja_wanita' => (int)$this->cleanValue($sheet->getCell("R{$row}")->getValue()),
                    'status_laporan' => $this->cleanValue($sheet->getCell("X{$row}")->getValue()),
                    'catatan_permasalahan' => $this->cleanValue($sheet->getCell("Y{$row}")->getValue())
                ];

                $row++;
            }

            if (empty($data)) {
                return [
                    'success' => false,
                    'error' => 'Tidak ada data valid yang ditemukan di file Excel. Pastikan format sesuai template.'
                ];
            }

            return [
                'success' => true,
                'data' => $data,
                'total' => count($data)
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Gagal membaca file Excel: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Clean cell value
     */
    private function cleanValue($value)
    {
        if ($value === null) return '';
        return trim(strip_tags((string)$value));
    }

    /**
     * Parse tanggal dari berbagai format
     */
    private function parseDate($value)
    {
        if (empty($value)) return date('Y-m-d');
        
        try {
            if (is_numeric($value)) {
                // Excel date format
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                return $date->format('Y-m-d');
            } else {
                return date('Y-m-d', strtotime($value));
            }
        } catch (\Exception $e) {
            return date('Y-m-d');
        }
    }

    /**
     * Konversi periode ke triwulan
     */
    private function getTriwulanFromPeriode($periode)
    {
        $periode = strtolower($periode);
        
        if (strpos($periode, 'i') !== false && strpos($periode, 'ii') === false) {
            return 1;
        } elseif (strpos($periode, 'ii') !== false && strpos($periode, 'iii') === false) {
            return 2;
        } elseif (strpos($periode, 'iii') !== false && strpos($periode, 'iv') === false) {
            return 3;
        } elseif (strpos($periode, 'iv') !== false) {
            return 4;
        }

        // Fallback based on current month
        $month = (int)date('m');
        return ceil($month / 3);
    }

    /**
     * Export data ke Excel
     */
    public function exportToExcel($data, $filename, $headers = [])
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        if (!empty($headers)) {
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $col++;
            }
        }

        // Set data
        $row = 2;
        foreach ($data as $item) {
            $col = 'A';
            foreach ($item as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // Auto size columns
        foreach (range('A', $col) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Save
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($filename);

        return $filename;
    }
}