<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$analytics = [
    'total_users' => 0,
    'total_appointments' => 0,
    'pending_appointments' => 0,
    'total_reports' => 0,
    'pending_reports' => 0
];


$sql_users = "SELECT COUNT(*) AS count FROM users";
$result_users = $conn->query($sql_users);
$analytics['total_users'] = $result_users->fetch_assoc()['count'];

$sql_appointments = "SELECT COUNT(*) AS count FROM appointments";
$result_appointments = $conn->query($sql_appointments);
$analytics['total_appointments'] = $result_appointments->fetch_assoc()['count'];

$sql_pending = "SELECT COUNT(*) AS count FROM appointments WHERE status = 'Pending'";
$result_pending = $conn->query($sql_pending);
$analytics['pending_appointments'] = $result_pending->fetch_assoc()['count'];

$sql_reports = "SELECT COUNT(*) AS count FROM reports";
$result_reports = $conn->query($sql_reports);
$analytics['total_reports'] = $result_reports->fetch_assoc()['count'];

$sql_pending_reports = "SELECT COUNT(*) AS count FROM reports WHERE status = 'Pending'";
$result_pending_reports = $conn->query($sql_pending_reports);
$analytics['pending_reports'] = $result_pending_reports->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #c9c9c9ff;
            margin: 0;
            padding: 0;
            
        }
        .dashboard-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .action-buttons button {
            flex-grow: 1;
        }
        .btn-manage-users { background-color: #007bff; }
        .btn-manage-reports { background-color: #28a745; }
        .btn-manage-profile { background-color: #ffc107; }
        .btn-logout { background-color: #dc3545; }

        .analytics-card {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
        }
        .card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .card h4 { margin-top: 0; }
        .card p { font-size: 1.5em; font-weight: bold; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, Admin!</h2>
        <p>This is the admin control panel. Use the links below to manage the system.</p>
        
        <div class="action-buttons">
            <a href="manage_users.php"><button class="btn-manage-users">Manage Users</button></a>
             <a href="manage_system.php"><button class="btn-manage-reports">Manage System & Reports</button></a>
            <a href="manage_profile_admin.php"><button class="btn-manage-profile">Manage My Profile</button></a>
            <a href="../logout.php"><button class="btn-logout">Logout</button></a>
        </div>

        <hr>
        
        <h3>System Overview</h3>
        <div class="analytics-card">
            <div class="card">
                <h4>Total Users</h4>
                <p><?php echo $analytics['total_users']; ?></p>
            </div>
            <div class="card">
                <h4>Total Appointments</h4>
                <p><?php echo $analytics['total_appointments']; ?></p>
            </div>
            <div class="card">
                <h4>Pending Appointments</h4>
                <p><?php echo $analytics['pending_appointments']; ?></p>
            </div>
             <div class="card">
                <h4>Total Reports</h4>
                <p><?php echo $analytics['total_reports']; ?></p>
            </div>
            <div class="card">
                <h4>Pending Reports</h4>
                <p><?php echo $analytics['pending_reports']; ?></p>
            </div>
        </div>
        
    </div>
</body>
</html>