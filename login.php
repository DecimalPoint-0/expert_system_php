<?php
session_start();
include 'config.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        header("Location: index.php");
        exit();
    } else {
        $error = "❌ Invalid email, password, or role.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Expert System - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #e8f5e9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        .login-card h3 {
            color: #00796b;
            text-align: center;
            margin-bottom: 1rem;
        }
        .form-control, .form-select {
            border-radius: 0.75rem;
        }
        .btn-login {
            background-color: #00796b;
            border: none;
            border-radius: 0.75rem;
            color: white;
            padding: 0.6rem;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #004d40;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .logo {
            text-align: center;
            margin-bottom: 1rem;
        }
        .logo img {
            width: 80px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <img src="https://img.icons8.com/fluency/96/medical-doctor.png" alt="Medical Logo">
        </div>
        <h3>Medical Expert System</h3>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">email</label>
                <input type="text" name="email" class="form-control" required placeholder="Enter your email">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter your password">
            </div>
            <div class="mb-3">
                <label class="form-label">Login as</label>
                <select name="role" class="form-select">
                    <option value="doctor">👨‍⚕️ Doctor</option>
                    <!-- <option value="patient">👩‍👦 Patient</option> -->
                </select>
            </div>
            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>
    </div>
</body>
</html>
