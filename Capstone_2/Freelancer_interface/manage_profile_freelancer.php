<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Freelancer/Salon Owner') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$salon_freelancer_details = [];
$services = [];
$message = '';
$error = '';

// Get freelancer's salon_freelancer_id
$sql_salon = "SELECT * FROM salon_freelancers WHERE user_id = '$freelancer_id'";
$result_salon = $conn->query($sql_salon);
$salon_freelancer_details = $result_salon->fetch_assoc();
$salon_freelancer_id = $salon_freelancer_details['id'] ?? null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle Profile Update
    if (isset($_POST['update_profile'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $description = $conn->real_escape_string($_POST['description']);
        $location = $conn->real_escape_string($_POST['location']);

        if ($salon_freelancer_id) {
            $sql_update = "UPDATE salon_freelancers SET name = '$name', description = '$description', location = '$location' WHERE id = '$salon_freelancer_id'";
            if ($conn->query($sql_update) === TRUE) {
                $message = "Profile updated successfully!";
                $salon_freelancer_details['name'] = $name;
                $salon_freelancer_details['description'] = $description;
                $salon_freelancer_details['location'] = $location;
            } else {
                $error = "Error updating profile: " . $conn->error;
            }
        } else {
            // Handle creating a new profile if it doesn't exist
            $sql_insert = "INSERT INTO salon_freelancers (user_id, name, description, location) VALUES ('$freelancer_id', '$name', '$description', '$location')";
            if ($conn->query($sql_insert) === TRUE) {
                $message = "Profile created successfully!";
                $salon_freelancer_id = $conn->insert_id;
                $salon_freelancer_details = ['id' => $salon_freelancer_id, 'name' => $name, 'description' => $description, 'location' => $location];
            } else {
                $error = "Error creating profile: " . $conn->error;
            }
        }
    }
    
    // Handle Service Update/Delete
    if (isset($_POST['add_service'])) {
        $service_name = $conn->real_escape_string($_POST['service_name']);
        $price = $conn->real_escape_string($_POST['price']);
        if ($salon_freelancer_id) {
            $sql_add = "INSERT INTO services (salon_freelancer_id, service_name, price) VALUES ('$salon_freelancer_id', '$service_name', '$price')";
            if ($conn->query($sql_add) === TRUE) {
                $message = "Service added successfully!";
            } else {
                $error = "Error adding service: " . $conn->error;
            }
        }
    }
    if (isset($_POST['delete_service'])) {
        $service_id = $conn->real_escape_string($_POST['service_id']);
        $sql_delete = "DELETE FROM services WHERE id = '$service_id' AND salon_freelancer_id = '$salon_freelancer_id'";
        if ($conn->query($sql_delete) === TRUE) {
            $message = "Service deleted successfully!";
        } else {
            $error = "Error deleting service: " . $conn->error;
        }
    }
}

// Re-fetch services after any POST action
if ($salon_freelancer_id) {
    $sql_services = "SELECT * FROM services WHERE salon_freelancer_id = '$salon_freelancer_id'";
    $result_services = $conn->query($sql_services);
    if ($result_services->num_rows > 0) {
        while ($row = $result_services->fetch_assoc()) {
            $services[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profile</title>
    <link rel="stylesheet" href=" ">
    <style>
        .container { max-width: 800px; margin: 20px auto; padding: 20px; }
        .form-section, .services-section { margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .service-item { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding: 10px 0; }
    </style>
</head>
<body>
<div class="container">
        <a href="freelancer_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>Manage My Profile & Services</h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>

        <div class="form-section">
            <h3>Edit Profile Information</h3>
            <form action="manage_profile_freelancer.php" method="post">
                <label for="name">Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($salon_freelancer_details['name'] ?? ''); ?>" required>
                
                <label for="location">Location:</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($salon_freelancer_details['location'] ?? ''); ?>" required>
                
                <label for="description">Description:</label>
                <textarea name="description" rows="4" required><?php echo htmlspecialchars($salon_freelancer_details['description'] ?? ''); ?></textarea>
                
                <button type="submit" name="update_profile">Save Changes</button>
            </form>
        </div>
        
        <div class="services-section">
            <h3>My Services</h3>
            <?php if ($salon_freelancer_id): ?>
                <?php if (!empty($services)): ?>
                    <ul>
                        <?php foreach ($services as $service): ?>
                            <li class="service-item">
                            <span><?php echo htmlspecialchars($service['service_name']); ?> - ₱<?php echo htmlspecialchars($service['price']); ?></span>
                                <form action="manage_profile_freelancer.php" method="post" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                    <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                    <button type="submit" name="delete_service" style="background-color: #dc3545;">Delete</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>You have not added any services yet.</p>
                <?php endif; ?>
                
                <hr>
                <h4>Add a New Service</h4>
                <form action="manage_profile_freelancer.php" method="post">
                    <label for="service_name">Service Name:</label>
                    <input type="text" name="service_name" required>
                    
                    <label for="price">Price:</label>
                    <input type="number" name="price" step="0.01" required>
                    
                    <button type="submit" name="add_service">Add Service</button>
                </form>
            <?php else: ?>
                <p>Please save your profile information above before adding services.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
