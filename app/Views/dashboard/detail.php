<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Perusahaan</h2>
        <a href="/dashboard/perusahaan" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Info Perusahaan -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-building"></i> Informasi Perusahaan
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">NIB</th>
                            <td>: <?= $perusahaan['nib'] ?></td>
                        </tr>
                        <tr>
                            <th>Nama Perusahaan</th>
                            <td>: <?= $perusahaan['nama_perusahaan'] ?></td>
                        </tr>
                        <tr>
                            <th>KBLI</th>
                            <td>: <?= $perusahaan['kbli'] ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Skala Risiko</th>
                            <td>: 
                                <?php if ($perusahaan['skala_risiko']): ?>
                                    <span class="badge bg-info"><?= $perusahaan['skala_risiko'] ?></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status Laporan</th>
                            <td>: 
                                <?php
                                $badges = [
                                    'aktif' => ['class' => 'success', 'icon' => 'check-circle', 'text' => 'Aktif Lapor'],
                                    'tidak_aktif' => ['class' => 'warning', 'icon' => 'exclamation-circle', 'text' => 'Tidak Aktif'],
                                    'tidak_pernah' => ['class' => 'danger', 'icon' => 'times-circle', 'text' => 'Tidak Pernah']
                                ];
                                $badge = $badges[$perusahaan['status_laporan']] ?? $badges['tidak_pernah'];
                                ?>
                                <span class="badge bg-<?= $badge['class'] ?>">
                                    <i class="fas fa-<?= $badge['icon'] ?>"></i> <?= $badge['text'] ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Alamat</th>
                            <td>: <?= $perusahaan['alamat'] ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td>: <?= $perusahaan['kecamatan'] ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td>: <?= $perusahaan['kelurahan'] ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Kab/Kota</th>
                            <td>: <?= $perusahaan['kab_kota'] ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Provinsi</th>
                            <td>: <?= $perusahaan['provinsi'] ?? '-' ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <hr>
            
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-user"></i> Kontak Petugas</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="40%">Email</th>
                            <td>: 
                                <?php if ($perusahaan['email_petugas']): ?>
                                    <a href="mailto:<?= $perusahaan['email_petugas'] ?>">
                                        <?= $perusahaan['email_petugas'] ?>
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>No. Telp/HP</th>
                            <td>: 
                                <?php if ($perusahaan['no_telp_petugas']): ?>
                                    <a href="tel:<?= $perusahaan['no_telp_petugas'] ?>">
                                        <?= $perusahaan['no_telp_petugas'] ?>
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-chart-bar"></i> Statistik Laporan</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="40%">Total Laporan</th>
                            <td>: <span class="badge bg-primary"><?= $perusahaan['jumlah_laporan'] ?></span></td>
                        </tr>
                        <tr>
                            <th>Laporan Terakhir</th>
                            <td>: 
                                <?php if ($perusahaan['tanggal_laporan_terakhir']): ?>
                                    <?= date('d F Y', strtotime($perusahaan['tanggal_laporan_terakhir'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">Belum ada laporan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Laporan -->
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-file-alt"></i> Riwayat Laporan LKPM
            </h5>
            <span class="badge bg-light text-dark"><?= count($laporan) ?> Laporan</span>
        </div>
        <div class="card-body">
            <?php if (empty($laporan)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Belum ada riwayat laporan LKPM untuk perusahaan ini.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover" id="tableLaporan">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Laporan</th>
                                <th>Tanggal Laporan</th>
                                <th>Periode</th>
                                <th>Triwulan</th>
                                <th>Tahun</th>
                                <th>Modal Kerja</th>
                                <th>Modal Tetap</th>
                                <th>TK Laki-laki</th>
                                <th>TK Wanita</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporan as $index => $l): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><code><?= $l['id_laporan'] ?></code></td>
                                    <td><?= date('d/m/Y', strtotime($l['tanggal_laporan'])) ?></td>
                                    <td><?= $l['periode_laporan'] ?></td>
                                    <td><span class="badge bg-info">Q<?= $l['triwulan'] ?></span></td>
                                    <td><?= $l['tahun_laporan'] ?></td>
                                    <td>Rp <?= number_format($l['modal_kerja_periode'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($l['modal_tetap_periode'], 0, ',', '.') ?></td>
                                    <td><?= $l['tenaga_kerja_laki'] ?></td>
                                    <td><?= $l['tenaga_kerja_wanita'] ?></td>
                                    <td>
                                        <?php
                                        $statusClass = match($l['status_laporan']) {
                                            'TERKIRIM' => 'success',
                                            'DRAFT' => 'warning',
                                            'DRAF' => 'warning',
                                            default => 'secondary'
                                        };
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>"><?= $l['status_laporan'] ?></span>
                                    </td>
                                    <td>
                                        <?php if ($l['catatan_permasalahan']): ?>
                                            <button class="btn btn-sm btn-outline-info" 
                                                    onclick="showCatatan('<?= htmlspecialchars($l['catatan_permasalahan'], ENT_QUOTES) ?>')">
                                                <i class="fas fa-comment"></i>
                                            </button>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Catatan -->
<div class="modal fade" id="modalCatatan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Catatan Permasalahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="catatanContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#tableLaporan').DataTable({
        order: [[2, 'desc']], // Sort by tanggal laporan
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
});

function showCatatan(catatan) {
    $('#catatanContent').html('<p>' + catatan + '</p>');
    $('#modalCatatan').modal('show');
}
</script>
<?= $this->endSection() ?>