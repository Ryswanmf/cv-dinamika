<div class="container-fluid px-4">
    <h1 class="mt-4">Website Settings</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
        <li class="breadcrumb-item active">Settings</li>
    </ol>

    <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/settings/update') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <!-- Site Information -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Site Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="site_name" class="form-label">Site Name</label>
                        <input type="text" class="form-control" id="site_name" name="site_name" value="<?= esc($settings['site_name'] ?? 'iSTUDIO') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="site_tagline" class="form-label">Site Tagline</label>
                        <input type="text" class="form-control" id="site_tagline" name="site_tagline" value="<?= esc($settings['site_tagline'] ?? 'Interior Design & Architecture') ?>">
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label for="site_description" class="form-label">Site Description</label>
                        <textarea class="form-control" id="site_description" name="site_description" rows="3"><?= esc($settings['site_description'] ?? 'Professional interior design and architecture services') ?></textarea>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="site_logo" class="form-label">Site Logo</label>
                        <input type="file" class="form-control" id="site_logo" name="site_logo" accept="image/*">
                        <small class="text-muted">Max file size: 2MB. Leave empty to keep current logo.</small>
                        <?php if(isset($settings['site_logo']) && $settings['site_logo']): ?>
                        <div class="mt-2">
                            <img src="<?= base_url('uploads/settings/' . $settings['site_logo']) ?>" alt="Current Logo" style="max-height: 60px;">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-phone me-1"></i>
                Contact Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="contact_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?= esc($settings['contact_email'] ?? 'info@istudio.com') ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="contact_phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?= esc($settings['contact_phone'] ?? '+1 234 567 890') ?>">
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label for="contact_address" class="form-label">Address</label>
                        <textarea class="form-control" id="contact_address" name="contact_address" rows="2"><?= esc($settings['contact_address'] ?? '123 Street, New York, USA') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-share-alt me-1"></i>
                Social Media Links
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="facebook_url" class="form-label"><i class="fab fa-facebook"></i> Facebook</label>
                        <input type="url" class="form-control" id="facebook_url" name="facebook_url" value="<?= esc($settings['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="twitter_url" class="form-label"><i class="fab fa-twitter"></i> Twitter</label>
                        <input type="url" class="form-control" id="twitter_url" name="twitter_url" value="<?= esc($settings['twitter_url'] ?? '') ?>" placeholder="https://twitter.com/yourhandle">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="instagram_url" class="form-label"><i class="fab fa-instagram"></i> Instagram</label>
                        <input type="url" class="form-control" id="instagram_url" name="instagram_url" value="<?= esc($settings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/yourhandle">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="linkedin_url" class="form-label"><i class="fab fa-linkedin"></i> LinkedIn</label>
                        <input type="url" class="form-control" id="linkedin_url" name="linkedin_url" value="<?= esc($settings['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/company/yourcompany">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="youtube_url" class="form-label"><i class="fab fa-youtube"></i> YouTube</label>
                        <input type="url" class="form-control" id="youtube_url" name="youtube_url" value="<?= esc($settings['youtube_url'] ?? '') ?>" placeholder="https://youtube.com/c/yourchannel">
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Settings -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-file-alt me-1"></i>
                Content Settings
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="about_us" class="form-label">About Us Text</label>
                    <textarea class="form-control" id="about_us" name="about_us" rows="5"><?= esc($settings['about_us'] ?? 'We are a professional interior design and architecture company...') ?></textarea>
                    <small class="text-muted">This text will appear on the About page</small>
                </div>
                
                <div class="mb-3">
                    <label for="footer_text" class="form-label">Footer Copyright Text</label>
                    <input type="text" class="form-control" id="footer_text" name="footer_text" value="<?= esc($settings['footer_text'] ?? '© 2025 iSTUDIO. All Rights Reserved.') ?>">
                </div>
            </div>
        </div>

        <div class="text-end mb-4">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Save Settings
            </button>
        </div>
    </form>
</div>
