<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$message = '';
$error = '';
$users = [];

// Handle user deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user'])) {
    $user_id_to_delete = $conn->real_escape_string($_POST['user_id']);
    
    // Prevent the admin from deleting their own account
    if ($user_id_to_delete == $_SESSION['user_id']) {
        $error = "You cannot delete your own account from here.";
    } else {
        // Start a transaction to ensure all related data is deleted
        $conn->begin_transaction();
        try {
            // Delete related data first
            $sql_delete_reviews = "DELETE FROM reviews WHERE customer_id = '$user_id_to_delete'";
            $conn->query($sql_delete_reviews);

            $sql_delete_reports = "DELETE FROM reports WHERE reporter_id = '$user_id_to_delete' OR reported_user_id = '$user_id_to_delete'";
            $conn->query($sql_delete_reports);
            
            // Special handling for freelancer accounts
            $sql_get_salon_id = "SELECT id FROM salon_freelancers WHERE user_id = '$user_id_to_delete'";
            $result_get_salon_id = $conn->query($sql_get_salon_id);
            if ($result_get_salon_id->num_rows > 0) {
                $salon_freelancer_id = $result_get_salon_id->fetch_assoc()['id'];
                
                $sql_delete_services = "DELETE FROM services WHERE salon_freelancer_id = '$salon_freelancer_id'";
                $conn->query($sql_delete_services);

                $sql_delete_appointments = "DELETE FROM appointments WHERE salon_freelancer_id = '$salon_freelancer_id'";
                $conn->query($sql_delete_appointments);

                $sql_delete_salon = "DELETE FROM salon_freelancers WHERE id = '$salon_freelancer_id'";
                $conn->query($sql_delete_salon);
            }
            
            // Delete the appointments where the user is a customer
            $sql_delete_customer_appointments = "DELETE FROM appointments WHERE customer_id = '$user_id_to_delete'";
            $conn->query($sql_delete_customer_appointments);

            // Finally, delete the user account
            $sql_delete_user = "DELETE FROM users WHERE id = '$user_id_to_delete'";
            if ($conn->query($sql_delete_user) === FALSE) {
                throw new Exception("User deletion failed.");
            }
            
            $conn->commit();
            $message = "User and all related data have been successfully deleted.";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Transaction failed: " . $e->getMessage();
        }
    }
}

// Retrieve all users from the database
$sql_users = "SELECT id, email, role FROM users ORDER BY role, email";
$result_users = $conn->query($sql_users);
if ($result_users->num_rows > 0) {
    while($row = $result_users->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="">
    <style>
        .container { max-width: 900px; margin: 20px auto; padding: 20px; }
        .user-list { list-style: none; padding: 0; }
        .user-item { 
            border: 1px solid #ccc; 
            padding: 15px; 
            margin-bottom: 10px; 
            border-radius: 8px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .user-info { flex-grow: 1; }
        .user-actions form { display: inline-block; }
        .user-actions button { margin-left: 5px; }
        .btn-modify { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>Manage Users</h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>
        
        <?php if (!empty($users)): ?>
            <ul class="user-list">
                <?php foreach ($users as $user): ?>
                    <li class="user-item">
                        <div class="user-info">
                            <p><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
                        </div>
                        <div class="user-actions">
                            <a href="modify_user.php?id=<?php echo $user['id']; ?>">
                                <button class="btn-modify">Modify User</button>
                            </a>
                            <form action="manage_users.php" method="post" onsubmit="return confirm('Are you sure you want to delete this user? All their data will be lost.');">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user" class="btn-delete">Delete User</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No users found in the database.</p>
        <?php endif; ?>
    </div>
</body>
</html>