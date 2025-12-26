<div class="container-fluid px-4">
    <h1 class="mt-4">View Message</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('admin/contacts') ?>">Contact Messages</a></li>
        <li class="breadcrumb-item active">View</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-envelope-open me-1"></i>
            Message Details
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>Date Received:</strong>
                </div>
                <div class="col-md-9">
                    <?= date('d F Y, H:i:s', strtotime($contact['created_at'])) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>From:</strong>
                </div>
                <div class="col-md-9">
                    <?= esc($contact['name']) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>Email:</strong>
                </div>
                <div class="col-md-9">
                    <a href="mailto:<?= esc($contact['email']) ?>"><?= esc($contact['email']) ?></a>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>Subject:</strong>
                </div>
                <div class="col-md-9">
                    <?= esc($contact['subject']) ?>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-12">
                    <strong>Message:</strong>
                    <div class="mt-2 p-3 bg-light rounded">
                        <?= nl2br(esc($contact['message'])) ?>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="<?= base_url('admin/contacts') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Messages
                </a>
                <a href="mailto:<?= esc($contact['email']) ?>" class="btn btn-primary">
                    <i class="fas fa-reply"></i> Reply via Email
                </a>
                <a href="<?= base_url('admin/contacts/delete/' . $contact['id']) ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this message?')">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </div>
    </div>
</div>
