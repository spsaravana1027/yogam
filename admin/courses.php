<?php include 'includes/header.php'; 

// Create Uploads Directory if not exists
if (!file_exists('../assets/img/courses/')) {
    mkdir('../assets/img/courses/', 0777, true);
}

// Add Course Logic
if(isset($_POST['add_course'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = $_POST['category_id'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    
    // Image Upload
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp, "../assets/img/courses/$image");

    $sql = "INSERT INTO courses (title, category_id, description, duration, image) VALUES ('$title', '$category_id', '$description', '$duration', '$image')";
    if($conn->query($sql)) {
        echo "<script>alert('Course Added!'); window.location='courses.php';</script>";
    }
}

// Update Course Logic
if(isset($_POST['update_course'])) {
    $id = $_POST['course_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = $_POST['category_id'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    
    $query = "UPDATE courses SET title='$title', category_id='$category_id', description='$description', duration='$duration' WHERE id=$id";
    
    // Optional Image Update
    if($_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "../assets/img/courses/$image");
        $query = "UPDATE courses SET title='$title', category_id='$category_id', description='$description', duration='$duration', image='$image' WHERE id=$id";
    }

    if($conn->query($query)) {
        echo "<script>alert('Course Updated!'); window.location='courses.php';</script>";
    }
}

// Delete Course Logic
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM courses WHERE id = $id");
    header("Location: courses.php");
}

$courses = $conn->query("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.id");
$categories_res = $conn->query("SELECT * FROM categories");
$categories = [];
while($cat = $categories_res->fetch_assoc()) $categories[] = $cat;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Manage Courses</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal"><i class="fas fa-plus me-2"></i>Add New Course</button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $courses->fetch_assoc()): ?>
                <tr>
                    <td><img src="../assets/img/courses/<?php echo $row['image'] ? $row['image'] : 'default.jpg'; ?>" width="60" class="rounded"></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['category_name']; ?></td>
                    <td><?php echo $row['duration']; ?></td>
                    <td>
                        <button class="btn btn-sm btn-info edit-btn" 
                                data-id="<?php echo $row['id']; ?>"
                                data-title="<?php echo htmlspecialchars($row['title']); ?>"
                                data-cat="<?php echo $row['category_id']; ?>"
                                data-dur="<?php echo htmlspecialchars($row['duration']); ?>"
                                data-desc="<?php echo htmlspecialchars($row['description']); ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="courses.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Duration</label>
                        <input type="text" name="duration" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Course Modal -->
<div class="modal fade" id="editCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="course_id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" id="edit_title" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Category</label>
                        <select name="category_id" id="edit_cat" class="form-control" required>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Duration</label>
                        <input type="text" name="duration" id="edit_dur" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Image (Optional)</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" id="edit_desc" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="update_course" class="btn btn-primary">Update Course</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_title').value = this.dataset.title;
        document.getElementById('edit_cat').value = this.dataset.cat;
        document.getElementById('edit_dur').value = this.dataset.dur;
        document.getElementById('edit_desc').value = this.dataset.desc;
        new bootstrap.Modal(document.getElementById('editCourseModal')).show();
    });
});
</script>

<?php include 'includes/footer.php'; ?>
