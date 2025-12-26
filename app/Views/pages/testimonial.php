<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">Testimonial</h1>
            </div>
            <div class="col-lg-6 animated slideInRight">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                        <li class="breadcrumb-item"><a class="text-primary" href="<?= base_url() ?>">Home</a></li>
                        <li class="breadcrumb-item text-secondary active" aria-current="page">Testimonial</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Testimonial Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-5">What People <span class="text-uppercase text-primary bg-light px-2">Say</span></h1>
        <div class="row g-4">
            <?php foreach($testimonials as $testimonial): ?>
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                <div class="testimonial-item bg-light p-4 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 me-3" src="<?= base_url('uploads/testimonials/' . $testimonial['photo']) ?>" alt="<?= esc($testimonial['name']) ?>" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                        <div>
                            <h5><?= esc($testimonial['name']) ?></h5>
                            <small><?= esc($testimonial['position']) ?></small>
                        </div>
                    </div>
                    <p class="mb-3"><?= esc($testimonial['message']) ?></p>
                    <div>
                        <?php for($i = 0; $i < $testimonial['rating']; $i++): ?>
                            <i class="fa fa-star text-primary"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Testimonial End -->
