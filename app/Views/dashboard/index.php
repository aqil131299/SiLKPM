<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <h2 class="mb-4">Dashboard LKPM</h2>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Aktif Lapor</h5>
                    <h2 class="mb-0"><?= $statistik['aktif'] ?></h2>
                    <small>Perusahaan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Tidak Aktif</h5>
                    <h2 class="mb-0"><?= $statistik['tidak_aktif'] ?></h2>
                    <small>Perusahaan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Tidak Pernah</h5>
                    <h2 class="mb-0"><?= $statistik['tidak_pernah'] ?></h2>
                    <small>Perusahaan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total</h5>
                    <h2 class="mb-0"><?= $statistik['total'] ?></h2>
                    <small>Perusahaan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Triwulan -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Laporan Per Triwulan Tahun <?= $tahun_aktif ?></h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTriwulan"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="/import" class="btn btn-primary me-2">
                        <i class="fas fa-upload"></i> Import Data
                    </a>
                    <a href="/dashboard/perusahaan" class="btn btn-info me-2">
                        <i class="fas fa-building"></i> Lihat Perusahaan
                    </a>
                    <a href="/laporan/tahunan" class="btn btn-success me-2">
                        <i class="fas fa-file-export"></i> Laporan Tahunan
                    </a>
                    <button class="btn btn-warning" onclick="kirimNotifikasi()">
                        <i class="fas fa-bell"></i> Kirim Notifikasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Perusahaan -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Perusahaan</h5>
                    <select id="filterStatus" class="form-select w-auto">
                        <option value="all">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                        <option value="tidak_pernah">Tidak Pernah</option>
                    </select>
                </div>
                <div class="card-body">
                    <table id="tablePerusahaan" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>NIB</th>
                                <th>Nama Perusahaan</th>
                                <th>Kecamatan</th>
                                <th>Status</th>
                                <th>Jumlah Laporan</th>
                                <th>Laporan Terakhir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart Triwulan
const ctx = document.getElementById('chartTriwulan').getContext('2d');
const chartTriwulan = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Triwulan 1', 'Triwulan 2', 'Triwulan 3', 'Triwulan 4'],
        datasets: [{
            label: 'Jumlah Laporan',
            data: [
                <?= $statistik_triwulan['Q1'] ?>,
                <?= $statistik_triwulan['Q2'] ?>,
                <?= $statistik_triwulan['Q3'] ?>,
                <?= $statistik_triwulan['Q4'] ?>
            ],
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    }
});

// DataTable
const table = $('#tablePerusahaan').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: '/api/perusahaan',
        data: function(d) {
            d.status = $('#filterStatus').val();
        }
    },
    columns: [
        { data: 'nib' },
        { data: 'nama_perusahaan' },
        { data: 'kecamatan' },
        { 
            data: 'status_laporan',
            render: function(data) {
                const badges = {
                    'aktif': 'success',
                    'tidak_aktif': 'warning',
                    'tidak_pernah': 'danger'
                };
                return `<span class="badge bg-${badges[data]}">${data.replace('_', ' ').toUpperCase()}</span>`;
            }
        },
        { data: 'jumlah_laporan' },
        { data: 'tanggal_laporan_terakhir' },
        { 
            data: 'id',
            render: function(data) {
                return `<a href="/dashboard/detail/${data}" class="btn btn-sm btn-info">Detail</a>`;
            }
        }
    ]
});

// Filter change
$('#filterStatus').on('change', function() {
    table.ajax.reload();
});

// Kirim notifikasi
function kirimNotifikasi() {
    if (!confirm('Kirim notifikasi ke perusahaan yang belum lapor?')) return;
    
    $.ajax({
        url: '/notifikasi/kirim',
        method: 'POST',
        success: function(response) {
            alert(response.message);
        }
    });
}
</script>
<?= $this->endSection() ?>