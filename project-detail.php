<?php include 'header.php'; ?>

<?php 
$project_id = isset($_GET['id']) ? $_GET['id'] : 'pawmatch';

// ==========================================
// 1. DATA DEFAULT (PAW MATCH)
// ==========================================
$layout_type = "mockup"; 
$title = "Paw Match App";
$category = "Mobile Application";
$img = "assets/pawmatch.png";
$client = "Pet Community";
$role = "UI/UX Design";
$year = "2024";
$desc = "A seamless platform bridging local shelters with potential adopters.";
$challenge = "Animal shelters are often scattered, making it hard for adopters to find pets. Shelters house various animals (dogs, cats, rabbits), but there was no centralized platform.";
$solution = "We designed a unified ecosystem connecting multiple shelters. The app features advanced filtering by breed, age, and shelter location, wrapped in a warm, emotional visual language.";

// ==========================================
// 2. DATA OVERRIDE (PROYEK LAIN)
// ==========================================

// --- SMARTHR (App - Absen Selfie) ---
if($project_id == 'smarthr') {
    $layout_type = "mockup";
    $title = "SmartHR App"; $category = "HR SaaS Mobile"; $img = "assets/smarthr.png"; $client = "Corporate Tech"; $year = "2024";
    $desc = "Attendance system with **Selfie Validation** & **Geofencing Radius**.";
    $challenge = "Companies struggled with attendance fraud (fake GPS, buddy punching). HR could not verify if employees were physically present at the office.";
    $solution = "We implemented a strict **Geofencing System**, allowing clock-ins only within a specific radius. To prevent buddy punching, we added **Selfie Validation** ensuring the right person is at the right place.";

// --- TRAVELAA (Web - Booking) ---
} elseif($project_id == 'travelaa') {
    $layout_type = "mockup";
    $title = "Travelaa Booking"; $category = "Web Design"; $img = "assets/travelaa.png"; $client = "Travel Agency";
    $desc = "All-in-one platform for booking **Hotels & Tourist Attractions**.";
    $challenge = "Travelers often have to switch between multiple apps to book hotels and buy tickets for tourist attractions. This fragmented experience caused frustration.";
    $solution = "We created a comprehensive platform where users can book **Accommodations** and **Tourist Spots** in a single transaction. The interface focuses on high-quality imagery.";

// --- PLANTING HOPE (Web - Edukasi) ---
} elseif($project_id == 'plantinghope') {
    $layout_type = "mockup";
    $title = "Planting Hope"; $category = "Educational Blog"; $img = "assets/plantinghope.png"; $client = "Green NGO";
    $desc = "Digital campaign raising awareness about **Environmental Sustainability**.";
    $challenge = "Urban society is becoming disconnected from nature. Many people want to contribute to a greener earth but lack knowledge on how to start planting.";
    $solution = "We designed an **Educational Hub** filled with engaging articles, guides, and infographics about the importance of reforestation. The layout emphasizes readability.";

// --- GRAPHIC (Poster - Gallery) ---
} elseif($project_id == 'graphic') {
    $layout_type = "gallery"; 
    $title = "Neon Fest Poster"; $category = "Visual Identity"; $img = "assets/poster.jpg"; $client = "Music Promoter";
    $desc = "High-energy visual identity for a modern music festival.";
    $challenge = "The festival needed to stand out in a crowded summer lineup. The client wanted a visual style that screamed energy, youth, and electronic vibes.";
    $solution = "We utilized bold, distorted typography combined with vibrant neon gradients. The poster layout is designed to be eye-catching from a distance.";

// --- BROCHURE (Print - Gallery) ---
} elseif($project_id == 'brochure') {
    $layout_type = "gallery"; 
    $title = "Luxury Living Brochure"; $category = "Print Design"; $img = "assets/brochure.jpg"; $client = "Skyline Property";
    $desc = "Elegant trifold brochure series for high-end apartment sales.";
    $challenge = "Communicating premium amenities and floor plans in a limited paper space without making it look cluttered or cheap.";
    $solution = "We used a minimalist layout with ample white space and high-resolution photography. The grid system guides the reader naturally through the key selling points.";

// --- ENVELOPE (Stationery - Gallery) ---
} elseif($project_id == 'envelope') {
    $layout_type = "gallery"; 
    $title = "Corporate Envelope Kit"; $category = "Stationery Design"; $img = "assets/envelope.jpg"; $client = "Law Firm"; $year = "2023";
    $desc = "Professional stationery set representing trust and authority.";
    $challenge = "The client needed an envelope design that stands out in a pile of mail but maintains a strict professional code suitable for legal documents.";
    $solution = "We used high-GSM textured paper with a subtle embossed logo. The interior features a security pattern using the brand's monogram for added privacy and elegance.";

// --- GREETING CARD (Illustration - Gallery) ---
} elseif($project_id == 'card') {
    $layout_type = "gallery"; 
    $title = "Holiday Greeting Card"; $category = "Illustration & Print"; $img = "assets/card.jpg"; $client = "Retail Brand"; $year = "2023";
    $desc = "Warm, illustrated greeting cards for loyal customer appreciation.";
    $challenge = "Creating a seasonal card that feels personal and 'collectible', rather than just another piece of corporate marketing junk mail.";
    $solution = "We commissioned custom hand-drawn illustrations and used gold-foil stamping on the text. The card includes a handwritten font style to create a personal touch.";
}
?>

