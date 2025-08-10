<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEscape - Discover Your Next Adventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'partials/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg" style="background-image:url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1650&q=60');"></div>
        <div class="container text-center hero-content pt-5">
            <h1 class="display-4 fw-bold mb-3">Discover Your Next <span class="accent">Adventure</span></h1>
            <p class="lead mb-4 text-muted">Explore amazing destinations, book unforgettable trips, and create memories that last a lifetime</p>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form class="row g-2 g-md-3">
                        <div class="col-12 col-md-5">
                            <input type="text" class="form-control" placeholder="Where to?">
                        </div>
                        <div class="col-6 col-md-3">
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-6 col-md-2">
                            <select class="form-select">
                                <option>Travelers</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3+</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <button type="submit" class="btn btn-brand w-100">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Destinations -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Popular Destinations</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card card-glass card-hover h-100 destination-card">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3" class="card-img-top" alt="Bali">
                        <div class="card-body">
                            <h5 class="card-title">Bali, Indonesia</h5>
                            <p class="card-text">Tropical paradise with beautiful beaches and rich culture.</p>
                            <p class="accent fw-bold">From $899</p>
                            <a href="destinations.php" class="btn btn-outline-brand">Explore</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card card-glass card-hover h-100 destination-card">
                        <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3" class="card-img-top" alt="Paris">
                        <div class="card-body">
                            <h5 class="card-title">Paris, France</h5>
                            <p class="card-text">The city of love with iconic landmarks and amazing cuisine.</p>
                            <p class="accent fw-bold">From $1,299</p>
                            <a href="destinations.php" class="btn btn-outline-brand">Explore</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card card-glass card-hover h-100 destination-card">
                        <img src="https://images.unsplash.com/photo-1501594907352-04cda38ebc29?ixlib=rb-4.0.3" class="card-img-top" alt="Santorini">
                        <div class="card-body">
                            <h5 class="card-title">Santorini, Greece</h5>
                            <p class="card-text">Stunning sunsets and white-washed buildings by the sea.</p>
                            <p class="accent fw-bold">From $1,199</p>
                            <a href="destinations.php" class="btn btn-outline-brand">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5" style="background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.25));">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Why Choose TravelEscape?</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <i class="fas fa-shield-alt fa-3x accent mb-3"></i>
                    <h5>Safe & Secure</h5>
                    <p>Your safety and security are our top priorities.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-dollar-sign fa-3x accent mb-3"></i>
                    <h5>Best Prices</h5>
                    <p>We guarantee the best prices for your dream vacation.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-headset fa-3x accent mb-3"></i>
                    <h5>24/7 Support</h5>
                    <p>Round-the-clock customer support for your peace of mind.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
