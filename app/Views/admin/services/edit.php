<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Service</h5>
    </div>
    <div class="card-body">
        <?php if (session()->has('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/services/update/' . $service['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" 
                               value="<?= old('title', $service['title']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="5" required><?= old('description', $service['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Icon Class (FontAwesome)</label>
                        <input type="text" name="icon" class="form-control" 
                               value="<?= old('icon', $service['icon']) ?>" 
                               placeholder="Ex: fas fa-cog">
                        <small class="text-muted">Visit <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a> for icon list</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <?php if ($service['image']): ?>
                            <div class="mb-2">
                                <img src="<?= base_url('uploads/services/' . $service['image']) ?>" 
                                     class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image. Recommended size: 800x600px</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Order Number</label>
                        <input type="number" name="order_num" class="form-control" 
                               value="<?= old('order_num', $service['order_num']) ?>">
                        <small class="text-muted">Lower number appears first</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" <?= old('is_active', $service['is_active']) == 1 ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= old('is_active', $service['is_active']) == 0 ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <hr>

                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save"></i> Update Service
                    </button>
                    <a href="<?= base_url('admin/services') ?>" class="btn btn-secondary w-100">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
