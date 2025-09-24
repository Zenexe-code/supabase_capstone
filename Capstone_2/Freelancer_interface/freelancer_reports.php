<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Freelancer/Salon Owner') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_report'])) {
    $report_type = $conn->real_escape_string($_POST['report_type']);
    $description = $conn->real_escape_string($_POST['description']);
    $reported_user_id = $_POST['reported_user_id'] ?? 'NULL';

    $sql_report = "INSERT INTO reports (reporter_id, reported_user_id, report_type, description) VALUES ('$freelancer_id', $reported_user_id, '$report_type', '$description')";
    
    if ($conn->query($sql_report) === TRUE) {
        $message = "Your report has been submitted. We will look into it shortly.";
    } else {
        $error = "Error submitting report: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Issues</title>
    <link rel="stylesheet" href="../css/Freport_style.css">
</head>
<body>
    <div class="container">
        <a href="freelancer_dashboard.php"><button>Back to Dashboard</button></a>
        <h2>Report an Issue</h2>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p style='color:green;'>$message</p>"; } ?>
        
        <hr>
        <form action="freelancer_reports.php" method="post">
            <label for="report_type">Report Type:</label>
            <select name="report_type" required>
                <option value="" disabled selected>Select an issue type</option>
                <option value="Bug">Bug Report</option>
                <option value="User">Report User</option>
            </select>
            
            <label for="description">Description:</label>
            <textarea name="description" rows="4" placeholder="Describe the issue in detail..." required></textarea>
            
            <button type="submit" name="submit_report">Submit Report</button>
        </form>
    </div>
</body>
</html>