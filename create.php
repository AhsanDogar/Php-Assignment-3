<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['username'])) {
    echo "<p>You must be logged in to add a product.</p>";
    include 'includes/footer.php';
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    if (empty($name) || empty($description) || empty($price) || !is_numeric($price)) {
        echo "<p>Please fill all fields correctly.</p>";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        echo "<p>Please upload a valid image.</p>";
    } else {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($image_ext, $allowed_ext)) {
            echo "<p>Only JPG, JPEG, PNG, and GIF files are allowed.</p>";
        } else {
            $new_image_name = uniqid() . '.' . $image_ext;
            $target = "uploads/" . $new_image_name;

            if (move_uploaded_file($image_tmp, $target)) {
                $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssds", $name, $description, $price, $new_image_name);

                if ($stmt->execute()) {
                    echo "<p>Product added successfully!</p>";
                } else {
                    echo "<p>Error: " . htmlspecialchars($conn->error) . "</p>";
                }
                $stmt->close();
            } else {
                echo "<p>Failed to upload image.</p>";
            }
        }
    }
}
?>
<h2>Add Product</h2>
<form method="POST" enctype="multipart/form-data" novalidate>
    <label>Name:</label><br />
    <input type="text" name="name" required /><br /><br />
    <label>Description:</label><br />
    <textarea name="description" required></textarea><br /><br />
    <label>Price:</label><br />
    <input type="number" step="0.01" name="price" required /><br /><br />
    <label>Image:</label><br />
    <input type="file" name="image" accept="image/*" required /><br /><br />
    <input type="submit" value="Add Product" />
</form>
<?php include 'includes/footer.php'; ?>
