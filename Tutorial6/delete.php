<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php"; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
} else {
    echo "No ID provided!";
}
?>
