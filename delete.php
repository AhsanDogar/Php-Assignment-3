<?php
include 'config/db.php';
session_start();

if (!isset($_SESSION['username'])) {
    echo "<p>You must be logged in to delete a product.</p>";
    exit();
}

if (!isset($_GET['id'])) {
    echo "<p>Invalid request.</p>";
    exit();
}

$id = intval($_GET['id']);

// Get image file to delete
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($image);
if ($stmt->fetch()) {
    $stmt->close();

    // Delete product from database
    $stmt_del = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt_del->bind_param("i", $id);
    if ($stmt_del->execute()) {
        // Delete image file
        if (file_exists("uploads/" . $image)) {
            unlink("uploads/" . $image);
        }
        $stmt_del->close();
        header("Location: index.php");
        exit();
    } else {
        echo "<p>Error deleting product.</p>";
    }
} else {
    echo "<p>Product not found.</p>";
    $stmt->close();
}
