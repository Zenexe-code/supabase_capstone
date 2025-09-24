<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Freelancer/Salon Owner') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$salon_freelancer_id = null;
$appointments = [];
$reviews = [];
$error = '';

$sql_salon = "SELECT id FROM salon_freelancers WHERE user_id = '$freelancer_id'";
$result_salon = $conn->query($sql_salon);
$salon_freelancer_details = $result_salon->fetch_assoc();
$salon_freelancer_id = $salon_freelancer_details['id'] ?? null;

if (!$salon_freelancer_id) {
    $error = "You do not have a profile set up yet. Please create one to view history and ratings.";
} else {
    // Retrieve all appointments (including Accepted and Declined)
    $sql_appointments = "SELECT 
                            a.appointment_date, 
                            a.appointment_time, 
                            a.status,
                            u.email AS customer_email,
                            s.service_name
                        FROM appointments a
                        JOIN users u ON a.customer_id = u.id
                        JOIN services s ON a.service_id = s.id
                        WHERE a.salon_freelancer_id = '$salon_freelancer_id'
                        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    
    $result_appointments = $conn->query($sql_appointments);
    if ($result_appointments->num_rows > 0) {
        while($row = $result_appointments->fetch_assoc()) {
            $appointments[] = $row;
        }
    }

    // Retrieve reviews and ratings
    $sql_reviews = "SELECT r.*, u.email AS customer_email FROM reviews r JOIN users u ON r.customer_id = u.id WHERE r.salon_freelancer_id = '$salon_freelancer_id' ORDER BY r.created_at DESC";
    $result_reviews = $conn->query($sql_reviews);
    if ($result_reviews->num_rows > 0) {
        while($row = $result_reviews->fetch_assoc()) {
            $reviews[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History & Reviews</title>
    <link rel="stylesheet" href="../css/Fhistory_style.css">
</head>
<body>
    <div class="container">
        <a href="freelancer_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>Appointment History & Reviews</h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        
        <hr>
        <h3>Appointment History</h3>
        <?php if (!empty($appointments)): ?>
            <ul class="history-list">
                <?php foreach ($appointments as $appointment): ?>
                    <li class="list-item">
                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($appointment['customer_email']); ?></p>
                        <p><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_name']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></p>
                        <p><strong>Status:</strong> 
                            <span class="status-<?php echo strtolower($appointment['status']); ?>">
                                <?php echo htmlspecialchars($appointment['status']); ?>
                            </span>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>You have no appointments yet.</p>
        <?php endif; ?>

        <hr>
        <h3>Customer Reviews</h3>
        <?php if (!empty($reviews)): ?>
            <ul class="reviews-list">
                <?php foreach ($reviews as $review): ?>
                    <li class="list-item">
                        <p><strong>From:</strong> <?php echo htmlspecialchars($review['customer_email']); ?></p>
                        <p><strong>Rating:</strong> <span class="rating-stars"><?php echo str_repeat('★', $review['rating']); ?></span></p>
                        <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                        <small>Posted on: <?php echo date('F j, Y', strtotime($review['created_at'])); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>You have not received any reviews yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>