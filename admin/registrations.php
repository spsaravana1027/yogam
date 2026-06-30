<?php include 'includes/header.php'; 

if(isset($_GET['status_update'])) {
    $id = $_GET['id'];
    $status = $_GET['status_update'];
    $conn->query("UPDATE registrations SET status = '$status' WHERE id = $id");
    header("Location: registrations.php");
}

$registrations = $conn->query("SELECT * FROM registrations ORDER BY id DESC");
?>

<h3 class="mb-4">Student Registrations</h3>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="bg-light">
                <tr>
                    <th>Date</th>
                    <th>Student Name</th>
                    <th>Parent Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <th>Course</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $registrations->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                    <td><strong><?php echo $row['full_name']; ?></strong></td>
                    <td><?php echo $row['parent_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['country']; ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo $row['course_interest']; ?></span></td>
                    <td><?php echo $row['grade']; ?></td>
                    <td>
                        <?php 
                        $badge_class = 'bg-secondary';
                        if($row['status'] == 'contacted') $badge_class = 'bg-primary';
                        if($row['status'] == 'resolved') $badge_class = 'bg-success';
                        ?>
                        <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($row['status']); ?></span>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Mark As
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="registrations.php?id=<?php echo $row['id']; ?>&status_update=contacted">Contacted</a></li>
                                <li><a class="dropdown-item" href="registrations.php?id=<?php echo $row['id']; ?>&status_update=resolved">Resolved</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
