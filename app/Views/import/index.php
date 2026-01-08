<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <h2 class="mb-4">Import Data Excel</h2>

    <div class="row">
        <!-- Import Perusahaan -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-building"></i> Import Data Perusahaan
                    </h5>
                </div>
                <div class="card-body">
                    <form id="formPerusahaan" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Pilih File Excel</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted">Format: .xlsx, .xls, .csv (Max 10MB)</small>
                        </div>
                        <div class="mb-3">
                            <a href="/import/template/perusahaan" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Import Perusahaan
                        </button>
                    </form>

                    <!-- Progress -->
                    <div id="progressPerusahaan" class="mt-3" style="display: none;">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: 100%">
                                Memproses...
                            </div>
                        </div>
                    </div>

                    <!-- Result -->
                    <div id="resultPerusahaan" class="mt-3"></div>
                </div>
            </div>
        </div>

        <!-- Import LKPM -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt"></i> Import Data LKPM
                    </h5>
                </div>
                <div class="card-body">
                    <form id="formLkpm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Pilih File Excel</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted">Format: .xlsx, .xls, .csv (Max 10MB)</small>
                        </div>
                        <div class="mb-3">
                            <a href="/import/template/lkpm" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                        </div>
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle"></i> 
                                <strong>Penting:</strong> Data duplikat akan otomatis di-skip untuk menghindari duplikasi.
                            </small>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload"></i> Import LKPM
                        </button>
                    </form>

                    <!-- Progress -->
                    <div id="progressLkpm" class="mt-3" style="display: none;">
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                 role="progressbar" style="width: 100%">
                                Memproses...
                            </div>
                        </div>
                    </div>

                    <!-- Result -->
                    <div id="resultLkpm" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panduan Import -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-question-circle"></i> Panduan Import
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Import Perusahaan:</h6>
                            <ol>
                                <li>Download template Excel</li>
                                <li>Isi data sesuai kolom yang tersedia</li>
                                <li>Pastikan NIB unik untuk setiap perusahaan</li>
                                <li>Upload file Excel</li>
                                <li>Sistem akan update data jika NIB sudah ada</li>
                            </ol>
                        </div>
                        <div class="col-md-6">
                            <h6>Import LKPM:</h6>
                            <ol>
                                <li>Download template Excel</li>
                                <li>Isi data laporan LKPM</li>
                                <li>Pastikan NIB perusahaan sudah terdaftar</li>
                                <li>ID Laporan harus unik (data duplikat akan di-skip)</li>
                                <li>Upload file Excel</li>
                                <li>Status perusahaan akan otomatis diperbarui</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Import Perusahaan
$('#formPerusahaan').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    $('#progressPerusahaan').show();
    $('#resultPerusahaan').html('');

    $.ajax({
        url: '/import/perusahaan',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            $('#progressPerusahaan').hide();
            
            if (response.success) {
                $('#resultPerusahaan').html(`
                    <div class="alert alert-success">
                        <strong>Berhasil!</strong> ${response.message}
                        <ul class="mb-0 mt-2">
                            <li>Data baru: ${response.data.inserted}</li>
                            <li>Data diperbarui: ${response.data.updated}</li>
                            <li>Total diproses: ${response.data.total}</li>
                        </ul>
                    </div>
                `);
                $('#formPerusahaan')[0].reset();
            } else {
                $('#resultPerusahaan').html(`
                    <div class="alert alert-danger">
                        <strong>Gagal!</strong> ${response.message}
                    </div>
                `);
            }
        },
        error: function() {
            $('#progressPerusahaan').hide();
            $('#resultPerusahaan').html(`
                <div class="alert alert-danger">
                    <strong>Error!</strong> Terjadi kesalahan saat import.
                </div>
            `);
        }
    });
});

// Import LKPM
$('#formLkpm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    $('#progressLkpm').show();
    $('#resultLkpm').html('');

    $.ajax({
        url: '/import/lkpm',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            $('#progressLkpm').hide();
            
            if (response.success) {
                let alertClass = 'alert-success';
                let message = response.message;
                
                if (response.data.duplicates > 0 || response.data.not_found > 0) {
                    alertClass = 'alert-warning';
                }
                
                $('#resultLkpm').html(`
                    <div class="alert ${alertClass}">
                        <strong>${alertClass === 'alert-success' ? 'Berhasil!' : 'Perhatian!'}</strong> ${message}
                        <ul class="mb-0 mt-2">
                            <li>Data berhasil diimport: ${response.data.inserted}</li>
                            <li>Data duplikat (di-skip): ${response.data.duplicates}</li>
                            <li>NIB tidak ditemukan: ${response.data.not_found}</li>
                            <li>Total diproses: ${response.data.total}</li>
                        </ul>
                    </div>
                `);
                $('#formLkpm')[0].reset();
            } else {
                $('#resultLkpm').html(`
                    <div class="alert alert-danger">
                        <strong>Gagal!</strong> ${response.message}
                    </div>
                `);
            }
        },
        error: function() {
            $('#progressLkpm').hide();
            $('#resultLkpm').html(`
                <div class="alert alert-danger">
                    <strong>Error!</strong> Terjadi kesalahan saat import.
                </div>
            `);
        }
    });
});
</script>
<?= $this->endSection() ?>