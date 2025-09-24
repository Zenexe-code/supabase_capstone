<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$salon_id = $_GET['id'] ?? null;
$salon_details = null;
$services = [];
$message = '';
$error = '';

if ($salon_id) {
    // Retrieve salon details
    $sql_salon = "SELECT * FROM salon_freelancers WHERE id = $salon_id";
    $result_salon = $conn->query($sql_salon);
    if ($result_salon->num_rows > 0) {
        $salon_details = $result_salon->fetch_assoc();
    } else {
        $error = "Salon not found.";
    }

    // Retrieve services for the salon
    $sql_services = "SELECT * FROM services WHERE salon_freelancer_id = $salon_id";
    $result_services = $conn->query($sql_services);
    if ($result_services->num_rows > 0) {
        while($row = $result_services->fetch_assoc()) {
            $services[] = $row;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
    $customer_id = $_SESSION['user_id'];
    $service_id = $conn->real_escape_string($_POST['service_id']);
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $appointment_time = $conn->real_escape_string($_POST['appointment_time']);

    // Insert the new appointment into the database
    $sql_insert = "INSERT INTO appointments (customer_id, salon_freelancer_id, service_id, appointment_date, appointment_time) VALUES ('$customer_id', '$salon_id', '$service_id', '$appointment_date', '$appointment_time')";
    
    if ($conn->query($sql_insert) === TRUE) {
        $message = "Appointment request sent successfully! You will be notified of the confirmation.";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../css/CBook_style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Book an Appointment</h2>
            <a href="customer_dashboard.php" class="back-button">Back to Dashboard</a>
        </div>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p class='message'>$message</p>"; } ?>

        <?php if ($salon_details): ?>
            <div class="salon-details">
                <h3><?php echo htmlspecialchars($salon_details['name']); ?></h3>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($salon_details['location']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($salon_details['description'])); ?></p>
            </div>
            
            <hr>
            
            <div class="service-selection">
                <h4>Available Services:</h4>
                <?php if (!empty($services)): ?>
                    <form action="book_appointment.php?id=<?php echo $salon_id; ?>" method="post" class="booking-form">
                        <ul class="service-list">
                            <?php foreach ($services as $service): ?>
                                <li class="service-item">
                                    <input type="radio" id="service_<?php echo $service['id']; ?>" name="service_id" value="<?php echo $service['id']; ?>" required>
                                    <label for="service_<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['service_name']); ?> - ₱<?php echo htmlspecialchars($service['price']); ?></label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <label for="appointment_date">Select Date:</label>
                        <input type="date" name="appointment_date" required>
                        
                        <label for="appointment_time">Select Time:</label>
                        <input type="time" name="appointment_time" required>
                        
                        <button type="submit" name="book_appointment" class="confirm-button">Confirm Appointment</button>
                    </form>
                <?php else: ?>
                    <p>No services found for this salon.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p>Please select a salon or freelancer from the dashboard.</p>
        <?php endif; ?>
    </div>
</body>
</html>