<div class="container-fluid px-4">
    <h1 class="mt-4">Manage Testimonials</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item active">Testimonials</li>
    </ol>

    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-comments me-1"></i>
            Testimonials List
            <a href="<?= base_url('admin/testimonials/create') ?>" class="btn btn-primary btn-sm float-end">
                <i class="fas fa-plus"></i> Add New Testimonial
            </a>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Message</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($testimonials as $testimonial): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="<?= base_url('uploads/testimonials/' . $testimonial['photo']) ?>" alt="<?= esc($testimonial['name']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                        </td>
                        <td><?= esc($testimonial['name']) ?></td>
                        <td><?= esc($testimonial['position']) ?></td>
                        <td><?= esc(substr($testimonial['message'], 0, 50)) ?>...</td>
                        <td>
                            <?php for($i = 0; $i < $testimonial['rating']; $i++): ?>
                                <i class="fas fa-star text-warning"></i>
                            <?php endfor; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/testimonials/edit/' . $testimonial['id']) ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('admin/testimonials/delete/' . $testimonial['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
