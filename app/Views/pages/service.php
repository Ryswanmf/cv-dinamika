<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">Services</h1>
            </div>
            <div class="col-lg-6 animated slideInRight">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                        <li class="breadcrumb-item"><a class="text-primary" href="<?= base_url() ?>">Home</a></li>
                        <li class="breadcrumb-item text-secondary active" aria-current="page">Services</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Service Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-5">Our <span class="text-uppercase text-primary bg-light px-2">Services</span></h1>
        <div class="row g-5">
            <?php foreach($services as $service): ?>
            <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                <div class="service-item position-relative h-100">
                    <div class="service-text overflow-hidden">
                        <?php if($service['icon']): ?>
                        <i class="<?= esc($service['icon']) ?> fa-3x text-primary mb-3"></i>
                        <?php endif; ?>
                        <h4 class="mb-3"><?= esc($service['name']) ?></h4>
                        <p class="mb-0"><?= esc($service['description']) ?></p>
                    </div>
                    <?php if($service['image']): ?>
                    <div class="service-img">
                        <img class="img-fluid w-100" src="<?= base_url('uploads/services/' . $service['image']) ?>" alt="<?= esc($service['name']) ?>">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Service End -->

<!-- Testimonial Start -->
<div class="container-fluid bg-light py-5">
    <div class="container py-5">
        <h1 class="mb-5">What People <span class="text-uppercase text-primary bg-light px-2">Say</span></h1>
        <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay="0.1s">
            <?php foreach($testimonials as $testimonial): ?>
            <div class="testimonial-item">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 me-3" src="<?= base_url('uploads/testimonials/' . $testimonial['photo']) ?>" alt="<?= esc($testimonial['name']) ?>" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    <div>
                        <h5><?= esc($testimonial['name']) ?></h5>
                        <small><?= esc($testimonial['position']) ?></small>
                    </div>
                </div>
                <p class="mb-0"><?= esc($testimonial['message']) ?></p>
                <div class="mt-3">
                    <?php for($i = 0; $i < $testimonial['rating']; $i++): ?>
                        <i class="fa fa-star text-primary"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Testimonial End -->
