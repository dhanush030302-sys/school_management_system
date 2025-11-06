<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | SMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #121212;
            color: #eaeaea;
            scroll-behavior: smooth;
        }

        .navbar {
            background-color: #1e1e1e;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }

        .navbar-brand,
        .nav-link {
            color: #eaeaea !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #00b894 !important;
        }

        .hero {
            background: linear-gradient(135deg, #0d6efd, #00b894);
            color: #fff;
            text-align: center;
            padding: 130px 0;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        .section-title {
            color: #00b894;
            font-weight: 700;
            margin-bottom: 40px;
        }

        .feature-card {
            background: #1f1f1f;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            background: #272727;
        }

        .feature-card i {
            font-size: 40px;
            color: #00b894;
        }

        .gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            transition: 0.3s;
        }

        .gallery img:hover {
            transform: scale(1.05);
        }

        footer {
            background-color: #0d0d0d;
            color: #999;
            text-align: center;
            padding: 20px 0;
            margin-top: 60px;
            border-top: 1px solid #333;
        }

        .btn-primary {
            background-color: #00b894;
            border-color: #00b894;
        }

        .btn-primary:hover {
            background-color: #019f7a;
        }

        body.dark-mode {
            background-color: #121212;
            color: #eaeaea;
        }

        body.dark-mode .navbar {
            background-color: #1e1e1e;
        }

        body.dark-mode .feature-card {
            background-color: #1f1f1f;
        }

        body.light-mode {
            background-color: #f8f9fa;
            color: #212529;
        }

        body.light-mode .navbar {
            background-color: #ffffff;
        }

        body.light-mode .nav-link {
            color: #212529 !important;
        }

        body.light-mode .feature-card {
            background-color: #ffffff;
            color: #212529;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon text-white"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav me-3">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#academics">Academics</a></li>
                    <li class="nav-item"><a class="nav-link" href="#achievements">Achievements</a></li>
                    <li class="nav-item"><a class="nav-link" href="#facilities">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                </ul>
                <a href="{{ url('/login') }}" class="btn btn-success px-3">Login</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>Welcome to SMS</h1>
            <p class="lead mt-3">Learning Today, Leading Tomorrow.</p>
            <a href="{{ url('/register') }}" class="btn btn-light px-4 mt-3">Register Now</a>
        </div>
    </section>

    <section id="about" class="py-5 text-center">
        <div class="container">
            <h2 class="section-title">About Our School</h2>
            <p class="mx-auto" style="max-width:700px;">
                SMS nurtures excellence through innovation and compassion. Our dedicated faculty, modern infrastructure,
                and vibrant environment ensure every child discovers their true potential.
            </p>
        </div>
    </section>

    <section id="academics" class="py-5 text-center bg-dark">
        <div class="container">
            <h2 class="section-title">Academics</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-pencil"></i>
                        <h5 class="mt-3">Primary Education</h5>
                        <p>Interactive, play-based learning for young learners.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-mortarboard"></i>
                        <h5 class="mt-3">Secondary Education</h5>
                        <p>Balanced focus on academics and personality growth.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-award"></i>
                        <h5 class="mt-3">Intermediate</h5>
                        <p>Focused preparation for higher studies and career goals.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-globe"></i>
                        <h5 class="mt-3">Global Exposure</h5>
                        <p>Exchange programs and cultural learning experiences.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="achievements" class="py-5 text-center">
        <div class="container">
            <h2 class="section-title">Our Achievements</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-trophy"></i>
                        <h5 class="mt-3">Top Board Results</h5>
                        <p>Consistent 100% pass rate in national examinations.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-star"></i>
                        <h5 class="mt-3">Award-Winning Teachers</h5>
                        <p>Our educators are honored for innovation and dedication.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-people"></i>
                        <h5 class="mt-3">Successful Alumni</h5>
                        <p>Our students excel in top universities worldwide.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="facilities" class="py-5 text-center bg-dark">
        <div class="container">
            <h2 class="section-title">Our Facilities</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-laptop"></i>
                        <h5 class="mt-3">Smart Classrooms</h5>
                        <p>Technology-enabled interactive learning spaces.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-flask"></i>
                        <h5 class="mt-3">Science Labs</h5>
                        <p>Hands-on experiments to foster scientific thinking.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-book"></i>
                        <h5 class="mt-3">Library</h5>
                        <p>Vast collection of books and digital resources.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-dribbble"></i>
                        <h5 class="mt-3">Sports & Fitness</h5>
                        <p>Facilities for physical education and sports excellence.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="py-5 text-center">
        <div class="container">
            <h2 class="section-title">Campus Gallery</h2>
            <div class="row g-3 gallery">
                <div class="col-md-3"><img src="https://images.pexels.com/photos/4145196/pexels-photo-4145196.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/256401/pexels-photo-256401.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/374074/pexels-photo-374074.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/4145197/pexels-photo-4145197.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/4145198/pexels-photo-4145198.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/4145199/pexels-photo-4145199.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/4145200/pexels-photo-4145200.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
                <div class="col-md-3"><img src="https://images.pexels.com/photos/4145201/pexels-photo-4145201.jpeg"
                        class="img-fluid rounded gallery-img" data-bs-toggle="modal" data-bs-target="#imageModal"></div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark">
                <div class="modal-body p-0">
                    <img src="" class="img-fluid w-100" id="modalImage">
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const galleryImages = document.querySelectorAll('.gallery-img');
        const modalImage = document.getElementById('modalImage');
        galleryImages.forEach(img => {
            img.addEventListener('click', () => {
                modalImage.src = img.src;
            });
        });
    </script>

    <footer>
        <p>© {{ date('Y') }} SMS | Designed by our team</p>
    </footer>

    <button class="theme-toggle" id="themeToggle" title="Toggle Day/Night"
        style="position: fixed; bottom: 30px; right: 30px; background-color: #00b894; border: none; color: #fff; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; z-index: 999; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
        <i class="bi bi-sun-fill" id="themeIcon"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        toggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            document.body.classList.toggle('light-mode');
            if (document.body.classList.contains('dark-mode')) {
                themeIcon.className = 'bi bi-sun-fill';
            } else {
                themeIcon.className = 'bi bi-moon-fill';
            }
        });
    </script>

</body>

</html>