<?php
include 'config/db.php';
include 'includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Basic validation
    if (strlen($username) < 3 || strlen($password) < 6) {
        echo "<p>Username must be at least 3 characters and password at least 6 characters.</p>";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<p>Username already exists. Please choose another.</p>";
        } else {
            $stmt->close();

            // Insert new user securely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed_password);

            if ($stmt->execute()) {
                echo "<p>Registration successful. <a href='login.php'>Login here</a></p>";
            } else {
                echo "<p>Error: " . htmlspecialchars($conn->error) . "</p>";
            }
        }
        $stmt->close();
    }
}
?>
<h2>Register</h2>
<form method="POST" novalidate>
    <label>Username:</label><br />
    <input type="text" name="username" minlength="3" required /><br /><br />
    <label>Password:</label><br />
    <input type="password" name="password" minlength="6" required /><br /><br />
    <input type="submit" value="Register" />
</form>
<?php include 'includes/footer.php'; ?>
