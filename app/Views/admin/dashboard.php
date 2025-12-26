<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-cogs"></i>
                </div> 
                <div>
                    <h6 class="text-muted mb-0">Total Services</h6>
                    <h3 class="mb-0"><?= $total_services ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Projects</h6>
                    <h3 class="mb-0"><?= $total_projects ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Team Members</h6>
                    <h3 class="mb-0"><?= $total_team ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="fas fa-comments"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Testimonials</h6>
                    <h3 class="mb-0"><?= $total_testimonials ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Contact Messages</h6>
                    <h3 class="mb-0"><?= $total_messages ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card bg-light">
            <div class="text-center">
                <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                <h6 class="text-muted">Total Konten</h6>
                <h2 class="mb-0 text-primary"><?= ($total_services + $total_projects + $total_team + $total_testimonials) ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-home"></i> Selamat Datang!</h5>
    </div>
    <div class="card-body">
        <h4>Halo, <?= session()->get('full_name') ?>!</h4>
        <p class="mb-4">Selamat datang di Admin Panel <strong>Harmony Decor</strong>. Anda login sebagai <strong><?= session()->get('role') ?></strong>.</p>
        
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 text-center">
                    <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                    <h6>Kelola Services</h6>
                    <p class="text-muted small">Tambah, edit, atau hapus layanan yang ditawarkan</p>
                    <a href="<?= base_url('admin/services') ?>" class="btn btn-sm btn-primary">Kelola Services</a>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 text-center">
                    <i class="fas fa-project-diagram fa-3x text-success mb-3"></i>
                    <h6>Kelola Projects</h6>
                    <p class="text-muted small">Upload dan kelola portfolio project</p>
                    <a href="<?= base_url('admin/projects') ?>" class="btn btn-sm btn-success">Kelola Projects</a>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 text-center">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h6>Kelola Team</h6>
                    <p class="text-muted small">Tambahkan anggota team dan profil mereka</p>
                    <a href="<?= base_url('admin/team') ?>" class="btn btn-sm btn-info">Kelola Team</a>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 text-center">
                    <i class="fas fa-comments fa-3x text-warning mb-3"></i>
                    <h6>Kelola Testimonials</h6>
                    <p class="text-muted small">Tambahkan testimoni dari customer</p>
                    <a href="<?= base_url('admin/testimonials') ?>" class="btn btn-sm btn-warning">Kelola Testimonials</a>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 text-center">
                    <i class="fas fa-envelope fa-3x text-danger mb-3"></i>
                    <h6>Pesan Kontak</h6>
                    <p class="text-muted small">Lihat pesan dari contact form</p>
                    <a href="<?= base_url('admin/contacts') ?>" class="btn btn-sm btn-danger">Lihat Pesan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Aktivitas Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Panel admin siap digunakan! Mulai tambahkan konten dari menu di samping.
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tasks"></i> Quick Tips</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Upload gambar maksimal 2MB</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Gunakan foto square (1:1) untuk team & testimonials</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Isi semua field yang required (*)</li>
                    <li class="mb-0"><i class="fas fa-check-circle text-success"></i> Preview website dengan klik "View Website"</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Quick Info -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Sistem</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>PHP Version:</strong></td>
                        <td><?= phpversion() ?></td>
                    </tr>
                    <tr>
                        <td><strong>CodeIgniter:</strong></td>
                        <td><?= \CodeIgniter\CodeIgniter::CI_VERSION ?></td>
                    </tr>
                    <tr>
                        <td><strong>Environment:</strong></td>
                        <td><span class="badge bg-warning">Development</span></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Your IP:</strong></td>
                        <td><?= $_SERVER['REMOTE_ADDR'] ?? 'Unknown' ?></td>
                    </tr>
                    <tr>
                        <td><strong>Server:</strong></td>
                        <td><?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></td>
                    </tr>
                    <tr>
                        <td><strong>Database:</strong></td>
                        <td><span class="badge bg-success">Connected</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
