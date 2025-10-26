<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Staff - Shehu BK IT Consultancy</title>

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

    <!-- Staff Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1>Our Professional Team</h1>
            <p class="lead">Meet the experts behind our success</p>
        </div>
    </div>

    <!-- Management Team -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Management Team</h2>
            <div class="row">
                <!-- CEO -->
                <div class="col-md-4">
                    <div class="team-member">
                        <img src="assets/images/staff/1.jpg" alt="CEO" class="mb-3">
                        <h3>Abdulmalik Muhammad</h3>
                        <p class="text-primary">Chief Executive Officer</p>
                        <p>Visionary leader with over 15 years of experience in IT consulting</p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary me-2"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <!-- CTO -->
                <div class="col-md-4">
                    <div class="team-member">
                        <img src="assets/images/staff/1.jpg" alt="CTO" class="mb-3">
                        <h3>Shehu Abubakar</h3>
                        <p class="text-primary">Chief Information Security Consultant</p>
                        <p>
                            NCE. (WUFPBK), B.Sc. (KSUSTA), M.Sc. (Cardiff) PhD in View,
                            ISC2, IEEE, MCPN, MNCS, MITPA, FNIGF


                        </p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary me-2"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Operations Manager -->
                <div class="col-md-4">
                    <div class="team-member">
                        <img src="assets/images/staff/3.jpg" alt="Operations Manager" class="mb-3">
                        <h3>Sabiu Lawal</h3>
                        <p class="text-primary">Chief Technical Officer</p>
                        <p>ND Computer Science, HND Computer Science, BSc Computer Science, MSc Computer Science</p>
                        <div class="social-links">
                            <a href="#" class="text-primary me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary me-2"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technical Team -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Technical Team</h2>
            <div class="row">
                <!-- Web Developer -->
                <div class="col-md-3 mb-4">
                    <div class="team-member">
                        <img src="assets/images/staff/1.jpg" alt="Web Developer" class="mb-3">
                        <h3>Abba Lawali</h3>
                        <p class="text-primary">Manager Payment Solutions</p>
                        <p>Bsc. Computer Science</p>
                    </div>
                </div>
                <!-- Network Engineer -->
                <div class="col-md-3 mb-4">
                    <div class="team-member">
                        <img src="assets/images/staff/1.jpg" alt="Network Engineer" class="mb-3">
                        <h3>Dalhatu Abba Abdullahi</h3>
                        <p class="text-primary">Network Engineer</p>
                        <p>BSc Computer Science</p>
                    </div>
                </div>
                <!-- Systems Analyst -->
                <div class="col-md-3 mb-4">
                    <div class="team-member">
                        <img src="assets/images/staff/1.jpg" alt="Systems Analyst" class="mb-3">
                        <h3>Naziru Muhammad </h3>
                        <p class="text-primary">Head Business Center</p>
                        <p>Bsc. Computer Science</p>
                    </div>
                </div>
                <!-- Security Specialist -->
                <div class="col-md-3 mb-4">
                    <div class="team-member">
                        <img src="assets/images/staff/1.jpg" alt="Security Specialist" class="mb-3">
                        <h3>Fahad Muhd Abubakar</h3>
                        <p class="text-primary">Graphical Designer</p>
                        <p>Bsc. Computer Science</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Team -->


    

    <!-- Footer -->
    <?php echo view('footer'); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>