<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Freelancer/Salon Owner') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$pending_appointments = [];
$message = '';
$error = '';

// Get the salon_freelancer_id for the logged-in user
$sql_get_salon_id = "SELECT id FROM salon_freelancers WHERE user_id = '$freelancer_id'";
$result_get_salon_id = $conn->query($sql_get_salon_id);
$salon_freelancer_details = $result_get_salon_id->fetch_assoc();
$salon_freelancer_id = $salon_freelancer_details['id'] ?? null;

if (!$salon_freelancer_id) {
    // This handles the case where a freelancer account doesn't have an associated salon entry yet.
    // We should prompt them to create one.
    $error = "Please complete your profile details first.";
} else {
    // Handle appointment actions (Accept/Decline)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $appointment_id = $conn->real_escape_string($_POST['appointment_id']);
        $new_status = $conn->real_escape_string($_POST['action'] == 'accept' ? 'Accepted' : 'Declined');
        
        $sql_update_status = "UPDATE appointments SET status = '$new_status' WHERE id = '$appointment_id' AND salon_freelancer_id = '$salon_freelancer_id'";
        
        if ($conn->query($sql_update_status) === TRUE) {
            $message = "Appointment successfully " . strtolower($new_status) . ".";
        } else {
            $error = "Error updating appointment status: " . $conn->error;
        }
    }
    
    // Retrieve pending appointments for the current freelancer
    $sql_appointments = "SELECT 
                            a.id,
                            a.appointment_date, 
                            a.appointment_time, 
                            u.email AS customer_email,
                            s.service_name
                        FROM appointments a
                        JOIN users u ON a.customer_id = u.id
                        JOIN services s ON a.service_id = s.id
                        WHERE a.salon_freelancer_id = '$salon_freelancer_id' AND a.status = 'Pending'
                        ORDER BY a.appointment_date, a.appointment_time";
                        
    $result_appointments = $conn->query($sql_appointments);
    if ($result_appointments->num_rows > 0) {
        while($row = $result_appointments->fetch_assoc()) {
            $pending_appointments[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="../css/FAppointment.css">
</head>
<body>
    <div class="container">
        <a href="freelancer_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>Manage Pending Appointments</h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>
        
        <?php if (!empty($pending_appointments)): ?>
            <?php foreach ($pending_appointments as $appointment): ?>
                <div class="appointment-card">
                    <div class="appointment-details">
                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($appointment['customer_email']); ?></p>
                        <p><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_name']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></p>
                        <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></p>
                    </div>
                    <div class="appointment-actions">
                        <form action="manage_appointments.php" method="post" style="display:inline;">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                            <input type="hidden" name="action" value="accept">
                            <button type="submit" class="btn-accept">Accept</button>
                        </form>
                        <form action="manage_appointments.php" method="post" style="display:inline;">
                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                            <input type="hidden" name="action" value="decline">
                            <button type="submit" class="btn-decline">Decline</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You have no pending appointments.</p>
        <?php endif; ?>
    </div>
</body>
</html>1