<section class="d-flex align-items-center" style="padding-top: 140px; padding-bottom: 60px; background-color: var(--bg-body);">
    <div class="container">
        <div class="card border-0 shadow-lg rounded-5 overflow-hidden" data-aos="fade-up">
            <div class="row g-0">
                <div class="col-lg-6 position-relative" style="min-height: 400px;">
                    <img src="<?php echo $img; ?>" alt="Project Cover" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-10"></div>
                </div>
                <div class="col-lg-6 p-5 d-flex flex-column justify-content-center bg-white">
                    <div class="mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-3 py-2 rounded-pill small fw-bold text-uppercase ls-1">
                            <?php echo $category; ?>
                        </span>
                    </div>
                    <h1 class="display-4 fw-bold mb-3"><?php echo $title; ?></h1>
                    <p class="lead text-secondary mb-5" style="font-size: 1.1rem;"><?php echo $desc; ?></p>
                    <div class="row g-4 border-top pt-4">
                        <div class="col-sm-4"><small class="text-uppercase text-secondary fw-bold ls-1 d-block" style="font-size: 0.7rem;">Client</small><span class="fw-bold text-dark"><?php echo $client; ?></span></div>
                        <div class="col-sm-4"><small class="text-uppercase text-secondary fw-bold ls-1 d-block" style="font-size: 0.7rem;">Role</small><span class="fw-bold text-dark"><?php echo $role; ?></span></div>
                        <div class="col-sm-4"><small class="text-uppercase text-secondary fw-bold ls-1 d-block" style="font-size: 0.7rem;">Year</small><span class="fw-bold text-dark"><?php echo $year; ?></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--bg-alt);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row gx-lg-5 gy-5">
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white p-2 rounded-circle shadow-sm me-3 text-danger"><i class="fas fa-exclamation-triangle"></i></div>
                            <h3 class="fw-bold m-0 h4">The Challenge</h3>
                        </div>
                        <p class="text-secondary lead fs-6" style="line-height: 1.8;"><?php echo $challenge; ?></p>
                    </div>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white p-2 rounded-circle shadow-sm me-3 text-success"><i class="fas fa-check-circle"></i></div>
                            <h3 class="fw-bold m-0 h4">The Solution</h3>
                        </div>
                        <p class="text-secondary lead fs-6" style="line-height: 1.8;"><?php echo $solution; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($layout_type == 'mockup') : ?>
    
    <section class="py-5 bg-white">
        <div class="container py-2">
            <div class="text-center mb-5">
                <h6 class="text-secondary text-uppercase ls-1 small fw-bold">Interface Design</h6>
                <h2 class="fw-bold">Visual Exploration</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-up">
                    <div class="bg-light p-5 rounded-5 mb-4 d-flex align-items-center justify-content-center" style="min-height: 400px;">
                        <img src="<?php echo $img; ?>" class="shadow-lg rounded-4 w-75" alt="Mockup 1" style="transform: rotate(-3deg);">
                    </div>
                    <div class="bg-light p-4 rounded-5" style="min-height: 300px;">
                        <img src="<?php echo $img; ?>" class="w-100 h-100 object-fit-cover rounded-4 shadow-sm" alt="Detail 1" style="object-position: center;">
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-light p-4 rounded-5 mb-4" style="min-height: 300px;">
                        <img src="<?php echo $img; ?>" class="w-100 h-100 object-fit-cover rounded-4 shadow-sm" alt="Detail 2" style="object-position: bottom;">
                    </div>
                    <div class="bg-light p-5 rounded-5 d-flex align-items-center justify-content-center" style="min-height: 400px;">
                        <img src="<?php echo $img; ?>" class="shadow-lg rounded-3 w-100" alt="Mockup 2" style="transform: scale(0.9);">
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php else : ?>

    <section class="py-5 bg-white">
        <div class="container py-2">
            <div class="text-center mb-5">
                <h6 class="text-secondary text-uppercase ls-1 small fw-bold">Gallery</h6>
                <h2 class="fw-bold">
                    <?php 
                        if($project_id == 'envelope') echo "Stationery Details";
                        elseif($project_id == 'card') echo "Card Illustrations";
                        else echo "All Pages & Assets";
                    ?>
                </h2>
                <p class="text-secondary small">Viewing material details and layout variations</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="rounded-4 overflow-hidden shadow-sm h-100 card-hover">
                        <img src="<?php echo $img; ?>" class="w-100 object-fit-cover" style="height: 300px;" alt="View 1">
                        <div class="p-3 border-top"><small class="fw-bold text-secondary">Front View</small></div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="rounded-4 overflow-hidden shadow-sm h-100 card-hover">
                        <img src="<?php echo $img; ?>" class="w-100 object-fit-cover" style="height: 300px; object-position: bottom;" alt="View 2">
                        <div class="p-3 border-top"><small class="fw-bold text-secondary">Back / Inside</small></div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="rounded-4 overflow-hidden shadow-sm h-100 card-hover">
                        <img src="<?php echo $img; ?>" class="w-100 object-fit-cover" style="height: 300px; object-position: center;" alt="View 3">
                        <div class="p-3 border-top"><small class="fw-bold text-secondary">Material Detail</small></div>
                    </div>
                </div>
                
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="rounded-4 overflow-hidden shadow-sm h-100 card-hover">
                        <img src="<?php echo $img; ?>" class="w-100 object-fit-cover" style="height: 300px; filter: grayscale(100%);" alt="View 4">
                        <div class="p-3 border-top"><small class="fw-bold text-secondary">Monochrome / Draft</small></div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="rounded-4 overflow-hidden shadow-sm h-100 card-hover">
                        <img src="<?php echo $img; ?>" class="w-100 object-fit-cover" style="height: 300px; transform: scale(1.2);" alt="View 5">
                        <div class="p-3 border-top"><small class="fw-bold text-secondary">Typography Zoom</small></div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="rounded-4 overflow-hidden shadow-sm h-100 card-hover">
                        <img src="<?php echo $img; ?>" class="w-100 object-fit-cover" style="height: 300px; filter: brightness(0.9);" alt="View 6">
                        <div class="p-3 border-top"><small class="fw-bold text-secondary">Full Set</small></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php endif; ?>

<section class="py-5 border-top bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-6 text-start">
                <a href="work.php" class="text-decoration-none group-link">
                    <small class="text-uppercase text-secondary fw-bold ls-1 d-block mb-1">Back to</small>
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-arrow-left me-2 small"></i> Portfolio</h5>
                </a>
            </div>
            <div class="col-6 text-end">
                <a href="work.php" class="text-decoration-none group-link">
                    <small class="text-uppercase text-secondary fw-bold ls-1 d-block mb-1">Next Project</small>
                    <h5 class="fw-bold text-dark mb-0">View Work <i class="fas fa-arrow-right ms-2 small"></i></h5>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    .group-link { transition: opacity 0.3s; }
    .group-link:hover { opacity: 0.7; }
    
    /*nonaktif footer*/
    footer { display: none !important; }
</style>

<?php include 'footer.php'; ?>