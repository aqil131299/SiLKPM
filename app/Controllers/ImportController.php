<?php

namespace App\Controllers;

use App\Models\PerusahaanModel;
use App\Models\LkpmModel;
use App\Libraries\ExcelImporter;

class ImportController extends BaseController
{
    protected $perusahaanModel;
    protected $lkpmModel;
    protected $excelLib;

    public function __construct()
    {
        $this->perusahaanModel = new PerusahaanModel();
        $this->lkpmModel = new LkpmModel();
        $this->excelLib = new ExcelImporter();
    }

    public function index()
    {
        $data = [
            'title' => 'Import Data'
        ];

        return view('import/index', $data);
    }

    /**
     * Import Perusahaan dari Excel - FIXED DUPLICATE HANDLING
     */
    public function importPerusahaan()
    {
        $file = $this->request->getFile('file');

        if (!$file) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File tidak ditemukan'
            ]);
        }

        // Validasi file
        $errors = $this->excelLib->validateFile($file);
        if (!empty($errors)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => implode(', ', $errors)
            ]);
        }

        // Upload file
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads', $newName);
        $filePath = WRITEPATH . 'uploads/' . $newName;

        // Import data
        $result = $this->excelLib->importPerusahaan($filePath);

        if (!$result['success']) {
            @unlink($filePath);
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['error']
            ]);
        }

        // Process data dengan upsert logic
        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        // Disable validation untuk update
        $this->perusahaanModel->skipValidation(true);

        foreach ($result['data'] as $row) {
            try {
                // Cek apakah NIB sudah ada
                $existing = $this->perusahaanModel->where('nib', $row['nib'])->first();

                if ($existing) {
                    // Update data existing - JANGAN update status_laporan dan jumlah_laporan
                    $updateData = $row;
                    unset($updateData['status_laporan']);
                    unset($updateData['jumlah_laporan']);
                    
                    if ($this->perusahaanModel->update($existing['id'], $updateData)) {
                        $updated++;
                    } else {
                        $errors[] = [
                            'nib' => $row['nib'],
                            'error' => 'Gagal update data'
                        ];
                    }
                } else {
                    // Insert data baru
                    if ($this->perusahaanModel->insert($row, false)) {
                        $inserted++;
                    } else {
                        $dbError = $this->perusahaanModel->errors();
                        
                        // Check if it's a duplicate error (race condition)
                        if (stripos(json_encode($dbError), 'duplicate') !== false) {
                            $skipped++;
                        } else {
                            $errors[] = [
                                'nib' => $row['nib'],
                                'error' => $dbError
                            ];
                        }
                    }
                }
                
                // Clear memory every 100 rows
                if (($inserted + $updated) % 100 === 0) {
                    gc_collect_cycles();
                }
                
            } catch (\Exception $e) {
                // Handle duplicate key exception
                if (stripos($e->getMessage(), 'duplicate') !== false) {
                    $skipped++;
                } else {
                    $errors[] = [
                        'nib' => $row['nib'],
                        'error' => $e->getMessage()
                    ];
                }
            }
        }

        // Re-enable validation
        $this->perusahaanModel->skipValidation(false);

        // Hapus file temporary
        @unlink($filePath);

        $message = "Import selesai. ";
        if ($inserted > 0) $message .= "$inserted data baru ditambahkan. ";
        if ($updated > 0) $message .= "$updated data diperbarui. ";
        if ($skipped > 0) $message .= "$skipped data di-skip (duplikat). ";
        if (!empty($errors)) $message .= count($errors) . " data gagal diproses.";

        return $this->response->setJSON([
            'success' => true,
            'message' => trim($message),
            'data' => [
                'inserted' => $inserted,
                'updated' => $updated,
                'skipped' => $skipped,
                'errors' => count($errors),
                'error_details' => $errors,
                'total' => $result['total']
            ]
        ]);
    }

    /**
     * Import LKPM dari Excel - FIXED DUPLICATE HANDLING
     */
    public function importLkpm()
    {
        $file = $this->request->getFile('file');

        if (!$file) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File tidak ditemukan'
            ]);
        }

        // Validasi file
        $errors = $this->excelLib->validateFile($file);
        if (!empty($errors)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => implode(', ', $errors)
            ]);
        }

        // Upload file
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads', $newName);
        $filePath = WRITEPATH . 'uploads/' . $newName;

        // Import data
        $result = $this->excelLib->importLkpm($filePath);

        if (!$result['success']) {
            @unlink($filePath);
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['error']
            ]);
        }

        // Validasi dan match dengan perusahaan
        $processedData = [];
        $notFound = [];
        $nibCache = []; // Cache untuk mengurangi query

        foreach ($result['data'] as $row) {
            // Check cache first
            if (!isset($nibCache[$row['nib']])) {
                $perusahaan = $this->perusahaanModel->where('nib', $row['nib'])->first();
                $nibCache[$row['nib']] = $perusahaan;
            } else {
                $perusahaan = $nibCache[$row['nib']];
            }

            if (!$perusahaan) {
                $notFound[] = [
                    'nib' => $row['nib'],
                    'id_laporan' => $row['id_laporan']
                ];
                continue;
            }

            $row['perusahaan_id'] = $perusahaan['id'];
            $processedData[] = $row;
        }

        // Batch insert dengan validasi duplikat
        $insertResult = $this->lkpmModel->insertBatchh($processedData);

        // Update status perusahaan
        $updatedPerusahaan = [];
        foreach ($processedData as $row) {
            if (!in_array($row['perusahaan_id'], $updatedPerusahaan)) {
                $this->perusahaanModel->updateStatusLaporan($row['perusahaan_id']);
                $updatedPerusahaan[] = $row['perusahaan_id'];
            }
        }

        // Hapus file temporary
        @unlink($filePath);

        $message = "Import selesai. ";
        if ($insertResult['inserted'] > 0) {
            $message .= "{$insertResult['inserted']} data berhasil diimport. ";
        }
        if (!empty($insertResult['duplicates'])) {
            $message .= count($insertResult['duplicates']) . " data duplikat di-skip. ";
        }
        if (!empty($notFound)) {
            $message .= count($notFound) . " data dengan NIB tidak ditemukan.";
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => trim($message),
            'data' => [
                'inserted' => $insertResult['inserted'],
                'duplicates' => count($insertResult['duplicates']),
                'not_found' => count($notFound),
                'errors' => count($insertResult['errors']),
                'total' => $result['total'],
                'duplicate_list' => array_slice($insertResult['duplicates'], 0, 10), // First 10
                'not_found_list' => array_slice($notFound, 0, 10) // First 10
            ]
        ]);
    }

    /**
     * Download template Excel
     */
    public function downloadTemplate($type = 'perusahaan')
    {
        $filename = FCPATH . "templates/template_{$type}.xlsx";

        if (!file_exists($filename)) {
            return redirect()->back()->with('error', 'Template tidak ditemukan');
        }

        return $this->response->download($filename, null);
    }

    /**
     * Get import history (optional feature)
     */
    public function history()
    {
        // Implement if you want to track import history
        $data = [
            'title' => 'Riwayat Import'
        ];

        return view('import/history', $data);
    }

    /**
     * Clear all temporary upload files
     */
    public function clearTempFiles()
    {
        $uploadPath = WRITEPATH . 'uploads/';
        
        if (!is_dir($uploadPath)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Upload directory tidak ditemukan'
            ]);
        }

        $files = glob($uploadPath . '*');
        $deleted = 0;

        foreach ($files as $file) {
            if (is_file($file)) {
                // Delete files older than 1 hour
                if (time() - filemtime($file) > 3600) {
                    if (@unlink($file)) {
                        $deleted++;
                    }
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "$deleted file temporary berhasil dihapus"
        ]);
    }
}