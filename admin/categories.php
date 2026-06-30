<?php include 'includes/header.php'; 

// Add Category
if(isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    echo "<script>window.location='categories.php';</script>";
}

// Edit Category
if(isset($_POST['update_category'])) {
    $id = $_POST['cat_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $conn->query("UPDATE categories SET name = '$name' WHERE id = $id");
    echo "<script>window.location='categories.php';</script>";
}

// Delete Category
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id = $id");
    header("Location: categories.php");
}

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Course Categories</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCatModal">Add New Category</button>
</div>

<div class="card p-4">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $categories->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><strong><?php echo $row['name']; ?></strong></td>
                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                <td>
                    <button class="btn btn-sm btn-info edit-cat-btn" data-id="<?php echo $row['id']; ?>" data-name="<?php echo htmlspecialchars($row['name']); ?>">
                        <i class="fas fa-edit"></i>
                    </button>
                    <a href="categories.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCatModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <div class="modal-header"><h5>Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control" placeholder="Category Name" required>
            </div>
            <div class="modal-footer"><button type="submit" name="add_category" class="btn btn-primary">Save</button></div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCatModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <input type="hidden" name="cat_id" id="edit_cat_id">
            <div class="modal-header"><h5>Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="text" name="name" id="edit_cat_name" class="form-control" required>
            </div>
            <div class="modal-footer"><button type="submit" name="update_category" class="btn btn-primary">Update</button></div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-cat-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_cat_id').value = this.dataset.id;
        document.getElementById('edit_cat_name').value = this.dataset.name;
        new bootstrap.Modal(document.getElementById('editCatModal')).show();
    });
});
</script>

<?php include 'includes/footer.php'; ?>
