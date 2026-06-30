<?php include 'includes/header.php'; 

// Add Slider
if(isset($_POST['add_slider'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp, "../assets/img/slider/$image");

    $conn->query("INSERT INTO sliders (title, subtitle, image) VALUES ('$title', '$subtitle', '$image')");
    echo "<script>window.location='sliders.php';</script>";
}

// Edit Slider
if(isset($_POST['update_slider'])) {
    $id = $_POST['slider_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    
    $query = "UPDATE sliders SET title='$title', subtitle='$subtitle' WHERE id=$id";
    
    if($_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "../assets/img/slider/$image");
        $query = "UPDATE sliders SET title='$title', subtitle='$subtitle', image='$image' WHERE id=$id";
    }

    $conn->query($query);
    echo "<script>window.location='sliders.php';</script>";
}

// Delete Slider
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM sliders WHERE id = $id");
    header("Location: sliders.php");
}

$sliders = $conn->query("SELECT * FROM sliders ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Home Sliders</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSliderModal">Add New Slider</button>
</div>

<div class="card p-4">
    <table class="table hover">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $sliders->fetch_assoc()): ?>
            <tr>
                <td><img src="../assets/img/slider/<?php echo $row['image']; ?>" width="100" class="rounded"></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['subtitle']; ?></td>
                <td>
                    <button class="btn btn-sm btn-info edit-slider-btn" 
                            data-id="<?php echo $row['id']; ?>"
                            data-title="<?php echo htmlspecialchars($row['title']); ?>"
                            data-subtitle="<?php echo htmlspecialchars($row['subtitle']); ?>">
                        <i class="fas fa-edit"></i>
                    </button>
                    <a href="sliders.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete slider?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modals for Add/Edit -->
<div class="modal fade" id="addSliderModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h5>Add Slider</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="text" name="title" class="form-control mb-3" placeholder="Slider Title" required>
                <input type="text" name="subtitle" class="form-control mb-3" placeholder="Slider Subtitle" required>
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="modal-footer"><button type="submit" name="add_slider" class="btn btn-primary">Save</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editSliderModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
            <input type="hidden" name="slider_id" id="edit_slider_id">
            <div class="modal-header"><h5>Edit Slider</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="text" name="title" id="edit_slider_title" class="form-control mb-3" required>
                <input type="text" name="subtitle" id="edit_slider_subtitle" class="form-control mb-3" required>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="modal-footer"><button type="submit" name="update_slider" class="btn btn-primary">Update</button></div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-slider-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_slider_id').value = this.dataset.id;
        document.getElementById('edit_slider_title').value = this.dataset.title;
        document.getElementById('edit_slider_subtitle').value = this.dataset.subtitle;
        new bootstrap.Modal(document.getElementById('editSliderModal')).show();
    });
});
</script>

<?php include 'includes/footer.php'; ?>
