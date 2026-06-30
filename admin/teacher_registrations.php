<?php include 'includes/header.php'; 

// Update status
if(isset($_GET['status_update'])) {
    $id = $_GET['id'];
    $status = $_GET['status_update'];
    $conn->query("UPDATE teacher_registrations SET status = '$status' WHERE id = $id");
    header("Location: teacher_registrations.php");
    exit();
}

$registrations = $conn->query("SELECT * FROM teacher_registrations ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-chalkboard-teacher me-2 text-warning"></i> Teacher Applications</h3>
    <span class="badge bg-warning text-dark fs-6"><?php echo $registrations->num_rows; ?> Total</span>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="bg-light">
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Experience</th>
                    <th>City</th>
                    <th>Qualification</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $registrations->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
                    <td><strong><?php echo $row['full_name']; ?></strong></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo $row['subject']; ?></span></td>
                    <td><?php echo $row['experience']; ?></td>
                    <td><?php echo $row['city']; ?></td>
                    <td><?php echo $row['qualification']; ?></td>
                    <td>
                        <?php 
                        $badge = ['pending'=>'bg-secondary','reviewed'=>'bg-primary','approved'=>'bg-success','rejected'=>'bg-danger'];
                        $b = $badge[$row['status']] ?? 'bg-secondary';
                        ?>
                        <span class="badge <?php echo $b; ?>"><?php echo ucfirst($row['status']); ?></span>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Action</button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item text-primary" href="teacher_registrations.php?id=<?php echo $row['id']; ?>&status_update=reviewed">Mark Reviewed</a></li>
                                <li><a class="dropdown-item text-success" href="teacher_registrations.php?id=<?php echo $row['id']; ?>&status_update=approved">Approve</a></li>
                                <li><a class="dropdown-item text-danger" href="teacher_registrations.php?id=<?php echo $row['id']; ?>&status_update=rejected">Reject</a></li>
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
