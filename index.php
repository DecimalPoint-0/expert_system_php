<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Medical Expert System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e6f7ff, #f0f9ff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .navbar {
      background: #0d6efd;
    }
    .navbar-brand {
      color: white !important;
      font-weight: bold;
    }
    .hero {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 60px 20px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      color: #0d6efd;
    }
    .hero p {
      font-size: 1.2rem;
      color: #555;
      margin-bottom: 30px;
    }
    .btn-custom {
      border-radius: 30px;
      padding: 12px 30px;
      font-size: 1.1rem;
      margin: 5px;
    }
    .features {
      background: #fff;
      padding: 60px 20px;
      text-align: center;
    }
    .feature-box {
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
      background: #f9f9f9;
      transition: 0.3s;
    }
    .feature-box:hover {
      transform: translateY(-10px);
      background: #eef7ff;
    }
    .diagnosis-section {
      background: #eef7ff;
      padding: 60px 20px;
      text-align: center;
    }
    .diagnosis-section h2 {
      color: #0d6efd;
      font-weight: bold;
    }
    footer {
      background: #0d6efd;
      color: white;
      text-align: center;
      padding: 15px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966489.png" width="35" class="me-2">
        Expert System
      </a>
      <div>
        <a href="login.php" class="btn btn-light btn-sm me-2">Login</a>
        <a href="registration.php" class="btn btn-warning btn-sm">Register</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div>
      <h1> Medical Expert System</h1>
      <p>Your trusted assistant for diagnosing common diseases and providing first aid recommendations.</p>
      <a href="login.php" class="btn btn-primary btn-custom">Login</a>
      <a href="registration.php" class="btn btn-success btn-custom">Get Started</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-box">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="60">
            <h4 class="mt-3">For Doctors</h4>
            <p>Upload and manage disease information, symptoms, and first aid treatments to help patients get the right guidance.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-box">
            <img src="https://cdn-icons-png.flaticon.com/512/4320/4320343.png" width="60">
            <h4 class="mt-3">For Patients</h4>
            <p>Select symptoms and instantly receive diagnosis suggestions and first aid recommendations tailored for children.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-box">
            <img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png" width="60">
            <h4 class="mt-3">Safe & Reliable</h4>
            <p>Built with medical knowledge and modern technology to ensure safe, secure, and reliable recommendations.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Diagnosis Call-to-Action -->
  <section class="diagnosis-section">
    <div class="container">
      <h2>🩺 Start Your Diagnosis</h2>
      <p class="mt-3">Not feeling well? Select your symptoms and let our expert system assist you with possible conditions and first aid recommendations.</p>
      <a href="diagnosis.php" class="btn btn-lg btn-danger btn-custom mt-3">Start Diagnosis</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date("Y"); ?> Medical Expert System | Kogi State Polytechnic</p>
  </footer>
</body>
</html>
