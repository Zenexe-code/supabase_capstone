<?php
include 'includes/db_connect.php';
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (empty($email) || empty($password) || empty($role)) {
        $error = 'All fields are required.';
    } else {
        // Check if email already exists
        $sql = "SELECT id FROM users WHERE email = '$email'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $error = 'Email already registered.';
        } else {
            // Insert new user into the database
            $sql = "INSERT INTO users (email, password, role) VALUES ('$email', '$password', '$role')";
            if ($conn->query($sql) === TRUE) {
                $_SESSION['message'] = "Registration successful! Please log in.";
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/Reg&Log_style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Register</h2>
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form action="register.php" method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="" disabled selected>Select Role</option>
                <option value="Customer">Customer</option>
                <option value="Freelancer/Salon Owner">Freelancer/Salon Owner</option>
            </select>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>