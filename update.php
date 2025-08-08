<?php
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['username'])) {
    echo "<p>You must be logged in to update a product.</p>";
    include 'includes/footer.php';
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    echo "<p>Product not found.</p>";
    include 'includes/footer.php';
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    if (empty($name) || empty($description) || empty($price) || !is_numeric($price)) {
        echo "<p>Please fill all fields correctly.</p>";
    } else {
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
            $image = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($image_ext, $allowed_ext)) {
                echo "<p>Only JPG, JPEG, PNG, and GIF files are allowed.</p>";
                include 'includes/footer.php';
                exit();
            } else {
                $new_image_name = uniqid() . '.' . $image_ext;
                $target = "uploads/" . $new_image_name;

                if (move_uploaded_file($image_tmp, $target)) {
                    // Delete old image file if exists
                    if (file_exists("uploads/" . $product['image'])) {
                        unlink("uploads/" . $product['image']);
                    }
                    $product['image'] = $new_image_name;
                } else {
                    echo "<p>Failed to upload new image.</p>";
                    include 'includes/footer.php';
                    exit();
                }
            }
        }

        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $name, $description, $price, $product['image'], $id);

        if ($stmt->execute()) {
            echo "<p>Product updated successfully!</p>";
            // Refresh product data after update
            $product['name'] = $name;
            $product['description'] = $description;
            $product['price'] = $price;
        } else {
            echo "<p>Error: " . htmlspecialchars($conn->error) . "</p>";
        }
        $stmt->close();
    }
}
?>
<h2>Edit Product</h2>
<form method="POST" enctype="multipart/form-data" novalidate>
    <label>Name:</label><br />
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required /><br /><br />
    <label>Description:</label><br />
    <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea><br /><br />
    <label>Price:</label><br />
    <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required /><br /><br />
    <label>Image: (leave blank to keep current)</label><br />
    <input type="file" name="image" accept="image/*" /><br />
    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Current Image" width="150" /><br /><br />
    <input type="submit" value="Update Product" />
</form>
<?php include 'includes/footer.php'; ?>
