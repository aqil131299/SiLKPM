<?php

namespace App\Models;

use CodeIgniter\Model;

class LkpmModel extends Model
{
    protected $table = 'lkpm';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_laporan',
        'perusahaan_id',
        'nib',
        'nama_pelaku_usaha',
        'kode_proyek',
        'skala_risiko',
        'kbli',
        'tanggal_laporan',
        'periode_laporan',
        'tahun_laporan',
        'triwulan',
        'modal_kerja_sebelum',
        'modal_tetap_sebelum',
        'modal_kerja_periode',
        'modal_tetap_periode',
        'akumulasi_modal_kerja',
        'akumulasi_modal_tetap',
        'tenaga_kerja_laki',
        'tenaga_kerja_wanita',
        'status_laporan',
        'catatan_permasalahan'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'id_laporan' => 'required|is_unique[lkpm.id_laporan,id,{id}]',
        'nib' => 'required',
        'tanggal_laporan' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'id_laporan' => [
            'required' => 'ID Laporan harus diisi',
            'is_unique' => 'ID Laporan sudah ada (data duplikat)'
        ]
    ];

    // Get laporan by perusahaan
    public function getByPerusahaan($perusahaanId)
    {
        return $this->where('perusahaan_id', $perusahaanId)
            ->orderBy('tanggal_laporan', 'DESC')
            ->findAll();
    }

    // Get laporan by triwulan dan tahun
    public function getByTriwulanTahun($triwulan, $tahun)
    {
        return $this->where('triwulan', $triwulan)
            ->where('tahun_laporan', $tahun)
            ->findAll();
    }

    // Cek duplikasi sebelum insert
    public function cekDuplikat($idLaporan)
    {
        return $this->where('id_laporan', $idLaporan)->first();
    }

    // Get laporan agregat tahunan
    public function getLaporanTahunan($tahun)
    {
        return $this->select('
                perusahaan.nama_perusahaan,
                perusahaan.nib,
                COUNT(lkpm.id) as jumlah_laporan,
                MAX(lkpm.tanggal_laporan) as laporan_terakhir,
                SUM(lkpm.modal_kerja_periode) as total_modal_kerja,
                SUM(lkpm.modal_tetap_periode) as total_modal_tetap
            ')
            ->join('perusahaan', 'perusahaan.id = lkpm.perusahaan_id')
            ->where('lkpm.tahun_laporan', $tahun)
            ->groupBy('lkpm.perusahaan_id')
            ->findAll();
    }

    // Get statistik per triwulan
    public function getStatistikTriwulan($tahun)
    {
        $result = [];
        for ($i = 1; $i <= 4; $i++) {
            $count = $this->where('triwulan', $i)
                ->where('tahun_laporan', $tahun)
                ->countAllResults();
            $result["Q$i"] = $count;
        }
        return $result;
    }

    // Batch insert dengan validasi duplikat
    public function insertBatchh($data)
    {
        $inserted = 0;
        $duplicates = [];
        $errors = [];

        foreach ($data as $row) {
            // Cek duplikat
            if ($this->cekDuplikat($row['id_laporan'])) {
                $duplicates[] = $row['id_laporan'];
                continue;
            }

            // Insert
            if ($this->insert($row, false)) {
                $inserted++;
            } else {
                $errors[] = [
                    'id_laporan' => $row['id_laporan'],
                    'error' => $this->errors()
                ];
            }
        }

        return [
            'inserted' => $inserted,
            'duplicates' => $duplicates,
            'errors' => $errors
        ];
    }
}
