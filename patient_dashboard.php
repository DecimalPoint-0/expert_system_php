<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'patient') {
    header("Location: index.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $symptom = $_POST['symptom'];
    $sql = "SELECT * FROM diseases WHERE symptoms LIKE '%$symptom%'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<h3>Disease: " . $row['disease'] . "</h3>";
            echo "<p>First Aid: " . $row['first_aid'] . "</p>";
        }
    } else {
        echo "No matching diseases found.";
    }
}
?>
<h2>Patient Dashboard</h2>
<form method="POST">
    Enter Symptom: <input type="text" name="symptom" required><br>
    <input type="submit" value="Check Disease">
</form>