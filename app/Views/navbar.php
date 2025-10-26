 <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo site_url('/'); ?>">
                <img src="<?php echo base_url('assets/images/logo.jpg'); ?>" alt="Logo" width="40" height="40" class="me-2">
                <div>
                    <div>Shehubk ICT Professionals Nigeria Ltd.</div>
                    <!-- <small class="text-muted">Digitally we transform the future</small> -->
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo site_url('/'); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url('about'); ?>">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url('services'); ?>">Our Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url('staff'); ?>">Our Staff</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url('contact'); ?>">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>