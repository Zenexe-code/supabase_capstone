<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$customer_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Retrieve current user information
$sql_user = "SELECT email FROM users WHERE id = '$customer_id'";
$result_user = $conn->query($sql_user);
$user_info = $result_user->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle 'Edit Information'
    if (isset($_POST['edit_profile'])) {
        $new_email = $conn->real_escape_string($_POST['email']);
        
        // Basic validation and update
        if (!empty($new_email)) {
            $sql_update = "UPDATE users SET email = '$new_email' WHERE id = '$customer_id'";
            if ($conn->query($sql_update) === TRUE) {
                $message = "Profile updated successfully!";
                // Refresh user info after update
                $user_info['email'] = $new_email;
            } else {
                $error = "Error updating profile: " . $conn->error;
            }
        } else {
            $error = "Email cannot be empty.";
        }
    }
    
    // Handle 'Delete Profile'
    if (isset($_POST['delete_profile'])) {
        // First, delete any related appointments
        $sql_delete_appointments = "DELETE FROM appointments WHERE customer_id = '$customer_id'";
        $conn->query($sql_delete_appointments); // We won't halt if this fails, just log it.
        
        // Next, delete any related reviews
        $sql_delete_reviews = "DELETE FROM reviews WHERE customer_id = '$customer_id'";
        $conn->query($sql_delete_reviews);
        
        // Finally, delete the user account
        $sql_delete_user = "DELETE FROM users WHERE id = '$customer_id'";
        if ($conn->query($sql_delete_user) === TRUE) {
            // Log out the user and redirect
            session_destroy();
            header("Location: login.php");
            exit();
        } else {
            $error = "Error deleting profile: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../css/CProfile_style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Manage My Profile</h2>
            <a href="customer_dashboard.php" class="back-button">Back to Dashboard</a>
        </div>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p class='message'>$message</p>"; } ?>

        <div class="form-section">
            <h3>Edit Information</h3>
            <form action="customer_profile.php" method="post">
                <label for="email">Email Address:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user_info['email']); ?>" required>
                <button type="submit" name="edit_profile" class="save-button">Save Changes</button>
            </form>
        </div>

        <hr>
        
        <div class="form-section danger-zone">
            <h3>Delete Account</h3>
            <p><strong>Warning:</strong> Deleting your account is a permanent action and cannot be undone.</p>
            <form action="customer_profile.php" method="post" onsubmit="return confirm('Are you sure you want to permanently delete your account?');">
                <button type="submit" name="delete_profile" class="delete-button">Delete My Account</button>
            </form>
        </div>
    </div>
</body>
</html>