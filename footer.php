<footer class="bg-dark text-white pt-5 mt-auto position-relative" style="background-color: #0f172a !important;">
        <div class="container py-4">
            <div class="row g-5 justify-content-between">
                <div class="col-lg-4 mb-4" data-aos="fade-right">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-white mb-4">
                        <img src="asset/logo_yugen.JPEG" alt="YugenArs" style="height: 36px; width: 36px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.2);">
                        <span class="fw-bold h5 mb-0" style="letter-spacing: -0.02em;">YugenArs.</span>
                    </a>
                    <p class="text-secondary mb-4 small" style="line-height: 1.8;">
                        Crafting refined digital interfaces that balance aesthetics and usability. Let's discuss your next project.
                    </p>
                    
                        <a href="https://t.me/satorukotak" target="_blank"
                        class="btn btn-primary rounded-pill fw-bold px-4 btn-sm">
                            <i class="fab fa-telegram-plane me-2"></i> Chat on Telegram
                        </a>
                </div>

                <div class="col-6 col-lg-2" data-aos="fade-up">
                    <h6 class="fw-bold text-white mb-3 small text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Studio</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-secondary small">
                        <li><a href="index.php" class="text-decoration-none text-secondary hover-white transition-all">Home</a></li>
                        <li><a href="service.php" class="text-decoration-none text-secondary hover-white transition-all">Services</a></li>
                        <li><a href="work.php" class="text-decoration-none text-secondary hover-white transition-all">Work</a></li>
                        <li><a href="our-team.php" class="text-decoration-none text-secondary hover-white transition-all">Team</a></li>
                    </ul>
                </div>

                <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <h6 class="fw-bold text-white mb-3 small text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Contact</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 text-secondary small">
                        <li class="d-flex align-items-center gap-2">
                            <i class="fas fa-envelope text-primary"></i> 
                            <a href="mailto:graphitera837@gmail.com" class="text-decoration-none text-secondary hover-white">graphitera837@gmail.com</a>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fas fa-map-marker-alt text-primary mt-1"></i>
                            <span>Semarang, Central Java, ID</span>
                        </li>
                    </ul>
                    
                    <div class="d-flex gap-3 mt-4">
                        <a href="https://www.instagram.com/yugenars" target="_blank" class="text-secondary hover-white transition-all"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="https://www.linkedin.com/in/yugen-ars" target="_blank" class="text-secondary hover-white transition-all"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="https://dribbble.com/yugenars" target="_blank" class="text-secondary hover-white transition-all"><i class="fab fa-dribbble fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <hr class="border-secondary opacity-10 my-4">

            <div class="row align-items-center text-secondary" style="font-size: 0.75rem;">
                <div class="col-md-6 text-center text-md-start">
                    &copy; <?php echo date("Y"); ?> YugenArs Studio. All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>

    <style>
        .hover-white:hover { color: white !important; transition: 0.3s; }
        .transition-all { transition: all 0.3s ease; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 60,
            easing: 'ease-out-cubic'
        });
    </script>
</body>
</html>