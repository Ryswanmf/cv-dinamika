<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-cogs"></i> Manage Services</h5>
        <a href="<?= base_url('admin/services/create') ?>" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Add New Service
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover dataTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Image</th>
                        <th width="20%">Title</th>
                        <th width="35%">Description</th>
                        <th width="10%">Icon</th>
                        <th width="5%">Order</th>
                        <th width="5%">Status</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $key => $service): ?>
                            <tr>
                                <td><?= $key + 1 ?></td>
                                <td>
                                    <?php if ($service['image']): ?>
                                        <img src="<?= base_url('uploads/services/' . $service['image']) ?>" 
                                             class="img-thumbnail" style="max-width: 60px;">
                                    <?php else: ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($service['title']) ?></td>
                                <td><?= esc(substr($service['description'], 0, 100)) ?>...</td>
                                <td>
                                    <?php if ($service['icon']): ?>
                                        <i class="<?= $service['icon'] ?> fa-2x"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?= $service['order_num'] ?></td>
                                <td>
                                    <?php if ($service['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/services/edit/' . $service['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/services/delete/' . $service['id']) ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus service ini?')"
                                       title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data service</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
