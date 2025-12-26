<div class="container-fluid px-4">
    <h1 class="mt-4">Manage Team</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item active">Team</li>
    </ol>

    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-1"></i>
            Team Members List
            <a href="<?= base_url('admin/team/create') ?>" class="btn btn-primary btn-sm float-end">
                <i class="fas fa-plus"></i> Add New Member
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
                        <th>Social Media</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($team as $member): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="<?= base_url('uploads/team/' . $member['photo']) ?>" alt="<?= esc($member['name']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                        </td>
                        <td><?= esc($member['name']) ?></td>
                        <td><?= esc($member['position']) ?></td>
                        <td>
                            <?php if($member['facebook']): ?><i class="fab fa-facebook text-primary"></i> <?php endif; ?>
                            <?php if($member['twitter']): ?><i class="fab fa-twitter text-info"></i> <?php endif; ?>
                            <?php if($member['instagram']): ?><i class="fab fa-instagram text-danger"></i> <?php endif; ?>
                            <?php if($member['linkedin']): ?><i class="fab fa-linkedin text-primary"></i> <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/team/edit/' . $member['id']) ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('admin/team/delete/' . $member['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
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
