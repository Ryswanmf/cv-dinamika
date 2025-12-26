<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">Team</h1>
            </div>
            <div class="col-lg-6 animated slideInRight">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                        <li class="breadcrumb-item"><a class="text-primary" href="<?= base_url() ?>">Home</a></li>
                        <li class="breadcrumb-item text-secondary active" aria-current="page">Team</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Team Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-5">Our Professional <span class="text-uppercase text-primary bg-light px-2">Designers</span></h1>
        <div class="row g-4">
            <?php foreach($team as $member): ?>
            <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                <div class="team-item position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="<?= base_url('uploads/team/' . $member['photo']) ?>" alt="<?= esc($member['name']) ?>">
                    <div class="team-overlay">
                        <small class="mb-2"><?= esc($member['position']) ?></small>
                        <h4 class="lh-base text-light"><?= esc($member['name']) ?></h4>
                        <div class="d-flex justify-content-center">
                            <?php if($member['facebook']): ?>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="<?= esc($member['facebook']) ?>">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <?php endif; ?>
                            <?php if($member['twitter']): ?>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="<?= esc($member['twitter']) ?>">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <?php endif; ?>
                            <?php if($member['instagram']): ?>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="<?= esc($member['instagram']) ?>">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <?php endif; ?>
                            <?php if($member['linkedin']): ?>
                            <a class="btn btn-outline-primary btn-sm-square border-2 me-2" href="<?= esc($member['linkedin']) ?>">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Team End -->
