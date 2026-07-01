<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

// Fetch all courses
$course_query = "SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.id ORDER BY cat.name ASC, c.title ASC";
$course_result = $conn->query($course_query);
?>

<!-- Page Header -->
<section class="page-header text-center text-white">
    <div class="container animate__animated animate__fadeIn">
        <h1 class="fw-bold hero-title">Master Your Skills</h1>
        <p class="lead">Discover our wide range of world-class professional courses.</p>
    </div>
</section>

<!-- All Courses Section -->
<section class="all-courses-section py-4">
    <div class="container py-2">
        <div class="row g-4">
            <?php 
            if($course_result && $course_result->num_rows > 0):
                while($course = $course_result->fetch_assoc()):
            ?>
                <!-- Column size 3 means 4 columns per row -->
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up">
                    <div class="course-card h-100">
                        <div class="course-img-box">
                            <?php if($course['image']): ?>
                                <img src="assets/img/courses/<?php echo $course['image']; ?>" alt="<?php echo $course['title']; ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x300?text=Course" alt="Default">
                            <?php endif; ?>
                            <span class="course-badge"><?php echo $course['category_name']; ?></span>
                        </div>
                        <div class="course-body p-4 text-center">
                            <h5 class="fw-bold mb-3"><?php echo $course['title']; ?></h5>
                            <p class="text-muted small mb-3"><?php echo substr($course['description'], 0, 100); ?>...</p>
                            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-primary fw-bold"><i class="far fa-clock me-1"></i> <?php echo $course['duration']; ?></span>
                                <a href="#registration" class="text-accent text-decoration-none fw-bold small">Enquire Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <div class="col-12 text-center py-5">
                    <h3>No courses available at the moment.</h3>
                    <p>Please check back later or contact us for more info.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
