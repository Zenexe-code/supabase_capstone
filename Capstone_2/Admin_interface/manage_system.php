<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$reports = [];

// Handle report status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_report_status'])) {
    $report_id = $conn->real_escape_string($_POST['report_id']);
    $new_status = $conn->real_escape_string($_POST['status']);
    
    $sql_update_report = "UPDATE reports SET status = '$new_status' WHERE id = '$report_id'";
    $conn->query($sql_update_report);
}

// Retrieve all reports
$sql_reports = "SELECT r.*, reporter.email AS reporter_email, reported.email AS reported_email 
                FROM reports r
                JOIN users reporter ON r.reporter_id = reporter.id
                LEFT JOIN users reported ON r.reported_user_id = reported.id
                ORDER BY r.created_at DESC";
$result_reports = $conn->query($sql_reports);
if ($result_reports->num_rows > 0) {
    while ($row = $result_reports->fetch_assoc()) {
        $reports[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports</title>
    <link rel="stylesheet" href="">
    <style>
        .container { max-width: 900px; margin: 20px auto; padding: 20px; }
        .report-item {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .report-item .status-select { margin-left: 10px; }
        .report-status-pending { color: orange; }
        .report-status-in-progress { color: blue; }
        .report-status-resolved { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>System Reports</h2>
        
        <hr>
        <h3>User Reports</h3>
        <?php if (!empty($reports)): ?>
            <?php foreach ($reports as $report): ?>
                <div class="report-item">
                    <p><strong>Report ID:</strong> <?php echo htmlspecialchars($report['id']); ?></p>
                    <p><strong>Reporter:</strong> <?php echo htmlspecialchars($report['reporter_email']); ?></p>
                    <p><strong>Report Type:</strong> <?php echo htmlspecialchars($report['report_type']); ?></p>
                    <?php if ($report['reported_email']): ?>
                        <p><strong>Reported User:</strong> <?php echo htmlspecialchars($report['reported_email']); ?></p>
                    <?php endif; ?>
                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                    <p>
                        <strong>Status:</strong> 
                        <span class="report-status-<?php echo str_replace(' ', '-', strtolower($report['status'])); ?>">
                            <?php echo htmlspecialchars($report['status']); ?>
                        </span>
                        
                        <form action="manage_system.php" method="post" style="display:inline-block;">
                            <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                            <select name="status" class="status-select" onchange="this.form.submit()">
                                <option value="Pending" <?php if ($report['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="In Progress" <?php if ($report['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                <option value="Resolved" <?php if ($report['status'] == 'Resolved') echo 'selected'; ?>>Resolved</option>
                            </select>
                            <input type="hidden" name="update_report_status" value="1">
                        </form>
                    </p>
                    <small>Submitted on: <?php echo date('F j, Y, g:i a', strtotime($report['created_at'])); ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No new reports have been submitted.</p>
        <?php endif; ?>
    </div>
</body>
</html>