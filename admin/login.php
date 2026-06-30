<?php
session_start();
require_once '../config/db.php';

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // Simple MD5 hash

    $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($query);

    if($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['admin_auth'] = true;
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_user'] = $row['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Yoogam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #4e54c8, #8f94fb); min-height: 100vh; display: flex; align-items: center; }
        .login-wrapper { width: 100%; max-width: 420px; margin: auto; padding: 20px; }
        .login-card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.2); }
        .card-header { background: linear-gradient(135deg, #1a1a2e, #4e54c8); color: white; text-align: center; padding: 35px 30px; }
        .card-header h3 { font-size: 28px; font-weight: 800; letter-spacing: 2px; margin: 0 0 5px; }
        .card-header p { color: rgba(255,255,255,0.8); margin: 0; }
        .card-body { padding: 35px; }
        .form-label { font-weight: 600; color: #333; }
        .form-control { border-radius: 10px; padding: 12px 15px; border: 2px solid #eee; transition: 0.3s; }
        .form-control:focus { border-color: #4e54c8; box-shadow: 0 0 0 0.2rem rgba(78,84,200,0.15); }
        .btn-login { background: linear-gradient(135deg, #4e54c8, #8f94fb); border: none; padding: 13px; border-radius: 10px; font-weight: 700; font-size: 16px; letter-spacing: 0.5px; }
        .btn-login:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="card-header">
                <h3>YOOGAM</h3>
                <p>Admin Portal</p>
            </div>
            <div class="card-body">
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-login btn-primary w-100">Login to Dashboard</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
