<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Riwayat Notifikasi</h2>
        <button class="btn btn-primary" onclick="showKirimNotifikasi()">
            <i class="fas fa-paper-plane"></i> Kirim Notifikasi Manual
        </button>
    </div>

    <!-- Statistik Notifikasi -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Terkirim</h6>
                            <h2 class="mb-0 mt-2" id="totalTerkirim">0</h2>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Gagal Terkirim</h6>
                            <h2 class="mb-0 mt-2" id="totalGagal">0</h2>
                        </div>
                        <i class="fas fa-times-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Notifikasi</h6>
                            <h2 class="mb-0 mt-2" id="totalNotifikasi">0</h2>
                        </div>
                        <i class="fas fa-bell fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Jadwal Notifikasi -->
    <div class="alert alert-info">
        <h6 class="alert-heading">
            <i class="fas fa-info-circle"></i> Informasi Jadwal Notifikasi Otomatis
        </h6>
        <p class="mb-0">
            Notifikasi akan dikirim secara otomatis pada tanggal <strong>1-5</strong> di awal setiap triwulan 
            (Januari, April, Juli, Oktober) kepada perusahaan yang belum melaporkan LKPM pada triwulan sebelumnya.
        </p>
    </div>

    <!-- Tabel Riwayat -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-history"></i> Riwayat Pengiriman Notifikasi
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="tableNotifikasi">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Kirim</th>
                            <th>NIB</th>
                            <th>Nama Perusahaan</th>
                            <th>Email Tujuan</th>
                            <th>Triwulan</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($notifikasi)): ?>
                            <tr>
                                <td colspan="9" class="text-center">
                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Belum ada riwayat notifikasi
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($notifikasi as $index => $n): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($n['tanggal_kirim'])) ?></td>
                                    <td><?= $n['nib'] ?></td>
                                    <td><?= $n['nama_perusahaan'] ?></td>
                                    <td>
                                        <a href="mailto:<?= $n['email_tujuan'] ?>">
                                            <?= $n['email_tujuan'] ?>
                                        </a>
                                    </td>
                                    <td><span class="badge bg-info">Q<?= $n['triwulan'] ?></span></td>
                                    <td><?= $n['tahun'] ?></td>
                                    <td>
                                        <?php
                                        $statusBadge = [
                                            'terkirim' => ['class' => 'success', 'icon' => 'check'],
                                            'gagal' => ['class' => 'danger', 'icon' => 'times'],
                                            'pending' => ['class' => 'warning', 'icon' => 'clock']
                                        ];
                                        $badge = $statusBadge[$n['status_kirim']] ?? $statusBadge['pending'];
                                        ?>
                                        <span class="badge bg-<?= $badge['class'] ?>">
                                            <i class="fas fa-<?= $badge['icon'] ?>"></i>
                                            <?= ucfirst($n['status_kirim']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" 
                                                onclick="showPesan('<?= htmlspecialchars($n['pesan'], ENT_QUOTES) ?>')">
                                            <i class="fas fa-envelope"></i> Lihat Pesan
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kirim Notifikasi -->
<div class="modal fade" id="modalKirimNotifikasi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-paper-plane"></i> Kirim Notifikasi Manual
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formKirimNotifikasi">
                    <div class="mb-3">
                        <label class="form-label">Triwulan</label>
                        <select name="triwulan" class="form-select" required>
                            <option value="1">Triwulan 1 (Jan-Mar)</option>
                            <option value="2">Triwulan 2 (Apr-Jun)</option>
                            <option value="3">Triwulan 3 (Jul-Sep)</option>
                            <option value="4">Triwulan 4 (Okt-Des)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select" required>
                            <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                <option value="<?= $y ?>" <?= $y == date('Y') ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <small>
                            <i class="fas fa-exclamation-triangle"></i>
                            Notifikasi akan dikirim ke semua perusahaan yang <strong>belum melaporkan</strong> 
                            LKPM pada triwulan dan tahun yang dipilih.
                        </small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="kirimNotifikasi()">
                    <i class="fas fa-paper-plane"></i> Kirim Notifikasi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lihat Pesan -->
<div class="modal fade" id="modalPesan" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-envelope"></i> Isi Pesan Notifikasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="pesanContent" class="bg-light p-3 rounded" style="white-space: pre-wrap;"></pre>
            </div>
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
    $('#tableNotifikasi').DataTable({
        order: [[1, 'desc']], // Sort by tanggal kirim
        pageLength: 25,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    // Load statistik
    loadStatistik();
});

function loadStatistik() {
    // Count from table (simple approach)
    const terkirim = $('span.badge.bg-success').length;
    const gagal = $('span.badge.bg-danger').length;
    const total = terkirim + gagal;

    $('#totalTerkirim').text(terkirim);
    $('#totalGagal').text(gagal);
    $('#totalNotifikasi').text(total);
}

function showKirimNotifikasi() {
    $('#modalKirimNotifikasi').modal('show');
}

function kirimNotifikasi() {
    if (!confirm('Apakah Anda yakin ingin mengirim notifikasi?')) return;

    const formData = new FormData($('#formKirimNotifikasi')[0]);
    
    showLoading();

    $.ajax({
        url: '/notifikasi/kirim',
        method: 'POST',
        data: Object.fromEntries(formData),
        success: function(response) {
            hideLoading();
            
            if (response.success) {
                alert(`Notifikasi berhasil dikirim!\n\nTerkirim: ${response.data.terkirim}\nGagal: ${response.data.gagal}\nTotal: ${response.data.total}`);
                $('#modalKirimNotifikasi').modal('hide');
                location.reload();
            } else {
                alert('Gagal mengirim notifikasi: ' + response.message);
            }
        },
        error: function() {
            hideLoading();
            alert('Terjadi kesalahan saat mengirim notifikasi');
        }
    });
}

function showPesan(pesan) {
    $('#pesanContent').text(pesan);
    $('#modalPesan').modal('show');
}
</script>
<?= $this->endSection() ?>