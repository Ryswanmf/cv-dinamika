<!-- Hero Start -->
<div class="container-fluid pb-5 bg-primary hero-header">
    <div class="container py-5">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-1 mb-0 animated slideInLeft">Projects</h1>
            </div>
            <div class="col-lg-6 animated slideInRight">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center justify-content-lg-end mb-0">
                        <li class="breadcrumb-item"><a class="text-primary" href="<?= base_url() ?>">Home</a></li>
                        <li class="breadcrumb-item text-secondary active" aria-current="page">Projects</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Projects Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-5">Our <span class="text-uppercase text-primary bg-light px-2">Projects</span></h1>
        <div class="row g-4 portfolio-container">
            <?php foreach($projects as $project): ?>
            <div class="col-md-6 col-lg-4 portfolio-item wow fadeIn" data-wow-delay="0.1s">
                <div class="portfolio-img position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="<?= base_url('uploads/projects/' . $project['image']) ?>" alt="<?= esc($project['title']) ?>">
                    <div class="portfolio-overlay">
                        <h4 class="text-white mb-2"><?= esc($project['title']) ?></h4>
                        <p class="text-white mb-3"><?= esc($project['category']) ?></p>
                        <p class="text-white-50"><?= esc($project['description']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Projects End -->
