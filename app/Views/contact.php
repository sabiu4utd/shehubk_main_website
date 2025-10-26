<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Shehu BK IT Consultancy</title>
    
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

    <!-- Contact Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1>Contact Us</h1>
            <p class="lead">Get in touch with our team of experts</p>
        </div>
    </div>

    <!-- Contact Information -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Contact Form -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Send Us a Message</h3>
                            <form id="contactForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone">
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Get in Touch</h3>
                            <div class="contact-info">
                                <div class="mb-4">
                                    <h5><i class="fas fa-map-marker-alt text-primary me-2"></i>Address</h5>
                                    <p class="mb-0">No 4, Shantali Road, Opposite Birnin Kebbi LGA, M/Gandu Area. </p>
                                    <p>Birnin Kebbi, Kebbi State, Nigeria</p>
                                </div>
                                <div class="mb-4">
                                    <h5><i class="fas fa-phone text-primary me-2"></i>Phone</h5>
                                    <p></p>+234 8145002196, <br /> +234 8165647398, <br />+234 7079661795</a></p>
                                </div>
                                <div class="mb-4">
                                    <h5><i class="fas fa-envelope text-primary me-2"></i>Email</h5>
                                    <p><a href="mailto:info@shehubk.com" class="text-dark">info@shehubk.ng</a></p>
                                </div>
                                <div class="mb-4">
                                    <h5><i class="fas fa-clock text-primary me-2"></i>Business Hours</h5>
                                    <p class="mb-0">Monday - Friday: 9:00 AM - 5:00 PM</p>
                                    <p>Saturday: 10:00 AM - 2:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h3 class="card-title mb-4">Follow Us</h3>
                            <div class="social-links d-flex justify-content-around">
                                <a href="#" class="text-primary"><i class="fab fa-facebook fa-2x"></i></a>
                                <a href="#" class="text-primary"><i class="fab fa-twitter fa-2x"></i></a>
                                <a href="#" class="text-primary"><i class="fab fa-linkedin fa-2x"></i></a>
                                <a href="#" class="text-primary"><i class="fab fa-instagram fa-2x"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center mb-4">Our Location</h3>
                    <!-- Replace with your actual map embed code -->
                    <div class="map-container" style="height: 400px; background-color: #e9ecef;">
                        <div class="text-center py-5">
                            <p>Map will be embedded here</p>
                            <!-- Add your Google Maps or other map service embed code here -->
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
    
    <!-- Custom JavaScript for form handling -->
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            alert('Thank you for your message. We will get back to you soon!');
            this.reset();
        });
    </script>
</body>
</html>