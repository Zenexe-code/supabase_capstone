<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$user_id = $_GET['id'] ?? null;
$user_info = null;
$message = '';
$error = '';

if (!$user_id) {
    header("Location: manage_users.php");
    exit();
}

// Retrieve user information for the form
$sql_get_user = "SELECT id, email, role FROM users WHERE id = '$user_id'";
$result_get_user = $conn->query($sql_get_user);
if ($result_get_user->num_rows > 0) {
    $user_info = $result_get_user->fetch_assoc();
} else {
    $error = "User not found.";
}

// Handle modification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $new_email = $conn->real_escape_string($_POST['email']);
    $new_role = $conn->real_escape_string($_POST['role']);
    
    $sql_update = "UPDATE users SET email = '$new_email', role = '$new_role' WHERE id = '$user_id'";
    if ($conn->query($sql_update) === TRUE) {
        $message = "User updated successfully!";
        // Refresh the page to show the updated info
        header("Location: modify_user.php?id=$user_id&message=" . urlencode($message));
        exit();
    } else {
        $error = "Error updating user: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify User</title>
    <link rel="stylesheet" href="">
    <style>
        .container { max-width: 600px; margin: 20px auto; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="manage_users.php"><button>Back to User List</button></a>
        <h2>Modify User: <?php echo htmlspecialchars($user_info['email'] ?? 'N/A'); ?></h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($_GET['message'])) { echo "<p style='color:green;'>" . htmlspecialchars($_GET['message']) . "</p>"; } ?>
        
        <?php if ($user_info): ?>
            <form action="modify_user.php?id=<?php echo $user_id; ?>" method="post">
                <label for="email">Email Address:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user_info['email']); ?>" required>
                
                <label for="role">User Role:</label>
                <select name="role" required>
                    <option value="Customer" <?php if ($user_info['role'] == 'Customer') echo 'selected'; ?>>Customer</option>
                    <option value="Freelancer/Salon Owner" <?php if ($user_info['role'] == 'Freelancer/Salon Owner') echo 'selected'; ?>>Freelancer/Salon Owner</option>
                    <option value="Admin" <?php if ($user_info['role'] == 'Admin') echo 'selected'; ?>>Admin</option>
                </select>
                
                <button type="submit" name="update_user">Update User</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>