<?php
session_start();
include 'config.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM diseases ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Diseases - Expert System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fb;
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
        .btn-action {
            border-radius: 25px;
            padding: 5px 15px;
            margin-right: 5px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Doctor Panel</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="doctor_add_disease.php">➕ Add Disease</a>
        <a href="view_diseases.php" class="active">📋 View Diseases</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2 class="mb-4">All Diseases</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Disease</th>
                        <th>Symptoms</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><strong><?= htmlspecialchars($row['disease_name']); ?></strong></td>
                                <td><?= $row['symptoms'] ?? ''; ?></td>
                                <td>
                                    <!-- View Button triggers modal -->
                                    <button 
                                        class="btn btn-sm btn-info btn-action" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewDisease<?= $row['id']; ?>">
                                        👁 View
                                    </button>
                                    <a href="edit_disease.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete_disease.php?id=<?= $row['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this disease?');" 
                                       class="btn btn-sm btn-danger btn-action">🗑 Delete</a>
                                </td>
                            </tr>

                            <!-- Modal for Viewing Disease -->
                            <div class="modal fade" id="viewDisease<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Disease Details - <?= htmlspecialchars($row['disease_name']); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Disease Name:</strong> <?= htmlspecialchars($row['disease_name']); ?></p>
                                            <p><strong>Symptoms:</strong><br><?= nl2br(htmlspecialchars($row['symptoms'])); ?></p>
                                            <p><strong>First Aid:</strong><br><?= nl2br(htmlspecialchars($row['first_aid'])); ?></p>
                                            <p><strong>Date Added:</strong> <?= $row['created_at'] ?? ''; ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">No diseases found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
