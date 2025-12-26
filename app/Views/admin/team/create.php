<div class="container-fluid px-4">
    <h1 class="mt-4">Add New Team Member</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('admin/team') ?>">Team</a></li>
        <li class="breadcrumb-item active">Add New</li>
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
            <i class="fas fa-user me-1"></i>
            Member Information
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/team/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= old('name') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="position" class="form-label">Position</label>
                        <input type="text" class="form-control" id="position" name="position" value="<?= old('position') ?>" placeholder="e.g., Senior Designer" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Photo</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                    <small class="text-muted">Max file size: 2MB. Recommended: Square image (500x500px)</small>
                </div>

                <hr>
                <h5 class="mb-3">Social Media Links (Optional)</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="facebook" class="form-label"><i class="fab fa-facebook"></i> Facebook</label>
                        <input type="url" class="form-control" id="facebook" name="facebook" value="<?= old('facebook') ?>" placeholder="https://facebook.com/username">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="twitter" class="form-label"><i class="fab fa-twitter"></i> Twitter</label>
                        <input type="url" class="form-control" id="twitter" name="twitter" value="<?= old('twitter') ?>" placeholder="https://twitter.com/username">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="instagram" class="form-label"><i class="fab fa-instagram"></i> Instagram</label>
                        <input type="url" class="form-control" id="instagram" name="instagram" value="<?= old('instagram') ?>" placeholder="https://instagram.com/username">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="linkedin" class="form-label"><i class="fab fa-linkedin"></i> LinkedIn</label>
                        <input type="url" class="form-control" id="linkedin" name="linkedin" value="<?= old('linkedin') ?>" placeholder="https://linkedin.com/in/username">
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="<?= base_url('admin/team') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
