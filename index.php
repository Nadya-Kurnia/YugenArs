<?php include 'header.php'; ?>

<section id="home" class="position-relative d-flex align-items-center" style="padding-top: 140px; padding-bottom: 80px; min-height: 90vh; overflow: hidden;">
    
    <div class="position-absolute top-0 end-0 bg-primary opacity-05 rounded-circle blur-3xl" style="width: 600px; height: 600px; filter: blur(150px); opacity: 0.05; z-index: -1;"></div>
    <div class="position-absolute bottom-0 start-0 bg-info opacity-05 rounded-circle blur-3xl" style="width: 400px; height: 400px; filter: blur(120px); opacity: 0.05; z-index: -1;"></div>

    <div class="container">
        <div class="row align-items-center flex-column-reverse flex-lg-row">
            
            <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-right" data-aos-duration="1000">
                <div class="d-inline-flex align-items-center gap-2 px-1 ps-1 pe-3 py-1 rounded-pill bg-white border shadow-sm mb-4">
                    <span class="badge bg-primary rounded-pill px-3 py-2">Studio</span>
                    <span class="small fw-semibold text-secondary">UI/UX & Visual Design</span>
                </div>
                
                <h1 class="display-5 fw-extra-bold mb-4 lh-sm">
                    Crafting Minimalist <br>
                    <span class="text-gradient">Digital Experiences.</span>
                </h1>
                
                <p class="lead text-secondary mb-5 pe-lg-5" style="font-size: 1.1rem;">
                    YugenArs specializes in designing clean, intuitive User Interfaces (UI) for mobile and web. We focus on clarity, aesthetics, and user experience.
                </p>
                
                <div class="d-flex gap-3 align-items-center" data-aos="fade-up" data-aos-delay="200">
                    <a href="#portfolio" class="btn btn-primary btn-lg fs-6 rounded-pill px-4">View Work</a>
                    <a href="service.php" class="btn btn-outline btn-lg fs-6 rounded-pill px-4">Services</a>
                </div>

                <div class="row mt-5 pt-4 border-top border-light g-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-auto">
                        <h3 class="fw-bold mb-0">3+</h3>
                        <span class="text-secondary small">Years Exp.</span>
                    </div>
                    <div class="col-auto border-start ps-4">
                        <h3 class="fw-bold mb-0">50+</h3>
                        <span class="text-secondary small">Projects</span>
                    </div>
                    <div class="col-auto border-start ps-4">
                        <h3 class="fw-bold mb-0">4.9</h3>
                        <span class="text-secondary small">Avg Rating</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-duration="1200">
                <div class="position-relative animate-float">
                    <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1000&auto=format&fit=crop" 
                         alt="Abstract Design 3D" 
                         class="img-fluid rounded-5 shadow-lg" 
                         style="max-height: 500px; width: auto; object-fit: cover; border-radius: 40px; transform: rotate(-2deg);">
                         
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded-4 shadow-lg mb-4 ms-lg-4 text-start" 
                         data-aos="zoom-in" data-aos-delay="500"
                         style="transform: rotate(2deg);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 fs-4">
                                <i class="fas fa-gem"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Premium Quality</h6>
                                <small class="text-muted">Pixel Perfect UI</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-5" style="background-color: var(--bg-alt);">
    <div class="container py-5">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-6" data-aos="fade-up">
                <h6 class="text-primary fw-bold text-uppercase ls-1 mb-2" style="font-size: 0.8rem;">Expertise</h6>
                <h2 class="fw-bold h2 mb-3">Design Solutions</h2>
                <p class="text-secondary">We distill complex problems into simple visual solutions.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-4 card-hover">
                    <div class="mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-layer-group fa-lg"></i>
                        </span>
                    </div>
                    <h4 class="fw-bold h5 mb-3">UI/UX Design</h4>
                    <p class="text-secondary small mb-0">Creating user flows, wireframes, and high-fidelity mockups for apps and web platforms.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-4 card-hover">
                    <div class="mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-desktop fa-lg"></i>
                        </span>
                    </div>
                    <h4 class="fw-bold h5 mb-3">Web Interface</h4>
                    <p class="text-secondary small mb-0">Designing responsive landing pages and dashboards layouts.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-4 card-hover">
                    <div class="mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-paint-brush fa-lg"></i>
                        </span>
                    </div>
                    <h4 class="fw-bold h5 mb-3">Visual Identity</h4>
                    <p class="text-secondary small mb-0">Crafting logos, color palettes, and marketing assets for your brand.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="portfolio" class="py-5 bg-white">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div data-aos="fade-right">
                <h6 class="text-primary fw-bold text-uppercase ls-1 mb-2" style="font-size: 0.8rem;">Selected Work</h6>
                <h2 class="fw-bold h2">Featured Projects</h2>
            </div>
            <a href="work.php" class="btn btn-outline rounded-pill px-4 d-none d-md-block small">View All</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 300px;">
                        <img src="assets/pawmatch.png" class="w-100 h-100 object-fit-cover" alt="Paw Match" style="object-position: top;">
                        <div class="position-absolute top-0 start-0 m-4">
                            <span class="badge-elegant">Mobile App</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="fw-bold h5">Paw Match</h4>
                        <p class="text-secondary small">Pet Adoption App Interface Design. Focusing on emotional connection.</p>
                        <a href="project-detail.php?id=pawmatch" class="text-decoration-none fw-bold small text-primary stretched-link">
                            View Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 300px;">
                        <img src="assets/smarthr.png" class="w-100 h-100 object-fit-cover" alt="SmartHR" style="object-position: top;">
                        <div class="position-absolute top-0 start-0 m-4">
                            <span class="badge-elegant">SaaS Mobile</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="fw-bold h5">SmartHR App</h4>
                        <p class="text-secondary small">Employee Management System UI. Clean, professional, and efficient.</p>
                        <a href="project-detail.php?id=smarthr" class="text-decoration-none fw-bold small text-primary stretched-link">
                            View Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 220px;">
                        <img src="assets/travelaa.png" class="w-100 h-100 object-fit-cover" alt="Travelaa" style="object-position: top;">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold h6">Travelaa Website</h5>
                        <p class="text-secondary small mb-2">Booking Platform Landing Page.</p>
                        <a href="project-detail.php?id=travelaa" class="text-decoration-none fw-bold small text-primary stretched-link">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 220px;">
                        <img src="assets/plantinghope.png" class="w-100 h-100 object-fit-cover" alt="Planting Hope" style="object-position: top;">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold h6">Planting Hope</h5>
                        <p class="text-secondary small mb-2">Non-Profit Organization Web UI.</p>
                        <a href="project-detail.php?id=plantinghope" class="text-decoration-none fw-bold small text-primary stretched-link">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 220px;">
                        <img src="assets/poster.jpg" class="w-100 h-100 object-fit-cover" alt="Graphic Design">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold h6">Brand Assets</h5>
                        <p class="text-secondary small mb-2">Event Posters & Brochures.</p>
                        <a href="project-detail.php?id=graphic" class="text-decoration-none fw-bold small text-primary stretched-link">Detail</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 250px;">
                        <img src="assets/envelope.jpg" class="w-100 h-100 object-fit-cover" alt="Envelope Design">
                         <div class="position-absolute top-0 start-0 m-4">
                            <span class="badge-elegant">Stationery</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold h5">Corporate Envelope</h5>
                        <p class="text-secondary small mb-2">Professional Stationery Kit Design.</p>
                        <a href="project-detail.php?id=envelope" class="text-decoration-none fw-bold small text-primary stretched-link">
                             View Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card border-0 rounded-4 overflow-hidden h-100 card-hover shadow-sm">
                    <div class="bg-light position-relative" style="height: 250px;">
                        <img src="assets/card.jpg" class="w-100 h-100 object-fit-cover" alt="Greeting Card">
                        <div class="position-absolute top-0 start-0 m-4">
                            <span class="badge-elegant">Illustration</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold h5">Holiday Greeting Card</h5>
                        <p class="text-secondary small mb-2">Seasonal Illustration & Print Design.</p>
                        <a href="project-detail.php?id=card" class="text-decoration-none fw-bold small text-primary stretched-link">
                             View Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="testimonials" class="py-5" style="background-color: var(--bg-alt);">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase ls-1 mb-2" style="font-size: 0.8rem;">Feedback</h6>
            <h2 class="fw-bold h2">Happy Clients</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-4 card-hover">
                    <div class="text-warning small mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="fst-italic text-secondary small">"Desain UI-nya sangat bersih dan modern. Sangat mudah dipahami oleh tim developer kami."</p>
                    <div class="d-flex align-items-center mt-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 36px; height: 36px; font-size: 0.8rem;">A</div>
                        <div><h6 class="fw-bold mb-0 text-dark small">Andi P.</h6><small class="text-secondary" style="font-size:0.7rem;">Tech Lead</small></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-4 card-hover">
                    <div class="text-warning small mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="fst-italic text-secondary small">"Revisi sangat cepat. Hasil brosur untuk event kami terlihat sangat profesional dan elegan. Josjis"</p>
                    <div class="d-flex align-items-center mt-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 36px; height: 36px; font-size: 0.8rem;">S</div>
                        <div><h6 class="fw-bold mb-0 text-dark small">Sarah J.</h6><small class="text-secondary" style="font-size:0.7rem;">Marketing Mgr</small></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-4 card-hover">
                    <div class="text-warning small mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="fst-italic text-secondary small">"UX pada website Travelaa sangat diperhatikan. User flow-nya terasa sangat natural."</p>
                    <div class="d-flex align-items-center mt-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 36px; height: 36px; font-size: 0.8rem;">D</div>
                        <div><h6 class="fw-bold mb-0 text-dark small">Doni K.</h6><small class="text-secondary" style="font-size:0.7rem;">Business Owner</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>