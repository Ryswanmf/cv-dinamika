<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= $title ?? get_setting('site_name', 'iStudio') ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="<?= esc(get_setting('site_description')) ?>" name="description">

    <!-- Favicon -->
    <link href="<?= base_url('favicon.ico') ?>" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Space+Grotesk&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('lib/animate/animate.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('lib/owlcarousel/assets/owl.carousel.min.css') ?>" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <div class="container-fluid sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light border-bottom border-2 border-white">
                <a href="<?= base_url() ?>" class="navbar-brand">
                    <?php if(get_setting('site_logo')): ?>
                        <img src="<?= base_url('uploads/settings/' . get_setting('site_logo')) ?>" alt="<?= esc(get_setting('site_name')) ?>" style="height: 50px;">
                    <?php else: ?>
                        <h1><?= esc(get_setting('site_name', 'iStudio')) ?>.</h1>
                    <?php endif; ?>
                </a>
                <button type="button" class="navbar-toggler ms-auto me-0" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="<?= base_url() ?>" class="nav-item nav-link <?= ($activeMenu ?? '') == 'home' ? 'active' : '' ?>">Beranda</a>
                        <a href="<?= base_url('service') ?>" class="nav-item nav-link <?= ($activeMenu ?? '') == 'service' ? 'active' : '' ?>">Produk</a>
                        <a href="<?= base_url('project') ?>" class="nav-item nav-link <?= ($activeMenu ?? '') == 'project' ? 'active' : '' ?>">Portofolio</a>
                        <a href="<?= base_url('contact') ?>" class="nav-item nav-link <?= ($activeMenu ?? '') == 'contact' ? 'active' : '' ?>">Kontak</a>
                        <a href="<?= base_url('about') ?>" class="nav-item nav-link <?= ($activeMenu ?? '') == 'about' ? 'active' : '' ?>">Tentang Kami</a>
                        <div class="nav-item dropdown">
                            <a href="#!" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu bg-light mt-2">
                                <a href="<?= base_url('feature') ?>" class="dropdown-item">Features</a>
                                <a href="<?= base_url('team') ?>" class="dropdown-item">Our Team</a>
                                <a href="<?= base_url('testimonial') ?>" class="dropdown-item">Testimonial</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->
