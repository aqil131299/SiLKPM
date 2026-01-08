<?php

namespace App\Models;

use CodeIgniter\Model;

class PerusahaanModel extends Model
{
    protected $table = 'perusahaan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nib', 'nama_perusahaan', 'kbli', 'skala_risiko',
        'alamat', 'kecamatan', 'kelurahan', 'kab_kota', 'provinsi',
        'email_petugas', 'no_telp_petugas', 'status_laporan',
        'jumlah_laporan', 'tanggal_laporan_terakhir'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'nib' => 'required|is_unique[perusahaan.nib,id,{id}]',
        'nama_perusahaan' => 'required|min_length[3]',
    ];

    protected $validationMessages = [
        'nib' => [
            'required' => 'NIB harus diisi',
            'is_unique' => 'NIB sudah terdaftar'
        ],
        'nama_perusahaan' => [
            'required' => 'Nama perusahaan harus diisi',
            'min_length' => 'Nama perusahaan minimal 3 karakter'
        ]
    ];

    // Get perusahaan by status
    public function getByStatus($status)
    {
        return $this->where('status_laporan', $status)->findAll();
    }

    // Get perusahaan dengan jumlah laporan
    public function getWithLaporanCount()
    {
        return $this->select('perusahaan.*, COUNT(lkpm.id) as total_laporan')
            ->join('lkpm', 'lkpm.perusahaan_id = perusahaan.id', 'left')
            ->groupBy('perusahaan.id')
            ->findAll();
    }

    // Update status laporan berdasarkan aktivitas
    public function updateStatusLaporan($id)
    {
        $lkpmModel = new \App\Models\LkpmModel();
        $jumlahLaporan = $lkpmModel->where('perusahaan_id', $id)->countAllResults();
        
        // Cek laporan 6 bulan terakhir
        $laporanTerakhir = $lkpmModel
            ->where('perusahaan_id', $id)
            ->orderBy('tanggal_laporan', 'DESC')
            ->first();

        $status = 'tidak_pernah';
        
        if ($jumlahLaporan > 0) {
            if ($laporanTerakhir) {
                $tanggalTerakhir = strtotime($laporanTerakhir['tanggal_laporan']);
                $selisihBulan = (time() - $tanggalTerakhir) / (60 * 60 * 24 * 30);
                
                if ($selisihBulan <= 6) {
                    $status = 'aktif';
                } else {
                    $status = 'tidak_aktif';
                }
            }
        }

        return $this->update($id, [
            'status_laporan' => $status,
            'jumlah_laporan' => $jumlahLaporan,
            'tanggal_laporan_terakhir' => $laporanTerakhir['tanggal_laporan'] ?? null
        ]);
    }

    // Get statistik untuk dashboard
    public function getStatistik()
    {
        $aktif = $this->where('status_laporan', 'aktif')->countAllResults();
        $tidakAktif = $this->where('status_laporan', 'tidak_aktif')->countAllResults();
        $tidakPernah = $this->where('status_laporan', 'tidak_pernah')->countAllResults();
        
        return [
            'aktif' => $aktif,
            'tidak_aktif' => $tidakAktif,
            'tidak_pernah' => $tidakPernah,
            'total' => $aktif + $tidakAktif + $tidakPernah
        ];
    }

    // Get perusahaan yang belum lapor di triwulan tertentu
    public function getBelumLaporTriwulan($triwulan, $tahun)
    {
        $lkpmModel = new \App\Models\LkpmModel();
        
        $sudahLapor = $lkpmModel
            ->select('perusahaan_id')
            ->where('triwulan', $triwulan)
            ->where('tahun_laporan', $tahun)
            ->findColumn('perusahaan_id');

        if (empty($sudahLapor)) {
            return $this->findAll();
        }

        return $this->whereNotIn('id', $sudahLapor)->findAll();
    }
}