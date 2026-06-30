<?php include 'includes/header.php'; 

// Get counts
$courses_count = $conn->query("SELECT id FROM courses")->num_rows;
$cats_count = $conn->query("SELECT id FROM categories")->num_rows;
$reg_count = $conn->query("SELECT id FROM registrations")->num_rows;
$slider_count = $conn->query("SELECT id FROM sliders")->num_rows;
?>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-primary text-white p-3 rounded-circle me-3">
                    <i class="fas fa-graduation-cap fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0"><?php echo $courses_count; ?></h3>
                    <small class="text-muted">Total Courses</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-success text-white p-3 rounded-circle me-3">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0"><?php echo $reg_count; ?></h3>
                    <small class="text-muted">Registrations</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-warning text-white p-3 rounded-circle me-3">
                    <i class="fas fa-list fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0"><?php echo $cats_count; ?></h3>
                    <small class="text-muted">Categories</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-info text-white p-3 rounded-circle me-3">
                    <i class="fas fa-images fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0"><?php echo $slider_count; ?></h3>
                    <small class="text-muted">Sliders</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Recent Registrations</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $recent_reg = $conn->query("SELECT * FROM registrations ORDER BY id DESC LIMIT 5");
                        while($r = $recent_reg->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $r['full_name']; ?></td>
                            <td><?php echo $r['course_interest']; ?></td>
                            <td><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
                            <td><span class="badge bg-secondary"><?php echo $r['status']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="text-center">
                    <a href="registrations.php" class="btn btn-sm btn-link">View All</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="courses.php" class="btn btn-primary w-100 mb-2">Add New Course</a>
                <a href="sliders.php" class="btn btn-outline-primary w-100 mb-2">Manage Sliders</a>
                <a href="../index.php" target="_blank" class="btn btn-outline-secondary w-100">View Website</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
