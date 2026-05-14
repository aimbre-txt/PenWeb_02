<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - My Web</title>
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
                        <h1>About Us</h1>
                        <p class="lead">Learn more about our company and vision</p>
                    </div>
                </div>
            </div>
            <div class="slide">
                <img src="/resources/images/b.jpg" alt="Slide 2">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Our Story</h1>
                        <p class="lead">Building trust through excellence and innovation</p>
                    </div>
                </div>
            </div>
            <div class="slide">
                <img src="/resources/images/c.jpg" alt="Slide 3">
                <div class="slide-overlay">
                    <div class="slide-content">
                        <h1>Our Mission</h1>
                        <p class="lead">Committed to delivering quality solutions</p>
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
                        <a class="nav-link active" href="/about">About Us</a>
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
                <!-- Left Column - Company Profile with Accordion -->
                <div class="col-md-8">
                    <div class="content-card">
                        <h2>Company Profile</h2>
                        <div class="accordion" id="aboutAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Company Profile
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#aboutAccordion">
                                    <div class="accordion-body">
                                        <p>Kami adalah perusahaan yang berdedikasi untuk memberikan solusi teknologi terbaik bagi klien kami. Dengan pengalaman bertahun-tahun di industri ini, kami telah membangun reputasi yang kuat dalam memberikan layanan berkualitas tinggi.</p>
                                        <p>Tim kami terdiri dari para profesional yang berpengalaman dan berkomitmen untuk terus berinovasi dan memberikan hasil yang melampaui ekspektasi klien.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Visi & Misi
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                                    <div class="accordion-body">
                                        <strong>This is the second item's accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Struktur Organisasi
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                                    <div class="accordion-body">
                                        <p>Struktur organisasi kami dirancang untuk memastikan efisiensi operasional dan komunikasi yang efektif:</p>
                                        <ul>
                                            <li><strong>Direktur Utama:</strong> Memimpin visi perusahaan dan pengambilan keputusan strategis</li>
                                            <li><strong>Manajer Operasional:</strong> Mengawasi operasional harian dan implementasi proyek</li>
                                            <li><strong>Tim Pengembangan:</strong> Bertanggung jawab atas pengembangan dan implementasi teknologi</li>
                                            <li><strong>Tim Support:</strong> Memberikan dukungan teknis dan layanan pelanggan</li>
                                            <li><strong>Tim Administrasi:</strong> Mengelola administrasi dan keuangan perusahaan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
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