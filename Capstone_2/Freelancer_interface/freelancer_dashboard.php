<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Freelancer/Salon Owner') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer/Salon Owner Dashboard</title>
    <link rel="stylesheet" href="../css/FDashboard_style.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, Freelancer/Salon Owner!</h2>
        <p>This is your personalized dashboard.</p>
        
        <div class="action-buttons">
            <a href="manage_appointments.php"><button>Manage Appointments</button></a>
            <a href="manage_profile_freelancer.php"><button>Manage My Profile</button></a>
            <a href="freelancer_history_rating.php"><button>History & Reviews</button></a>
            <a href="freelancer_reports.php"><button>Report Issues</button></a>
            <a href="../logout.php"><button class="logout-button">Logout</button></a>
        </div>
        
        <hr>
    </div>
</body>
</html>