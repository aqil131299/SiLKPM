<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Perusahaan</h2>
        <div>
            <a href="/import" class="btn btn-primary">
                <i class="fas fa-upload"></i> Import Data
            </a>
            <button class="btn btn-success" onclick="exportData()">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
        </div>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav nav-tabs mb-4" id="statusTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-status="all" onclick="filterByStatus('all')">
                <i class="fas fa-list"></i> Semua (<?= $statistik['total'] ?? 0 ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-success" data-status="aktif" onclick="filterByStatus('aktif')">
                <i class="fas fa-check-circle"></i> Aktif Lapor (<?= $statistik['aktif'] ?? 0 ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-warning" data-status="tidak_aktif" onclick="filterByStatus('tidak_aktif')">
                <i class="fas fa-exclamation-circle"></i> Tidak Aktif (<?= $statistik['tidak_aktif'] ?? 0 ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-danger" data-status="tidak_pernah" onclick="filterByStatus('tidak_pernah')">
                <i class="fas fa-times-circle"></i> Tidak Pernah (<?= $statistik['tidak_pernah'] ?? 0 ?>)
            </button>
        </li>
    </ul>

    <!-- Tabel Perusahaan -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablePerusahaan" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIB</th>
                            <th>Nama Perusahaan</th>
                            <th>KBLI</th>
                            <th>Skala Risiko</th>
                            <th>Kecamatan</th>
                            <th>Kelurahan</th>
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

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Perusahaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetailContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let currentStatus = 'all';
let table;

$(document).ready(function() {
    initDataTable();
});

function initDataTable() {
    table = $('#tablePerusahaan').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/api/perusahaan',
            data: function(d) {
                d.status = currentStatus;
            }
        },
        columns: [
            { 
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'nib' },
            { data: 'nama_perusahaan' },
            { 
                data: 'kbli',
                render: function(data) {
                    return data || '-';
                }
            },
            { 
                data: 'skala_risiko',
                render: function(data) {
                    return data || '-';
                }
            },
            { 
                data: 'kecamatan',
                render: function(data) {
                    return data || '-';
                }
            },
            { 
                data: 'kelurahan',
                render: function(data) {
                    return data || '-';
                }
            },
            { 
                data: 'status_laporan',
                render: function(data) {
                    const badges = {
                        'aktif': { class: 'success', icon: 'check-circle', text: 'Aktif Lapor' },
                        'tidak_aktif': { class: 'warning', icon: 'exclamation-circle', text: 'Tidak Aktif' },
                        'tidak_pernah': { class: 'danger', icon: 'times-circle', text: 'Tidak Pernah' }
                    };
                    const badge = badges[data] || badges['tidak_pernah'];
                    return `<span class="badge bg-${badge.class}">
                        <i class="fas fa-${badge.icon}"></i> ${badge.text}
                    </span>`;
                }
            },
            { 
                data: 'jumlah_laporan',
                render: function(data) {
                    return `<span class="badge bg-info">${data}</span>`;
                }
            },
            { 
                data: 'tanggal_laporan_terakhir',
                render: function(data) {
                    if (!data) return '<span class="text-muted">-</span>';
                    return new Date(data).toLocaleDateString('id-ID');
                }
            },
            { 
                data: 'id',
                render: function(data) {
                    return `
                        <button class="btn btn-sm btn-info" onclick="showDetail(${data})">
                            <i class="fas fa-eye"></i> Detail
                        </button>
                    `;
                }
            }
        ],
        order: [[1, 'asc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });
}

function filterByStatus(status) {
    currentStatus = status;
    
    // Update active tab
    $('#statusTabs button').removeClass('active');
    $(`#statusTabs button[data-status="${status}"]`).addClass('active');
    
    // Reload table
    table.ajax.reload();
}

function showDetail(id) {
    $('#modalDetail').modal('show');
    $('#modalDetailContent').html(`
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `);

    $.ajax({
        url: `/api/perusahaan/${id}`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                const p = response.data.perusahaan;
                const laporan = response.data.laporan;
                
                let html = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">NIB</th>
                                    <td>${p.nib}</td>
                                </tr>
                                <tr>
                                    <th>Nama Perusahaan</th>
                                    <td>${p.nama_perusahaan}</td>
                                </tr>
                                <tr>
                                    <th>KBLI</th>
                                    <td>${p.kbli || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Skala Risiko</th>
                                    <td>${p.skala_risiko || '-'}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Kecamatan</th>
                                    <td>${p.kecamatan || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Kelurahan</th>
                                    <td>${p.kelurahan || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Email Petugas</th>
                                    <td>${p.email_petugas || '-'}</td>
                                </tr>
                                <tr>
                                    <th>No. Telp</th>
                                    <td>${p.no_telp_petugas || '-'}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h6>Riwayat Laporan LKPM</h6>
                    ${laporan.length > 0 ? `
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Periode</th>
                                        <th>Tahun</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${laporan.map(l => `
                                        <tr>
                                            <td>${new Date(l.tanggal_laporan).toLocaleDateString('id-ID')}</td>
                                            <td>${l.periode_laporan}</td>
                                            <td>${l.tahun_laporan}</td>
                                            <td><span class="badge bg-secondary">${l.status_laporan}</span></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    ` : '<p class="text-muted">Belum ada riwayat laporan</p>'}
                `;
                
                $('#modalDetailContent').html(html);
            }
        },
        error: function() {
            $('#modalDetailContent').html(`
                <div class="alert alert-danger">
                    Gagal memuat detail perusahaan
                </div>
            `);
        }
    });
}

function exportData() {
    window.location.href = `/dashboard/export/${currentStatus}`;
}
</script>
<?= $this->endSection() ?>