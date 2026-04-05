<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YugenArs | Design Studio</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e3a8a;
            --secondary: #64748b;
            --dark: #0f172a;
            --light: #ffffff;
            --bg-body: #ffffff;
            --bg-alt: #f1f5f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            background-color: var(--bg-body);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Navbar Clean & Sticky */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            padding: 15px 0;
            border-bottom: 1px solid rgba(0,0,0,0.03);
        }
        
        .nav-link {
            font-weight: 600; color: var(--secondary) !important; font-size: 0.9rem; transition: 0.3s;
        }
        .nav-link:hover, .nav-link.active { color: var(--primary) !important; }

        /* Tombol & Card Styles */
        .btn-primary {
            background-color: var(--primary); border: none; padding: 10px 24px; font-weight: 600; border-radius: 50px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); transition: all 0.3s ease;
        }
        .btn-primary:hover { background-color: var(--primary-dark); transform: translateY(-2px); }

        .btn-outline {
            border: 1px solid #cbd5e1; color: var(--dark); padding: 10px 24px; font-weight: 600; border-radius: 50px; background: transparent; transition: all 0.3s ease;
        }
        .btn-outline:hover { border-color: var(--dark); background: var(--dark); color: white; }

        .card-hover { transition: all 0.4s ease; border: 1px solid #f1f5f9; background: white; cursor: pointer; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px -5px rgba(0,0,0,0.08); border-color: #e2e8f0; }

        .team-card { cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .team-card:hover { transform: translateY(-6px); box-shadow: 0 14px 30px rgba(0,0,0,0.12); }

        .skill-pill {
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1.5px solid #cfd9ff;
    color: #1f3cff;
    background: #fff;
    cursor: default;
    transition: all 0.3s ease;
}

.skill-pill.active {
    background: linear-gradient(135deg, #2f6bff, #3b82f6);
    color: #fff;
    border: none;
    box-shadow: 0 6px 18px rgba(47,107,255,0.25);
}
        
        .text-gradient { background: linear-gradient(135deg, var(--primary) 0%, #4f46e5 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .badge-elegant { background: #eff6ff; color: var(--primary); font-weight: 700; padding: 6px 14px; border-radius: 6px; font-size: 0.75rem; letter-spacing: 0.5px; text-transform: uppercase; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <img src="asset/logo_yugen.JPEG" alt="YugenArs" style="height: 38px; width: 38px; border-radius: 50%; object-fit: cover;">
        <span class="fw-bold fs-5 text-dark">YugenArs.</span>
    </a>
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="service.php">Services</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="work.php">Work</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="our-team.php">Team</a></li>
      </ul>
        <a href="https://t.me/satorukotak" target="_blank" class="btn btn-primary rounded-pill fw-bold px-4 btn-sm">Contact Us</a>
    </div>
  </div>
</nav>