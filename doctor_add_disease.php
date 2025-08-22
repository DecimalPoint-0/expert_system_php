<?php
session_start();
include 'config.php';

if ($_SESSION['role'] != 'doctor') {
    header("Location: index.php");
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $disease = $_POST['disease'];
    $category = $_POST['category'];
    $causes = $_POST['causes'];
    $symptoms = $_POST['symptoms'];
    $prevention = $_POST['prevention'];
    $treatment = $_POST['treatment'];
    $first_aid = $_POST['first_aid'];
    $severity = $_POST['severity'];

    $sql = "INSERT INTO diseases (disease_name, category, causes, symptoms, prevention, treatment, first_aid, severity) 
            VALUES ('$disease', '$category', '$causes', '$symptoms', '$prevention', '$treatment', '$first_aid', '$severity')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success'>✅ Disease added successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctor Dashboard - Expert System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
    }
    .sidebar {
      width: 250px;
      height: 100vh;
      background: #0d6efd;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
    }
    .sidebar h4 {
      text-align: center;
      margin-bottom: 30px;
    }
    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: white;
      text-decoration: none;
      margin-bottom: 10px;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background: #0b5ed7;
      border-radius: 8px;
    }
    .content {
      margin-left: 250px;
      padding: 40px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
    }
    .btn-submit {
      background: #0d6efd;
      color: #fff;
      border-radius: 25px;
      padding: 10px 20px;
    }
    .btn-submit:hover {
      background: #0b5ed7;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>👨‍⚕️ Doctor Panel</h4>
    <a href="doctor_dashboard.php" class="active">🏠 Dashboard</a>
    <a href="doctor_add_disease.php">➕ Add Disease</a>
    <a href="view_diseases.php">📋 View Diseases</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <!-- Main Content -->
  <div class="content">
    <div class="card p-4">
      <h3 class="text-primary mb-3">Add Disease Information</h3>
      <?php echo $message; ?>
      <form method="POST">
        
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Disease Name</label>
            <input type="text" name="disease" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
              <option value="Infectious">Infectious</option>
              <option value="Non-Infectious">Non-Infectious</option>
              <option value="Genetic">Genetic</option>
              <option value="Chronic">Chronic</option>
              <option value="Others">Others</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Causes</label>
          <textarea name="causes" class="form-control" rows="2" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Symptoms <small class="text-muted">(comma separated)</small></label>
          <textarea name="symptoms" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Prevention</label>
          <textarea name="prevention" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Treatment</label>
          <textarea name="treatment" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">First Aid</label>
          <textarea name="first_aid" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Severity</label>
          <select name="severity" class="form-select" required>
            <option value="Mild">Mild</option>
            <option value="Moderate">Moderate</option>
            <option value="Severe">Severe</option>
            <option value="Critical">Critical</option>
          </select>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-submit">💾 Save Disease</button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
