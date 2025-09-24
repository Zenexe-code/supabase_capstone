<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$customer_id = $_SESSION['user_id'];
$appointments = [];

// Retrieve appointment history
$sql_history = "SELECT 
                    a.appointment_date, 
                    a.appointment_time, 
                    a.status,
                    sf.name AS salon_name,
                    s.service_name
                FROM appointments a
                JOIN salon_freelancers sf ON a.salon_freelancer_id = sf.id
                JOIN services s ON a.service_id = s.id
                WHERE a.customer_id = '$customer_id'
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result_history = $conn->query($sql_history);
if ($result_history->num_rows > 0) {
    while($row = $result_history->fetch_assoc()) {
        $appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment History</title>
    <link rel="stylesheet" href="../css/CHistory_style.css">
    <style>
        .container { max-width: 800px; margin: 20px auto; padding: 20px; }
        .history-list { list-style: none; padding: 0; }
        .history-list li { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; border-radius: 8px; }
        .history-list strong { display: inline-block; width: 150px; }
        .status-pending { color: orange; }
        .status-accepted { color: green; }
        .status-declined { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>My Appointment History</h2>
            <a href="customer_dashboard.php" class="back-button">Back to Dashboard</a>
        </div>
        
        <?php if (!empty($appointments)): ?>
            <ul class="history-list">
                <?php foreach ($appointments as $appointment): ?>
                    <li class="history-list-item">
                        <p><strong>Salon/Freelancer:</strong> <?php echo htmlspecialchars($appointment['salon_name']); ?></p>
                        <p><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_name']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></p>
                        <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></p>
                        <p>
                            <strong>Status:</strong> 
                            <span class="status-<?php echo strtolower($appointment['status']); ?>">
                                <?php echo htmlspecialchars($appointment['status']); ?>
                            </span>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>You have no past appointment history.</p>
        <?php endif; ?>
    </div>
</body>
</html>
</html>