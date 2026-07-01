<?php 
require_once 'config/db.php';
include 'includes/header.php'; 
?>

<!-- Hero Slider Section -->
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
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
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
                    $img_url = "https://images.unsplash.com/photo-1545205597-3d9d02c29597?q=80&w=1920&auto=format&fit=crop"; // fallback - yoga specific
                }
            ?>
            <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo $img_url; ?>');">
                <div class="carousel-overlay"></div>
                <div class="container h-100 position-relative">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 carousel-caption text-start animate__animated animate__fadeInUp">
                            <span class="slide-tag"><i class="fas fa-om me-2"></i>Premium Wellness</span>
                            <h1 class="hero-title"><?php echo htmlspecialchars($slide['title']); ?></h1>
                            <p class="hero-subtitle"><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                            <a href="courses.php" class="btn btn-accent btn-lg me-3">Explore Academy</a>
                            <a href="#registration" class="btn btn-outline-light btn-lg" style="border-radius: 18px; border-color: rgba(212,175,55,0.5);">Join Now</a>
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

<!-- Registration Section -->
<section id="registration" class="registration-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="registration-box" data-aos="fade-up">

                    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert" style="background: rgba(16, 185, 129, 0.2); border: 1px solid #10B981; color: #10B981;">
                        <i class="fas fa-check-circle me-2"></i> <strong>Registration Successful!</strong> We have received your details.
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert" style="background: rgba(239, 68, 68, 0.2); border: 1px solid #EF4444; color: #EF4444;">
                        <i class="fas fa-exclamation-circle me-2"></i> <strong>Error!</strong> Something went wrong. Please try again.
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <?php if(isset($_GET['teacher_status']) && $_GET['teacher_status'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert" style="background: rgba(16, 185, 129, 0.2); border: 1px solid #10B981; color: #10B981;">
                        <i class="fas fa-check-circle me-2"></i> <strong>Teacher Application Submitted!</strong> Thank you for joining our community.
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Tabs -->
                    <ul class="nav nav-pills reg-tabs mb-4 justify-content-center" id="regTab">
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
                            <div class="row g-4 align-items-center mx-0">
                                <div class="col-md-4">
                                    <div class="reg-icon-box text-center p-4">
                                        <div class="reg-icon mb-3"><i class="fas fa-om fa-3x text-primary"></i></div>
                                        <h4 class="fw-bold">Begin Your Journey</h4>
                                        <div class="info-item d-flex align-items-center mb-2 mt-4 text-start">
                                            <i class="fas fa-star text-primary me-3"></i>
                                            <span class="small text-muted">Premium wellness sessions</span>
                                        </div>
                                        <div class="info-item d-flex align-items-center text-start">
                                            <i class="fas fa-certificate text-primary me-3"></i>
                                            <span class="small text-muted">Certified expert guides</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <form action="process_registration.php" method="POST" class="row g-3 mx-0">
                                        <div class="col-md-6">
                                            <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="parent_name" class="form-control" placeholder="Emergency Contact Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="tel" name="phone" class="form-control" placeholder="Mobile Number" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="country" class="form-control" placeholder="Country" required>
                                        </div>
                                        <div class="col-md-6">
                                            <select name="course_interest" class="form-control" required style="color: #94A3B8;">
                                                <option value="" style="color: #000;">Select Program</option>
                                                <?php
                                                $courses_select_query = "SELECT title FROM courses ORDER BY title ASC";
                                                $courses_select_res = $conn->query($courses_select_query);
                                                if ($courses_select_res && $courses_select_res->num_rows > 0) {
                                                    while ($c_row = $courses_select_res->fetch_assoc()) {
                                                        echo '<option value="' . htmlspecialchars($c_row['title']) . '" style="color: #000;">' . htmlspecialchars($c_row['title']) . '</option>';
                                                    }
                                                } else {
                                                    echo '<option value="Yoga Basics" style="color: #000;">Yoga Basics</option>';
                                                    echo '<option value="Meditation" style="color: #000;">Meditation Masterclass</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <input type="text" name="grade" class="form-control" placeholder="Experience Level" required>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="message" class="form-control" rows="2" placeholder="Tell us about your wellness goals (optional)"></textarea>
                                        </div>
                                        <div class="col-12 mt-4">
                                            <button type="submit" name="register" class="btn btn-accent w-100 py-3">
                                                Enrol Now <i class="fas fa-arrow-right ms-2"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ===== TEACHER TAB ===== -->
                        <div class="tab-pane fade" id="teacherTab">
                            <div class="row g-4 align-items-center mx-0">
                                <div class="col-md-4">
                                    <div class="reg-icon-box text-center p-4">
                                        <div class="reg-icon mb-3"><i class="fas fa-hands-holding-circle fa-3x text-accent"></i></div>
                                        <h4 class="fw-bold">Become a Guide</h4>
                                        <div class="info-item d-flex align-items-center mb-2 mt-4 text-start">
                                            <i class="fas fa-globe text-accent me-3"></i>
                                            <span class="small text-muted">Global audience reach</span>
                                        </div>
                                        <div class="info-item d-flex align-items-center text-start">
                                            <i class="fas fa-heart text-accent me-3"></i>
                                            <span class="small text-muted">Empower the community</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <form action="process_teacher_registration.php" method="POST" class="row g-3 mx-0">
                                        <div class="col-md-6">
                                            <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="subject" class="form-control" placeholder="Specialization" required>
                                        </div>
                                        <div class="col-md-6">
                                            <select name="experience" class="form-control" required style="color: #94A3B8;">
                                                <option value="" style="color: #000;">Years of Experience</option>
                                                <option value="0-1 Year" style="color: #000;">0 - 1 Year</option>
                                                <option value="1-3 Years" style="color: #000;">1 - 3 Years</option>
                                                <option value="3-5 Years" style="color: #000;">3 - 5 Years</option>
                                                <option value="5+ Years" style="color: #000;">5+ Years</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="city" class="form-control" placeholder="City" required>
                                        </div>
                                        <div class="col-md-12">
                                            <input type="text" name="qualification" class="form-control" placeholder="Highest Certification" required>
                                        </div>
                                        <div class="col-12">
                                            <textarea name="message" class="form-control" rows="2" placeholder="Tell us about your philosophy (optional)"></textarea>
                                        </div>
                                        <div class="col-12 mt-4">
                                            <button type="submit" name="teacher_register" class="btn btn-teacher w-100 py-3">
                                                Apply as Instructor <i class="fas fa-arrow-right ms-2"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses Preview Section -->
<section class="content-section bg-transparent py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Featured Programs</h2>
            <p class="text-muted">Discover our handpicked premium courses to elevate your mind and body.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            // Fetch top 3 courses
            $fc_res = $conn->query("SELECT * FROM courses ORDER BY id DESC LIMIT 3");
            if($fc_res && $fc_res->num_rows > 0) {
                while($course = $fc_res->fetch_assoc()) {
                    $img = !empty($course['image']) ? "assets/img/courses/" . $course['image'] : "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=600&auto=format&fit=crop";
                    echo '
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="course-card h-100">
                            <div class="course-img-box">
                                <span class="course-badge">Premium</span>
                                <img src="'.htmlspecialchars($img).'" alt="'.htmlspecialchars($course['title']).'">
                            </div>
                            <div class="course-content">
                                <h3 class="course-title">'.htmlspecialchars($course['title']).'</h3>
                                <p class="text-muted small mb-4">Experience true tranquility and mastery with expert guidance.</p>
                                <a href="courses.php" class="text-primary text-decoration-none fw-bold">View Course <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<p class="text-center text-muted">More programs coming soon.</p>';
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="courses.php" class="btn btn-outline-light px-5 py-3" style="border-radius: 18px; border-color: rgba(212,175,55,0.5);">View All Programs</a>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="content-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="feature-img-wrapper" style="box-shadow: var(--gold-glow);">
                    <img src="https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Meditation" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="section-title">Elevate Your Spirit</h2>
                <p class="lead mb-5 text-muted">We provide a sanctuary for those seeking balance, strength, and inner peace. Join our exclusive global community.</p>
                <div class="feature-item d-flex mb-4">
                    <div class="feature-icon p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fas fa-spa fa-2x"></i>
                    </div>
                    <div>
                        <h4>Holistic Approach</h4>
                        <p class="mb-0 text-muted">Our methods integrate mind, body, and spirit for complete wellness.</p>
                    </div>
                </div>
                <div class="feature-item d-flex mb-4">
                    <div class="feature-icon p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fas fa-user-tie fa-2x"></i>
                    </div>
                    <div>
                        <h4>Master Guides</h4>
                        <p class="mb-0 text-muted">Learn exclusively from enlightened masters with decades of practice.</p>
                    </div>
                </div>
                <div class="feature-item d-flex mb-4">
                    <div class="feature-icon p-3 me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fas fa-award fa-2x"></i>
                    </div>
                    <div>
                        <h4>Certified Excellence</h4>
                        <p class="mb-0 text-muted">Attain globally recognized certification upon completing our intensive modules.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="content-section bg-transparent pb-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Words of Awakening</h2>
            <p class="text-muted">Hear from those who have transformed their lives through YOGAM.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card">
                    <div class="testimonial-avatar">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80" alt="User">
                    </div>
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="text-muted mb-4">"The premium experience at Yoogam is unmatched. The gold-standard instruction helped me find peace in my chaotic life."</p>
                    <h5 class="text-light mb-0">Elena R.</h5>
                    <small class="text-primary">Yoga Enthusiast</small>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card">
                    <div class="testimonial-avatar">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80" alt="User">
                    </div>
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="text-muted mb-4">"A truly spiritual journey. The interface, the instructors, and the community are all top-tier. Highly recommended!"</p>
                    <h5 class="text-light mb-0">David M.</h5>
                    <small class="text-primary">Meditation Practitioner</small>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="testimonial-card">
                    <div class="testimonial-avatar">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&auto=format&fit=crop&w=150&q=80" alt="User">
                    </div>
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="text-muted mb-4">"Teaching on this platform has been a revelation. It perfectly aligns with my philosophy and reaches a global audience."</p>
                    <h5 class="text-light mb-0">Sarah J.</h5>
                    <small class="text-primary">Certified Instructor</small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
