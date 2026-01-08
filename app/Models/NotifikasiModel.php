<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'perusahaan_id', 'triwulan', 'tahun', 'tanggal_kirim',
        'status_kirim', 'email_tujuan', 'pesan'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get riwayat notifikasi dengan data perusahaan
     */
    public function getRiwayat($limit = 100)
    {
        return $this->select('notifikasi.*, perusahaan.nama_perusahaan, perusahaan.nib')
            ->join('perusahaan', 'perusahaan.id = notifikasi.perusahaan_id')
            ->orderBy('notifikasi.tanggal_kirim', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get statistik notifikasi
     */
    public function getStatistik($tahun = null)
    {
        $tahun = $tahun ?? date('Y');
        
        $terkirim = $this->where('status_kirim', 'terkirim')
            ->where('tahun', $tahun)
            ->countAllResults();
            
        $gagal = $this->where('status_kirim', 'gagal')
            ->where('tahun', $tahun)
            ->countAllResults();

        return [
            'terkirim' => $terkirim,
            'gagal' => $gagal,
            'total' => $terkirim + $gagal
        ];
    }
}