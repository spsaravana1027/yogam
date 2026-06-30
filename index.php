<?php 
require_once 'config/db.php';
include 'includes/header.php'; 
?>

<!-- Hero Slider Section - Left to Right Slide -->
<section class="hero-slider">
    <?php
    $sliders_res = $conn->query("SELECT * FROM sliders ORDER BY id ASC");
    $sliders = [];
    if($sliders_res && $sliders_res->num_rows > 0) {
        while($row = $sliders_res->fetch_assoc()) {
            $sliders[] = $row;
        }
    }
    ?>
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <?php foreach($sliders as $idx => $slide): ?>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $idx; ?>" class="<?php echo $idx === 0 ? 'active' : ''; ?>"></button>
            <?php endforeach; ?>
        </div>

        <div class="carousel-inner">
            <?php foreach($sliders as $idx => $slide): 
                $img_path = $slide['image'];
                if (file_exists("assets/img/slider/" . $img_path)) {
                    $img_url = "assets/img/slider/" . $img_path;
                } else {
                    $img_url = "https://images.unsplash.com/photo-1514119412350-e174d90d280e?q=80&w=1920&auto=format&fit=crop"; // fallback
                }
            ?>
            <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo $img_url; ?>');">
                <div class="carousel-overlay"></div>
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 carousel-caption text-start">
                            <span class="slide-tag">🎵 Music</span>
                            <h1 class="hero-title"><?php echo htmlspecialchars($slide['title']); ?></h1>
                            <p class="hero-subtitle"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                            <a href="courses.php" class="btn btn-accent btn-lg">Explore All Courses</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>


