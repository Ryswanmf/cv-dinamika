<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Testimonial</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('admin/testimonials') ?>">Testimonials</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php if(session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
            <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-comment me-1"></i>
            Edit Testimonial Information
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/testimonials/update/' . $testimonial['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Customer Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= esc($testimonial['name']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="position" class="form-label">Position/Company</label>
                        <input type="text" class="form-control" id="position" name="position" value="<?= esc($testimonial['position']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Testimonial Message</label>
                    <textarea class="form-control" id="message" name="message" rows="4" required><?= esc($testimonial['message']) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select class="form-select" id="rating" name="rating" required>
                            <option value="5" <?= $testimonial['rating'] == 5 ? 'selected' : '' ?>>5 Stars - Excellent</option>
                            <option value="4" <?= $testimonial['rating'] == 4 ? 'selected' : '' ?>>4 Stars - Very Good</option>
                            <option value="3" <?= $testimonial['rating'] == 3 ? 'selected' : '' ?>>3 Stars - Good</option>
                            <option value="2" <?= $testimonial['rating'] == 2 ? 'selected' : '' ?>>2 Stars - Fair</option>
                            <option value="1" <?= $testimonial['rating'] == 1 ? 'selected' : '' ?>>1 Star - Poor</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="photo" class="form-label">Customer Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        <small class="text-muted">Max file size: 2MB. Leave empty to keep current photo.</small>
                        <?php if($testimonial['photo']): ?>
                        <div class="mt-2">
                            <img src="<?= base_url('uploads/testimonials/' . $testimonial['photo']) ?>" alt="Current Photo" style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="<?= base_url('admin/testimonials') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Testimonial
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
