    <!-- Footer Start -->
    <div class="container-fluid bg-primary text-white-50 footer pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url() ?>" class="d-inline-block mb-3">
                        <?php if(get_setting('site_logo')): ?>
                            <img src="<?= base_url('uploads/settings/' . get_setting('site_logo')) ?>" alt="<?= esc(get_setting('site_name')) ?>" style="height: 50px;">
                        <?php else: ?>
                            <h1 class="text-white"><?= esc(get_setting('site_name', 'iStudio')) ?>.</h1>
                        <?php endif; ?>
                    </a>
                    <p class="mb-0"><?= esc(get_setting('site_tagline', 'Creative & Innovative Digital Solutions')) ?></p>
                </div>
                <div class="col-md-6 col-lg-3">
                    <h5 class="text-white mb-4">Get In Touch</h5>
                    <p><i class="fa fa-map-marker-alt me-3"></i><?= esc(get_setting('contact_address', '123 Street, New York, USA')) ?></p>
                    <p><i class="fa fa-phone-alt me-3"></i><?= esc(get_setting('contact_phone', '+1 234 567 8900')) ?></p>
                    <p><i class="fa fa-envelope me-3"></i><?= esc(get_setting('contact_email', 'info@istudio.com')) ?></p>
                    <div class="d-flex pt-2">
                        <?php if(get_setting('facebook_url')): ?>
                        <a class="btn btn-outline-light btn-square border-2 me-2" href="<?= esc(get_setting('facebook_url')) ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if(get_setting('twitter_url')): ?>
                        <a class="btn btn-outline-light btn-square border-2 me-2" href="<?= esc(get_setting('twitter_url')) ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if(get_setting('instagram_url')): ?>
                        <a class="btn btn-outline-light btn-square border-2 me-2" href="<?= esc(get_setting('instagram_url')) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if(get_setting('linkedin_url')): ?>
                        <a class="btn btn-outline-light btn-square border-2 me-2" href="<?= esc(get_setting('linkedin_url')) ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if(get_setting('youtube_url')): ?>
                        <a class="btn btn-outline-light btn-square border-2 me-2" href="<?= esc(get_setting('youtube_url')) ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                    <h5 class="text-white mb-4">Popular Link</h5>
                    <a class="btn btn-link" href="<?= base_url('about') ?>">About Us</a>
                    <a class="btn btn-link" href="<?= base_url('contact') ?>">Contact Us</a>
                    <a class="btn btn-link" href="#!">Privacy Policy</a>
                    <a class="btn btn-link" href="#!">Terms & Condition</a>
                    <a class="btn btn-link" href="#!">Career</a>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.7s">
                    <h5 class="text-white mb-4">Our Services</h5>
                    <a class="btn btn-link" href="<?= base_url('service') ?>">Interior Design</a>
                    <a class="btn btn-link" href="#!">Project Planning</a>
                    <a class="btn btn-link" href="#!">Renovation</a>
                    <a class="btn btn-link" href="#!">Implement</a>
                    <a class="btn btn-link" href="#!">Landscape Design</a>
                </div>
            </div>
        </div>
        <div class="container wow fadeIn" data-wow-delay="0.1s">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <?= get_setting('footer_text', '&copy; iStudio. All Rights Reserved.') ?>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="<?= base_url() ?>">Home</a>
                            <a href="#!">Cookies</a>
                            <a href="#!">Help</a>
                            <a href="#!">FAQs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#!" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('lib/wow/wow.min.js') ?>"></script>
    <script src="<?= base_url('lib/easing/easing.min.js') ?>"></script>
    <script src="<?= base_url('lib/waypoints/waypoints.min.js') ?>"></script>
    <script src="<?= base_url('lib/owlcarousel/owl.carousel.min.js') ?>"></script>

    <!-- Template Javascript -->
    <script src="<?= base_url('js/main.js') ?>"></script>
</body>

</html>
