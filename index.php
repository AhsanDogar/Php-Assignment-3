<?php
include 'config/db.php';
include 'includes/header.php';

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

echo "<h2>Product List</h2>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='product-card'>";
        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
        echo "<p>" . nl2br(htmlspecialchars($row['description'])) . "</p>";
        echo "<p>Price: $" . htmlspecialchars($row['price']) . "</p>";
        echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "' width='150' /><br />";

        if (isset($_SESSION['username'])) {
            echo "<a href='update.php?id=" . $row['id'] . "'>Edit</a> | ";
            echo "<a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a>";
        }
        echo "</div>";
    }
} else {
    echo "<p>No products found.</p>";
}

include 'includes/footer.php';
