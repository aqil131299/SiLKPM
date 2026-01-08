<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Laporan Tahunan LKPM</h2>
            <p class="text-muted mb-0">Ringkasan laporan untuk tahun <?= $tahun ?></p>
        </div>
        <div>
            <select class="form-select d-inline-block w-auto me-2" id="selectTahun" onchange="changeTahun()">
                <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                    <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <button class="btn btn-success" onclick="exportExcel()">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Aktif Lapor</h6>
                            <h2 class="mb-0 mt-2"><?= $statistik['aktif'] ?></h2>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Tidak Aktif</h6>
                            <h2 class="mb-0 mt-2"><?= $statistik['tidak_aktif'] ?></h2>
                        </div>
                        <i class="fas fa-exclamation-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Tidak Pernah</h6>
                            <h2 class="mb-0 mt-2"><?= $statistik['tidak_pernah'] ?></h2>
                        </div>
                        <i class="fas fa-times-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Perusahaan</h6>
                            <h2 class="mb-0 mt-2"><?= $statistik['total'] ?></h2>
                        </div>
                        <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Agregat -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-table"></i> Data Agregat Laporan Tahun <?= $tahun ?>
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($laporan)): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Tidak ada data laporan untuk tahun <?= $tahun ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tableLaporan">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>NIB</th>
                                <th>Nama Perusahaan</th>
                                <th>Jumlah Laporan</th>
                                <th>Laporan Terakhir</th>
                                <th>Total Modal Kerja</th>
                                <th>Total Modal Tetap</th>
                                <th>Total Modal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalModalKerja = 0;
                            $totalModalTetap = 0;
                            foreach ($laporan as $index => $l): 
                                $totalModal = $l['total_modal_kerja'] + $l['total_modal_tetap'];
                                $totalModalKerja += $l['total_modal_kerja'];
                                $totalModalTetap += $l['total_modal_tetap'];
                            ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $l['nib'] ?></td>
                                    <td><?= $l['nama_perusahaan'] ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= $l['jumlah_laporan'] ?></span>
                                    </td>
                                    <td>
                                        <?php if ($l['laporan_terakhir']): ?>
                                            <?= date('d/m/Y', strtotime($l['laporan_terakhir'])) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        Rp <?= number_format($l['total_modal_kerja'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end">
                                        Rp <?= number_format($l['total_modal_tetap'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end">
                                        <strong>Rp <?= number_format($totalModal, 0, ',', '.') ?></strong>
                                    </td>
                                    <td>
                                        <a href="/dashboard/detail/<?= $l['perusahaan_id'] ?? '#' ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="5" class="text-end">TOTAL:</th>
                                <th class="text-end">Rp <?= number_format($totalModalKerja, 0, ',', '.') ?></th>
                                <th class="text-end">Rp <?= number_format($totalModalTetap, 0, ',', '.') ?></th>
                                <th class="text-end">
                                    <strong>Rp <?= number_format($totalModalKerja + $totalModalTetap, 0, ',', '.') ?></strong>
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ringkasan per Triwulan -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar"></i> Ringkasan per Triwulan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Triwulan <?= $i ?></h6>
                                        <h2 class="text-primary" id="countQ<?= $i ?>">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </h2>
                                        <small class="text-muted">Laporan</small>
                                    </div>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#tableLaporan').DataTable({
        order: [[3, 'desc']], // Sort by jumlah laporan
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        footerCallback: function() {
            // Optional: additional footer calculations
        }
    });

    // Load statistik triwulan
    loadStatistikTriwulan();
});

function changeTahun() {
    const tahun = $('#selectTahun').val();
    window.location.href = `/laporan/tahunan/${tahun}`;
}

function exportExcel() {
    const tahun = $('#selectTahun').val();
    window.location.href = `/laporan/export/${tahun}`;
}

function loadStatistikTriwulan() {
    const tahun = $('#selectTahun').val();
    
    for (let i = 1; i <= 4; i++) {
        $.ajax({
            url: `/api/laporan/triwulan/${i}/${tahun}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $(`#countQ${i}`).html(response.total);
                } else {
                    $(`#countQ${i}`).html('0');
                }
            },
            error: function() {
                $(`#countQ${i}`).html('<i class="fas fa-times text-danger"></i>');
            }
        });
    }
}
</script>
<?= $this->endSection() ?>