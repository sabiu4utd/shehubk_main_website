<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Shehu BK IT Consultancy</title>
    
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

    <!-- About Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>About Shehu BK IT Consultancy</h1>
                    <p class="lead">Your Trusted Partner in Technology Solutions</p>
                </div>
                <div class="col-md-6">
                    <img src="assets/images/staff/2.jpg" class="img-fluid rounded" alt="O">
                </div>
            </div>
        </div>
    </div>

    <!-- Our Story Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto text-center">
                    <h2 class="mb-4">About Us</h2>
                    <p class="lead">Shehubk ICT Professionals Limited is an ICT-based company founded by seasoned ICT professionals who have versatile experience in the delivery of ICT services in Nigeria and beyond. The management and staff of the company are proven professionals with track records of proficient ICT services. 
                        The company is founded on consideration of the rapid and never-ending digital transformation and the need to provide such technical services towards achieving the global digital transformation agenda. 
                        The company is well-placed to compete and excel in every sphere with a distinctive ability to provide quality services that will exceed the expectations of our clients. 
                        At shehubk ICT professional limited, we lead while others follow
                        .</p>
                   
                        
                        
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose Us</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-award fa-3x text-primary mb-3"></i>
                            <h3>Experience</h3>
                            <p>Years of experience in delivering high-quality IT solutions</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h3>Expert Team</h3>
                            <p>Skilled professionals dedicated to your success</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                            <h3>Customer Focus</h3>
                            <p>Committed to delivering exceptional service</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title text-primary">Our Mission</h3>
                            <p class="card-text">
                                To provide excellent ICT services that will contribute towards digital transformation in our society and the world in general 
                        To harness the power of new technologies in achieving the digital transformation goals
                        To ensure inclusiveness in becoming a secure and successful digital society .</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title text-primary">Our Vision</h3>
                            <p class="card-text">
                                To be the leading ICT company in Nigeria and beyond, recognized for excellence in service delivery and innovative solutions that drive business success.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php echo view('footer'); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>