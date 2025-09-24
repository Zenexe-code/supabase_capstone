<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$admin_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Retrieve current admin information
$sql_admin = "SELECT email FROM users WHERE id = '$admin_id'";
$result_admin = $conn->query($sql_admin);
$admin_info = $result_admin->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle 'Edit Information'
    if (isset($_POST['edit_profile'])) {
        $new_email = $conn->real_escape_string($_POST['email']);
        
        if (!empty($new_email)) {
            $sql_update = "UPDATE users SET email = '$new_email' WHERE id = '$admin_id'";
            if ($conn->query($sql_update) === TRUE) {
                $message = "Profile updated successfully!";
                $admin_info['email'] = $new_email;
            } else {
                $error = "Error updating profile: " . $conn->error;
            }
        } else {
            $error = "Email cannot be empty.";
        }
    }
    
    // Handle 'Delete Profile' - this is a high-risk action
    if (isset($_POST['delete_profile'])) {
        // As a safeguard, we will not allow the last admin account to be deleted.
        // A more complex system might require another admin to approve deletion.
        $sql_check_admins = "SELECT COUNT(*) as count FROM users WHERE role = 'Admin'";
        $result_check_admins = $conn->query($sql_check_admins);
        $admin_count = $result_check_admins->fetch_assoc()['count'];
        
        if ($admin_count <= 1) {
            $error = "Cannot delete the last remaining admin account.";
        } else {
            // Delete the admin's profile and log them out
            $sql_delete_admin = "DELETE FROM users WHERE id = '$admin_id'";
            if ($conn->query($sql_delete_admin) === TRUE) {
                session_destroy();
                header("Location: login.php");
                exit();
            } else {
                $error = "Error deleting profile: " . $conn->error;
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
    <title>Manage Admin Profile</title>
    <link rel="stylesheet" href="">
    <style>
        .container { max-width: 600px; margin: 20px auto; padding: 20px; }
        .form-section { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .danger-zone { background-color: #fdd; border-color: #f55; }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>Manage My Profile</h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>

        <div class="form-section">
            <h3>Edit Admin Information</h3>
            <form action="manage_profile_admin.php" method="post">
                <label for="email">Email Address:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($admin_info['email']); ?>" required>
                <button type="submit" name="edit_profile">Save Changes</button>
            </form>
        </div>
        
        <hr>

        <div class="form-section danger-zone">
            <h3>Delete Admin Account</h3>
            <p><strong>Warning:</strong> Deleting an admin account is a permanent action.</p>
            <form action="manage_profile_admin.php" method="post" onsubmit="return confirm('Are you sure you want to permanently delete your admin account?');">
                <button type="submit" name="delete_profile" style="background-color: #dc3545;">Delete My Account</button>
            </form>
        </div>
    </div>
</body>
</html>