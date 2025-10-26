<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Shehu BK IT Consultancy</title>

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

    <!-- Services Hero -->
    <div class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1>Our Services</h1>
            <p class="lead">Comprehensive IT Solutions for Your Business</p>
        </div>
    </div>

    <!-- Services Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Networking Service -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-network-wired"></i>
                            </div>
                            <h3 class="card-title">Networking Services</h3>
                            <p class="card-text">We provide comprehensive networking solutions including:</p>
                            <ul>
                                <li>Network Design and Implementation</li>
                                <li>Network Security</li>
                                <li>Wireless Networking</li>
                                <li>Network Maintenance</li>
                                <li>Network Troubleshooting</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Remita Payments -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <h3 class="card-title">Remita Payments</h3>
                            <p class="card-text">Secure and efficient payment solutions:</p>
                            <ul>
                                <li>Payment Gateway Integration</li>
                                <li>Transaction Processing</li>
                                <li>Payment System Management</li>
                                <li>Security Compliance</li>
                                <li>Payment Analytics</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Online Registration -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h3 class="card-title">Online Registration</h3>
                            <p class="card-text">Complete registration system solutions:</p>
                            <ul>
                                <li>Custom Registration Portals</li>
                                <li>Database Management</li>
                                <li>User Authentication</li>
                                <li>Automated Processing</li>
                                <li>Reporting Systems</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- NIN Registration -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <h3 class="card-title">NIN Registration</h3>
                            <p class="card-text">Professional NIN registration services:</p>
                            <ul>
                                <li>NIN Enrollment</li>
                                <li>Identity Verification</li>
                                <li>Document Processing</li>
                                <li>Data Security</li>
                                <li>Support Services</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Maintenance Services -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h3 class="card-title">Maintenance Services</h3>
                            <p class="card-text">Comprehensive maintenance solutions:</p>
                            <ul>
                                <li>Hardware Maintenance</li>
                                <li>Software Updates</li>
                                <li>System Optimization</li>
                                <li>Preventive Maintenance</li>
                                <li>Emergency Support</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Web Development -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h3 class="card-title">Web Development</h3>
                            <p class="card-text">Professional web development services:</p>
                            <ul>
                                <li>Custom Website Development</li>
                                <li>E-commerce Solutions</li>
                                <li>Content Management Systems</li>
                                <li>Web Application Development</li>
                                <li>Website Maintenance</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Consultancy Services -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <h3 class="card-title">Consultancy Services</h3>
                            <p class="card-text">Expert IT consultancy services:</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul>
                                        <li>IT Strategy Development</li>
                                        <li>Technology Assessment</li>
                                        <li>Project Management</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
                                        <li>Digital Transformation</li>
                                        <li>Security Consulting</li>
                                        <li>Business Process Optimization</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <h3 class="card-title">Payment Mandate</h3>

                            <form id="paymentMandateForm" action="<?php echo site_url('payment-mandate'); ?>" method="post">
                                <div class="form-group">
                                    <label for="payerName">Full Name</label>
                                    <input type="text" class="form-control" id="payerName" name="payerName">
                                </div>
                                <div class="form-group">
                                    <label for="payerEmail">Email address</label>
                                    <input type="email" class="form-control" id="payerEmail" name="payerEmail">
                                </div>
                                <div class="form-group">
                                    <label for="payerPhone">Phone Number</label>
                                    <input type="text" class="form-control" id="payerPhone" name="payerPhone">
                                </div>
                                <div class="form-group">
                                    <label for="bankCode">Bank Code</label>
                                    <input type="text" class="form-control" id="bankCode" name="bankCode">
                                </div>
                                <div class="form-group">
                                    <label for="accountNumber">Account Number</label>
                                    <input type="text" class="form-control" id="accountNumber" name="accountNumber">
                                </div>
                                <div class="form-group">
                                    <label for="amount">Amount</label>
                                    <input type="number" class="form-control" id="amount" name="amount">
                                </div>
                                <div class="form-group">
                                    <label for="startDate">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" name="startDate">
                                </div>
                                <div class="form-group">
                                    <label for="endDate">End Date</label>
                                    <input type="date" class="form-control" id="endDate" name="endDate">
                                </div>
                                <br>
                                <button type="submit" class="btn btn-primary">Generate Mandate</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2>Need Our Services?</h2>
            <p class="lead">Contact us today for a free consultation</p>
            <a href="contact.html" class="btn btn-light btn-lg">Get in Touch</a>
        </div>
    </section>

    <!-- Footer -->
    <?php echo view('footer'); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>