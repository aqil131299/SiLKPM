<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLkpmTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_laporan' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'unique' => true,
            ],
            'perusahaan_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'nib' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'nama_pelaku_usaha' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'kode_proyek' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'skala_risiko' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'kbli' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'tanggal_laporan' => [
                'type' => 'DATE',
            ],
            'periode_laporan' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'tahun_laporan' => [
                'type' => 'YEAR',
            ],
            'triwulan' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'comment' => '1=Q1, 2=Q2, 3=Q3, 4=Q4',
            ],
            'modal_kerja_sebelum' => [
                'type' => 'BIGINT',
                'default' => 0,
            ],
            'modal_tetap_sebelum' => [
                'type' => 'BIGINT',
                'default' => 0,
            ],
            'modal_kerja_periode' => [
                'type' => 'BIGINT',
                'default' => 0,
            ],
            'modal_tetap_periode' => [
                'type' => 'BIGINT',
                'default' => 0,
            ],
            'akumulasi_modal_kerja' => [
                'type' => 'BIGINT',
                'default' => 0,
            ],
            'akumulasi_modal_tetap' => [
                'type' => 'BIGINT',
                'default' => 0,
            ],
            'tenaga_kerja_laki' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'tenaga_kerja_wanita' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'status_laporan' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'catatan_permasalahan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addKey('id_laporan');
        $this->forge->addKey('perusahaan_id');
        $this->forge->addForeignKey('perusahaan_id', 'perusahaan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('lkpm');
    }

    public function down()
    {
        $this->forge->dropTable('lkpm');
    }
}