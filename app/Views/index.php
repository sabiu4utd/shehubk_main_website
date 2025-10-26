<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shehu BK IT Consultancy - Professional IT Services</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
   <?php echo view('navbar'); ?>

    <!-- Hero Carousel -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/network.jpg" class="d-block w-100" alt="IT Services">
                <div class="carousel-caption">
                    <h2>Welcome to Shehubk ICT Professionals Nigeria Ltd.</h2>
                    <p>Your trusted partner for all IT solutions and services</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/cafe.jpg" class="d-block w-100" alt="IT Consulting">
                <div class="carousel-caption">
                    <h2>Professional IT Consultancy Services</h2>
                    <p>Expert guidance for your technology needs</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/web.jpg" class="d-block w-100" alt="Web Development">
                <div class="carousel-caption">
                    <h2>Comprehensive IT Solutions</h2>
                    <p>From web development to networking services</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Services Preview -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Services</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="service-card card text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h3>Networking Services</h3>
                        <p>Complete networking solutions for your business</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3>Remita Payments</h3>
                        <p>Secure and reliable payment solutions</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card text-center p-4">
                        <div class="service-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h3>Web Development</h3>
                        <p>Custom website development services</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2>Ready to Transform Your Business?</h2>
            <p class="lead">Contact us today for a free consultation</p>
            <a href="contact.html" class="btn btn-light btn-lg">Get Started</a>
        </div>
    </section>

    <!-- Footer -->
   <?php echo view('footer'); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>