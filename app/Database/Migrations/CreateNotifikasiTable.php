<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotifikasiTable extends Migration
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
            'perusahaan_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'triwulan' => [
                'type' => 'TINYINT',
                'constraint' => 1,
            ],
            'tahun' => [
                'type' => 'YEAR',
            ],
            'tanggal_kirim' => [
                'type' => 'DATE',
            ],
            'status_kirim' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'terkirim', 'gagal'],
                'default' => 'pending',
            ],
            'email_tujuan' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'pesan' => [
                'type' => 'TEXT',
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
        $this->forge->addKey('perusahaan_id');
        $this->forge->addKey(['triwulan', 'tahun']);
        $this->forge->addForeignKey('perusahaan_id', 'perusahaan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifikasi');
    }

    public function down()
    {
        $this->forge->dropTable('notifikasi');
    }
}