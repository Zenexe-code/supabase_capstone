<?php
include 'includes/db_connect.php';
session_start();

$error = '';
$message = '';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Basic validation
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        // Check user credentials
        $sql = "SELECT id, role FROM users WHERE email = '$email' AND password = '$password'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_role'] = $row['role'];

            // Redirect based on role
            switch ($row['role']) {
                case 'Customer':
                    header("Location: Customer_interface/customer_dashboard.php");
                    break;
                case 'Freelancer/Salon Owner':
                    header("Location: Freelancer_interface/freelancer_dashboard.php");
                    break;
                case 'Admin':
                    header("Location: Admin_interface/admin_dashboard.php");
                    break;
            }
            exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/Reg&Log_style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Login</h2>
        <?php if (!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form action="login.php" method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>