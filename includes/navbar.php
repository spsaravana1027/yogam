<nav class="navbar navbar-expand-lg sticky-top main-navbar">
    <div class="container">
        <a class="navbar-brand animate__animated animate__fadeInLeft d-flex align-items-center" href="index.php">
            <div class="brand-logo-container me-2" style="width: 40px; height: 40px; background: url('assets/images/logo.jpeg?v=6') no-repeat center; background-size: contain; border-radius: 50%; border: 1.5px solid #D4AF37; flex-shrink: 0; transition: all 0.3s ease;"></div>
            <span class="brand-text">YOOGAM</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'courses.php') ? 'active' : ''; ?>" href="courses.php">All Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-contact ms-lg-3" href="#contact">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
