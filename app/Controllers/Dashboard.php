<?php

namespace App\Controllers;

use App\Models\PerusahaanModel;
use App\Models\LkpmModel;

class Dashboard extends BaseController
{
    protected $perusahaanModel;
    protected $lkpmModel;

    public function __construct()
    {
        $this->perusahaanModel = new PerusahaanModel();
        $this->lkpmModel = new LkpmModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Dashboard LKPM',
            'statistik' => $this->perusahaanModel->getStatistik(),
            'tahun_aktif' => date('Y'),
            'triwulan_aktif' => $this->getCurrentTriwulan(),
        ];

        // Get statistik per triwulan tahun ini
        $data['statistik_triwulan'] = $this->lkpmModel->getStatistikTriwulan(date('Y'));

        return view('dashboard/index', $data);
    }

    public function getPerusahaan()
    {
        $status = $this->request->getGet('status') ?? 'all';
        
        if ($status === 'all') {
            $perusahaan = $this->perusahaanModel->getWithLaporanCount();
        } else {
            $perusahaan = $this->perusahaanModel->getByStatus($status);
        }

        // Return JSON untuk DataTables atau AJAX
        return $this->response->setJSON([
            'data' => $perusahaan
        ]);
    }

    public function viewPerusahaan($status = 'all')
    {
        $data = [
            'title' => 'Data Perusahaan',
            'status' => $status
        ];

        return view('dashboard/perusahaan', $data);
    }

    public function detailPerusahaan($id)
    {
        $perusahaan = $this->perusahaanModel->find($id);
        
        if (!$perusahaan) {
            return redirect()->to('/dashboard')->with('error', 'Perusahaan tidak ditemukan');
        }

        $laporan = $this->lkpmModel->getByPerusahaan($id);

        $data = [
            'title' => 'Detail Perusahaan',
            'perusahaan' => $perusahaan,
            'laporan' => $laporan
        ];

        return view('dashboard/detail', $data);
    }

    public function laporanTahunan($tahun = null)
    {
        $tahun = $tahun ?? date('Y');
        
        $data = [
            'title' => "Laporan Tahunan $tahun",
            'tahun' => $tahun,
            'laporan' => $this->lkpmModel->getLaporanTahunan($tahun),
            'statistik' => $this->perusahaanModel->getStatistik()
        ];

        return view('dashboard/laporan_tahunan', $data);
    }

    public function exportLaporanTahunan($tahun = null)
    {
        $tahun = $tahun ?? date('Y');
        $laporan = $this->lkpmModel->getLaporanTahunan($tahun);
        
        $excelLib = new \App\Libraries\ExcelImporter();
        
        $headers = [
            'Nama Perusahaan', 'NIB', 'Jumlah Laporan', 
            'Laporan Terakhir', 'Total Modal Kerja', 'Total Modal Tetap'
        ];

        $filename = WRITEPATH . "uploads/laporan_tahunan_{$tahun}.xlsx";
        $excelLib->exportToExcel($laporan, $filename, $headers);

        return $this->response->download($filename, null)->setFileName("laporan_tahunan_{$tahun}.xlsx");
    }

    private function getCurrentTriwulan()
    {
        $month = (int)date('m');
        return ceil($month / 3);
    }
}