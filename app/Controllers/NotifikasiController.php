<?php

namespace App\Controllers;

use App\Models\PerusahaanModel;
use App\Models\NotifikasiModel;
use CodeIgniter\Email\Email;

class NotifikasiController extends BaseController
{
    protected $perusahaanModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->perusahaanModel = new PerusahaanModel();
        $this->notifikasiModel = new NotifikasiModel();
    }

    /**
     * Kirim notifikasi manual
     */
    public function kirimNotifikasi()
    {
        $triwulan = $this->request->getPost('triwulan') ?? $this->getCurrentTriwulan();
        $tahun = $this->request->getPost('tahun') ?? date('Y');

        // Get perusahaan yang belum lapor
        $perusahaanBelumLapor = $this->perusahaanModel->getBelumLaporTriwulan($triwulan, $tahun);

        $terkirim = 0;
        $gagal = 0;

        foreach ($perusahaanBelumLapor as $perusahaan) {
            if (empty($perusahaan['email_petugas'])) {
                $gagal++;
                continue;
            }

            $result = $this->sendEmail(
                $perusahaan['email_petugas'],
                $perusahaan['nama_perusahaan'],
                $triwulan,
                $tahun
            );

            // Simpan log notifikasi
            $this->notifikasiModel->insert([
                'perusahaan_id' => $perusahaan['id'],
                'triwulan' => $triwulan,
                'tahun' => $tahun,
                'tanggal_kirim' => date('Y-m-d'),
                'status_kirim' => $result ? 'terkirim' : 'gagal',
                'email_tujuan' => $perusahaan['email_petugas'],
                'pesan' => $this->generatePesan($perusahaan['nama_perusahaan'], $triwulan, $tahun)
            ]);

            if ($result) {
                $terkirim++;
            } else {
                $gagal++;
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "Notifikasi terkirim: $terkirim, Gagal: $gagal",
            'data' => [
                'terkirim' => $terkirim,
                'gagal' => $gagal,
                'total' => count($perusahaanBelumLapor)
            ]
        ]);
    }

    /**
     * Kirim email notifikasi
     */
    private function sendEmail($to, $namaPerusahaan, $triwulan, $tahun)
    {
        try {
            $email = \Config\Services::email();
            
            $email->setFrom('noreply@lkpm.go.id', 'Sistem LKPM');
            $email->setTo($to);
            $email->setSubject("Reminder Laporan LKPM Triwulan $triwulan Tahun $tahun");
            
            $message = $this->generatePesan($namaPerusahaan, $triwulan, $tahun);
            $email->setMessage($message);

            return $email->send();
        } catch (\Exception $e) {
            log_message('error', 'Failed to send email: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate pesan notifikasi
     */
    private function generatePesan($namaPerusahaan, $triwulan, $tahun)
    {
        $batasWaktu = $this->getBatasWaktu($triwulan, $tahun);
        
        return "
        Kepada Yth.
        {$namaPerusahaan}
        
        Dengan hormat,
        
        Kami ingatkan bahwa Laporan Kegiatan Penanaman Modal (LKPM) Triwulan {$triwulan} Tahun {$tahun} 
        belum kami terima dari perusahaan Bapak/Ibu.
        
        Batas waktu pelaporan: {$batasWaktu}
        
        Mohon segera melaporkan LKPM melalui sistem OSS atau menghubungi kami untuk informasi lebih lanjut.
        
        Terima kasih atas perhatian dan kerjasamanya.
        
        Hormat kami,
        Tim LKPM
        ";
    }

    /**
     * Get batas waktu pelaporan
     */
    private function getBatasWaktu($triwulan, $tahun)
    {
        $bulanBatas = ($triwulan * 3) + 1; // Bulan setelah triwulan berakhir
        if ($bulanBatas > 12) {
            $bulanBatas = 1;
            $tahun++;
        }
        
        return "5 " . date('F', mktime(0, 0, 0, $bulanBatas, 1)) . " {$tahun}";
    }

    /**
     * Get current triwulan
     */
    private function getCurrentTriwulan()
    {
        $month = (int)date('m');
        return ceil($month / 3);
    }

    /**
     * Cron job untuk kirim notifikasi otomatis (tanggal 1-5 setiap triwulan)
     */
    public function cronKirimNotifikasi()
    {
        $tanggal = (int)date('d');
        
        // Hanya kirim di tanggal 1-5
        if ($tanggal < 1 || $tanggal > 5) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Notifikasi hanya dikirim tanggal 1-5'
            ]);
        }

        // Cek apakah ini awal triwulan
        $bulan = (int)date('m');
        $isAwalTriwulan = in_array($bulan, [1, 4, 7, 10]);

        if (!$isAwalTriwulan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Bukan periode pengiriman notifikasi'
            ]);
        }

        // Get triwulan sebelumnya
        $triwulanSebelumnya = ceil(($bulan - 1) / 3);
        if ($triwulanSebelumnya < 1) {
            $triwulanSebelumnya = 4;
        }
        
        $tahun = $bulan == 1 ? date('Y') - 1 : date('Y');

        // Kirim notifikasi
        return $this->kirimNotifikasi();
    }

    /**
     * View riwayat notifikasi
     */
    public function riwayat()
    {
        $data = [
            'title' => 'Riwayat Notifikasi',
            'notifikasi' => $this->notifikasiModel->getRiwayat()
        ];

        return view('notifikasi/riwayat', $data);
    }
}