<!-- Registration Section - Student + Teacher Tabs -->
<section id="registration" class="registration-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="registration-box" data-aos="fade-up">

                    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <strong>Registration Successful!</strong> We have received your details and will contact you soon.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <strong>Error!</strong> Something went wrong. Please try again later.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($_GET['teacher_status']) && $_GET['teacher_status'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <strong>Teacher Application Submitted!</strong> Thank you for joining our community.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Tabs -->
                    <ul class="nav nav-pills reg-tabs mb-4" id="regTab">
                        <li class="nav-item">
                            <button class="nav-link reg-tab active" data-bs-toggle="pill" data-bs-target="#studentTab">
                                <i class="fas fa-user-graduate me-2"></i> Student Registration
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link reg-tab" data-bs-toggle="pill" data-bs-target="#teacherTab">
                                <i class="fas fa-chalkboard-teacher me-2"></i> Teacher Registration
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!-- ===== STUDENT TAB ===== -->
                        <div class="tab-pane fade show active" id="studentTab">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-4">
                                    <div class="reg-icon-box text-center p-4">
                                        <div class="reg-icon mb-3"><i class="fas fa-user-graduate fa-3x text-primary"></i></div>
                                        <h4 class="fw-bold">Student Registration</h4>
                                        <!-- <p class="text-muted small">Join thousands of students learning worldwide from top instructors.</p> -->
                                        <div class="info-item d-flex align-items-center mb-2">
                                            <i class="fas fa-check-circle text-primary me-2"></i>
                                            <span class="small">Expert-led video sessions</span>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-2">
                                            <!-- <i class="fas fa-check-circle text-primary me-2"></i>
                                            <span class="small">Lifetime access to resources</span> -->
                                        </div>
                                        <div class="info-item d-flex align-items-center">
                                            <i class="fas fa-check-circle text-primary me-2"></i>
                                            <span class="small">Globally recognized certificates</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <form action="process_registration.php" method="POST" class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" name="full_name" class="form-control" placeholder="Student Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="parent_name" class="form-control" placeholder="Parent Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="tel" name="phone" class="form-control" placeholder="Mobile Number" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control" placeholder="Email Id" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="country" class="form-control" placeholder="Country" required>
                                        </div>
                                        <div class="col-md-6">
                                            <select name="course_interest" class="form-control" required>
                                                <option value="">Select Course</option>
                                                <?php
                                                $courses_select_query = "SELECT title FROM courses ORDER BY title ASC";
                                                $courses_select_res = $conn->query($courses_select_query);
                                                if ($courses_select_res && $courses_select_res->num_rows > 0) {
                                                    while ($c_row = $courses_select_res->fetch_assoc()) {
                                                        echo '<option value="' . htmlspecialchars($c_row['title']) . '">' . htmlspecialchars($c_row['title']) . '</option>';
                                                    }
                                                } else {
                                                    echo '<option value="Musical Classes">Musical Classes</option>';
                                                    echo '<option value="Vocal Training">Vocal Training</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <input type="text" name="grade" class="form-control" placeholder="Grade" required>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="message" class="form-control" rows="2" placeholder="Tell us about your interests (optional)"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" name="register" class="btn btn-accent w-100 py-3">
                                                <i class="fas fa-paper-plane me-2"></i> Submit Student Registration
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ===== TEACHER TAB ===== -->
                        <div class="tab-pane fade" id="teacherTab">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-4">
                                    <div class="reg-icon-box text-center p-4">
                                        <div class="reg-icon mb-3"><i class="fas fa-chalkboard-teacher fa-3x text-accent"></i></div>
                                        <h4 class="fw-bold">Teacher Registration</h4>
                                        <p class="text-muted small">Share your expertise and teach students from around the world.</p>
                                        <div class="info-item d-flex align-items-center mb-2">
                                            <i class="fas fa-check-circle text-accent me-2"></i>
                                            <span class="small">Flexible teaching schedule</span>
                                        </div>
                                        <div class="info-item d-flex align-items-center mb-2">
                                            <i class="fas fa-check-circle text-accent me-2"></i>
                                            <span class="small">Global student reach</span>
                                        </div>
                                        <div class="info-item d-flex align-items-center">
                                            <i class="fas fa-check-circle text-accent me-2"></i>
                                            <span class="small">Competitive remuneration</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <form action="process_teacher_registration.php" method="POST" class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" name="full_name" class="form-control" placeholder="Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control" placeholder="Email-Id" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                                        </div>
                                        <div class="col-md-6">
                                            <select name="experience" class="form-control" required>
                                                <option value="">Experience</option>
                                                <option value="0-1 Year">0 - 1 Year</option>
                                                <option value="1-3 Years">1 - 3 Years</option>
                                                <option value="3-5 Years">3 - 5 Years</option>
                                                <option value="5+ Years">5+ Years</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="city" class="form-control" placeholder="City" required>
                                        </div>
                                        <div class="col-md-12">
                                            <input type="text" name="qualification" class="form-control" placeholder="Highest Qualification" required>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="message" class="form-control" rows="2" placeholder="Tell us about yourself (optional)"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" name="teacher_register" class="btn btn-teacher w-100 py-3">
                                                <i class="fas fa-paper-plane me-2"></i> Submit Teacher Application
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div><!-- End tab-content -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content + Image Section -->
<section id="about" class="content-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="feature-img-wrapper" style="border-radius: 40px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.1);">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Learning" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="section-title">Why Choose Yoogam?</h2>
                <p class="lead mb-4">We are committed to providing the best learning experience for everyone, regardless of their location.</p>
                <div class="feature-item d-flex mb-4">
                    <div class="feature-icon bg-light text-primary rounded-3 p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                        <i class="fas fa-globe-americas fa-2x"></i>
                    </div>
                    <div>
                        <h4>Global Recognition</h4>
                        <p class="text-muted">Our certificates are recognized by leading institutions worldwide.</p>
                    </div>
                </div>
                <div class="feature-item d-flex mb-4">
                    <div class="feature-icon bg-light text-primary rounded-3 p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <div>
                        <h4>Professional Tutors</h4>
                        <p class="text-muted">Learn from the industry experts with practical experience.</p>
                    </div>
                </div>
                <div class="feature-item d-flex mb-4">
                    <div class="feature-icon bg-light text-primary rounded-3 p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                        <i class="fas fa-certificate fa-2x"></i>
                    </div>
                    <div>
                        <h4>Certified Courses</h4>
                        <p class="text-muted">Get industry-recognized certifications upon course completion.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
