<?php
session_start();
include 'config.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch counts
$user_count = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$disease_count = $conn->query("SELECT COUNT(*) AS total FROM diseases")->fetch_assoc()['total'];

// Fetch recent diseases
$recent_diseases = $conn->query("SELECT * FROM diseases ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Expert System</title>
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
        .summary-card {
            background: #fff;
            padding: 20px;
            border-left: 6px solid #0d6efd;
        }
        .summary-title {
            font-size: 14px;
            font-weight: bold;
            color: #555;
        }
        .summary-value {
            font-size: 28px;
            font-weight: bold;
            color: #0d6efd;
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
        <h2 class="mb-4">Dashboard Overview</h2>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-title">Total Users</div>
                    <div class="summary-value"><?= $user_count; ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-title">Total Diseases</div>
                    <div class="summary-value"><?= $disease_count; ?></div>
                </div>
            </div>
        </div>

        <!-- Recent Diseases -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Recently Added Diseases</h5>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Disease</th>
                                <th>Symptoms</th>
                                <th>Date Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_diseases->num_rows > 0): ?>
                                <?php while($row = $recent_diseases->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td><strong><?= htmlspecialchars($row['disease_name']); ?></strong></td>
                                        <td><?= substr(htmlspecialchars($row['symptoms']), 0, 50) . '...'; ?></td>
                                        <!-- <td></td> -->
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">No recent diseases found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
