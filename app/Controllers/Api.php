<?php

namespace App\Controllers;

use App\Models\PerusahaanModel;
use App\Models\LkpmModel;

class Api extends BaseController
{
    protected $perusahaanModel;
    protected $lkpmModel;

    public function __construct()
    {
        $this->perusahaanModel = new PerusahaanModel();
        $this->lkpmModel = new LkpmModel();
    }

    /**
     * Get statistik untuk dashboard
     */
    public function getStatistik()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        
        $statistik = $this->perusahaanModel->getStatistik();
        $statistikTriwulan = $this->lkpmModel->getStatistikTriwulan($tahun);

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'perusahaan' => $statistik,
                'triwulan' => $statistikTriwulan
            ]
        ]);
    }

    /**
     * Get data perusahaan (untuk DataTables)
     */
    public function getPerusahaan()
    {
        $status = $this->request->getGet('status');
        $draw = $this->request->getGet('draw');
        $start = $this->request->getGet('start') ?? 0;
        $length = $this->request->getGet('length') ?? 10;
        $search = $this->request->getGet('search')['value'] ?? '';

        $builder = $this->perusahaanModel->builder();
        
        // Filter by status
        if ($status && $status !== 'all') {
            $builder->where('status_laporan', $status);
        }

        // Search
        if ($search) {
            $builder->groupStart()
                ->like('nama_perusahaan', $search)
                ->orLike('nib', $search)
                ->orLike('kecamatan', $search)
                ->groupEnd();
        }

        // Get total records
        $totalRecords = $builder->countAllResults(false);

        // Get data with pagination
        $data = $builder->limit($length, $start)->get()->getResultArray();

        return $this->response->setJSON([
            'draw' => intval($draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    /**
     * Get detail perusahaan
     */
    public function getDetailPerusahaan($id)
    {
        $perusahaan = $this->perusahaanModel->find($id);
        
        if (!$perusahaan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Perusahaan tidak ditemukan'
            ]);
        }

        $laporan = $this->lkpmModel->getByPerusahaan($id);

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'perusahaan' => $perusahaan,
                'laporan' => $laporan
            ]
        ]);
    }

    /**
     * Get laporan by triwulan
     */
    public function getLaporanTriwulan($triwulan, $tahun)
    {
        $laporan = $this->lkpmModel->getByTriwulanTahun($triwulan, $tahun);

        return $this->response->setJSON([
            'success' => true,
            'data' => $laporan,
            'total' => count($laporan)
        ]);
    }
}