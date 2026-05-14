<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff - My Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .slider-section {
            position: relative;
            height: 60vh;
            min-height: 400px;
            max-height: 700px;
            overflow: hidden;
            margin-bottom: 0;
        }
        .slider-container {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height: 100%;
        }
        .slide {
            min-width: 100%;
            height: 100%;
            position: relative;
        }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
        }
        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,61,130,0.7) 0%, rgba(0,86,179,0.7) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .slide-content h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .slider-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: background 0.3s;
        }
        .indicator.active {
            background: white;
        }
        .main-content {
            padding: 40px 0;
            min-height: 400px;
        }
        .content-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: 100%;
        }
        .content-card h2 {
            color: #003d82;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        .footer-section {
            background: #003d82;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
        .list-group-item.active {
            background: #003d82;
            border-color: #003d82;
        }
        
        /* Profile Card Styles */
        .profile-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            color: #6c757d;
            border: 2px solid #dee2e6;
        }
        .profile-info {
            margin-bottom: 15px;
        }
        .profile-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #003d82;
            margin-bottom: 5px;
        }
        .profile-gender {
            font-size: 1.2rem;
            color: #6c757d;
            margin-bottom: 15px;
        }
        .btn-detail {
            background: #003d82;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            color: white;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        .btn-detail:hover {
            background: #0056b3;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .slider-section {
                height: 50vh;
                min-height: 300px;
            }
            .slide-content h1 {
                font-size: 2rem;
            }
            .slide-content .lead {
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 576px) {
            .slider-section {
                height: 40vh;
                min-height: 250px;
            }
            .slide-content h1 {
                font-size: 1.5rem;
            }
            .slide-content .lead {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Image Slider Section -->
    <section class="slider-section">
        <div class="slider-container" id="sliderContainer">
            <div class="slide">
                <img src="/resources/images/a.jpg" alt="Slide 1">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Staff</h1>
                        <p class="lead">Meet our talented team members</p>
                    </div>
                </div>
            </div>
            <div class="slide">
                <img src="/resources/images/b.jpg" alt="Slide 2">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Our Team</h1>
                        <p class="lead">Dedicated professionals working together</p>
                    </div>
                </div>
            </div>
            <div class="slide">
                <img src="/resources/images/c.jpg" alt="Slide 3">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>People</h1>
                        <p class="lead">The heart of our organization</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-indicators">
            <div class="indicator active" onclick="goToSlide(0)"></div>
            <div class="indicator" onclick="goToSlide(1)"></div>
            <div class="indicator" onclick="goToSlide(2)"></div>
        </div>
    </section>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">My Web</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Hello
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Kelola User</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">Logout</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="text" name="keyword" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="row">
                <!-- Left Column - Staff Profile Cards -->
                <div class="col-md-8">
                    <div class="content-card">
                        <h2>Staff</h2>
                        <div class="row">
                            <?php if (!empty($ar_staff) && count($ar_staff) > 0): ?>
                                <?php foreach ($ar_staff as $staff): ?>
                                    <div class="col-md-4 col-sm-6 mb-4">
                                        <div class="profile-card">
                                            <div class="profile-avatar">
                                                <?php if (!empty($staff->foto)): ?>
                                                    <img src="<?php echo 'storage/'.$staff->foto; ?>" width="80" height="80" alt="Profile Picture">
                                                <?php else: ?>
                                                    <i class="fas fa-user"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="profile-info">
                                                <div class="profile-number"><?php echo htmlspecialchars($staff->nip); ?></div>
                                                <div class="profile-gender"><?php echo htmlspecialchars($staff->gender); ?></div>
                                                <div class="profile-name"><?php echo htmlspecialchars($staff->name); ?></div>
                                            </div>
                                            <button class="btn btn-detail">DETAIL</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                        Tidak ada data staff tersedia
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Links -->
                <div class="col-md-4">
                    <div class="content-card">
                        <h2>Links</h2>
                        <ul class="list-group">
                            <li class="list-group-item active" aria-current="true">Links</li>
                            <li class="list-group-item">A second item</li>
                            <li class="list-group-item">A third item</li>
                            <li class="list-group-item">A fourth item</li>
                            <li class="list-group-item">And a fifth one</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <p class="mb-0">Matakuliah : Pemrograman Web 2</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
let currentSlide = 0;
const slides = 3;
const sliderContainer = document.getElementById('sliderContainer');
const indicators = document.querySelectorAll('.indicator');

function goToSlide(slideIndex) {
    currentSlide = slideIndex;
    updateSlider();
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides;
    updateSlider();
}

function updateSlider() {
    const offset = -currentSlide * 100;
    sliderContainer.style.transform = `translateX(${offset}%)`;
    
    // Update indicators
    indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === currentSlide);
    });
}

// Auto-slide every 3 seconds
setInterval(nextSlide, 3000);

// Pause auto-slide on hover
const sliderSection = document.querySelector('.slider-section');
sliderSection.addEventListener('mouseenter', () => {
    clearInterval(window.autoSlideInterval);
});

sliderSection.addEventListener('mouseleave', () => {
    window.autoSlideInterval = setInterval(nextSlide, 3000);
});

// Initialize auto-slide interval
window.autoSlideInterval = setInterval(nextSlide, 3000);
</script>
</body>
</html>
