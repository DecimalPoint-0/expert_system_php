<?php
session_start();
include 'config.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_diseases.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing disease
$stmt = $conn->prepare("SELECT * FROM diseases WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$disease = $stmt->get_result()->fetch_assoc();

if (!$disease) {
    header("Location: view_diseases.php");
    exit();
}

// Update record on form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['disease_name'];
    $symptoms = $_POST['symptoms'];
    $first_aid = $_POST['first_aid'];

    $update = $conn->prepare("UPDATE diseases SET disease_name=?, symptoms=?, first_aid=? WHERE id=?");
    $update->bind_param("sssi", $name, $symptoms, $first_aid, $id);

    if ($update->execute()) {
        $_SESSION['success'] = "Disease updated successfully!";
        header("Location: view_diseases.php");
        exit();
    } else {
        $error = "Error updating disease. Try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Disease - Expert System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fb;
            margin: 0;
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
        .sidebar h2 {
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
        .sidebar a:hover, .sidebar a.active {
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
        <h2>Doctor Panel</h2>
        <a href="doctor_dashboard.php" class="active">🏠 Dashboard</a>
        <a href="doctor_add_disease.php">➕ Add Disease</a>
        <a href="view_diseases.php">📋 View Diseases</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2 class="mb-4">✏️ Edit Disease</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Disease Name</label>
                    <input type="text" name="disease_name" class="form-control" value="<?= htmlspecialchars($disease['disease_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Symptoms</label>
                    <textarea name="symptoms" class="form-control" rows="4" required><?= htmlspecialchars($disease['symptoms']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">First Aid</label>
                    <textarea name="first_aid" class="form-control" rows="4" required><?= htmlspecialchars($disease['first_aid']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-submit">💾 Update</button>
                <a href="view_diseases.php" class="btn btn-secondary">⬅️ Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>
