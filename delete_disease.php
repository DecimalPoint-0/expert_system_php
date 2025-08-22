<?php
session_start();
include 'config.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $disease_id = intval($_GET['id']);

    // Delete query
    $stmt = $conn->prepare("DELETE FROM diseases WHERE id = ?");
    $stmt->bind_param("i", $disease_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Disease deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting disease.";
    }

    $stmt->close();
} else {
    $_SESSION['error_message'] = "Invalid request.";
}

// Redirect back to diseases page
header("Location: view_diseases.php");
exit();
?>
