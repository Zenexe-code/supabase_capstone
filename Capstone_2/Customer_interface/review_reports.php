<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$salon_id = $_GET['id'] ?? null;
$customer_id = $_SESSION['user_id'];
$salon_details = null;
$reviews = [];
$message = '';
$error = '';

if (!$salon_id) {
    // If no salon is selected, they should go back to the dashboard.
    header("Location: customer_dashboard.php");
    exit();
}

// Fetch salon details for display
$sql_salon = "SELECT * FROM salon_freelancers WHERE id = $salon_id";
$result_salon = $conn->query($sql_salon);
if ($result_salon->num_rows > 0) {
    $salon_details = $result_salon->fetch_assoc();
} else {
    $error = "Salon not found.";
    header("Location: customer_dashboard.php");
    exit();
}

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $rating = $conn->real_escape_string($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);
    
    $sql_review = "INSERT INTO reviews (salon_freelancer_id, customer_id, rating, comment) VALUES ('$salon_id', '$customer_id', '$rating', '$comment')";
    
    if ($conn->query($sql_review) === TRUE) {
        $message = "Your review has been submitted successfully!";
    } else {
        $error = "Error submitting review: " . $conn->error;
    }
}

// Handle report submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_report'])) {
    $report_type = $conn->real_escape_string($_POST['report_type']);
    $description = $conn->real_escape_string($_POST['description']);
    $reported_user_id = $_POST['reported_user_id'] ?? 'NULL'; // Default to NULL for bug reports

    $sql_report = "INSERT INTO reports (reporter_id, reported_user_id, report_type, description) VALUES ('$customer_id', $reported_user_id, '$report_type', '$description')";
    
    if ($conn->query($sql_report) === TRUE) {
        $message = "Your report has been submitted. We will look into it shortly.";
    } else {
        $error = "Error submitting report: " . $conn->error;
    }
}

// Fetch existing reviews for display
$sql_get_reviews = "SELECT r.*, u.email FROM reviews r JOIN users u ON r.customer_id = u.id WHERE r.salon_freelancer_id = $salon_id ORDER BY r.created_at DESC";
$result_get_reviews = $conn->query($sql_get_reviews);
if ($result_get_reviews->num_rows > 0) {
    while($row = $result_get_reviews->fetch_assoc()) {
        $reviews[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($salon_details['name']); ?> - Reviews & Reports</title>
    <link rel="stylesheet" href="../css/CReviews_style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Reviews & Reports for <?php echo htmlspecialchars($salon_details['name']); ?></h2>
            <a href="customer_dashboard.php" class="back-button">Back to Dashboard</a>
        </div>
        
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <?php if (!empty($message)) { echo "<p class='message'>$message</p>"; } ?>

        <hr>

        <div class="review-form">
            <h3>Leave a Review</h3>
            <form action="review_reports.php?id=<?php echo $salon_id; ?>" method="post">
                <label for="rating">Rating (1-5):</label>
                <input type="number" name="rating" min="1" max="5" required>
                
                <label for="comment">Comment:</label>
                <textarea name="comment" rows="4" placeholder="Share your experience..." required></textarea>
                
                <button type="submit" name="submit_review">Submit Review</button>
            </form>
        </div>
        
        <hr>

        <h3>All Reviews</h3>
        <div class="reviews-section">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <p><strong>From:</strong> <?php echo htmlspecialchars($review['email']); ?></p>
                        <p><strong>Rating:</strong> 
                            <span class="rating-stars"><?php echo str_repeat('★', $review['rating']); ?></span>
                        </p>
                        <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                        <small>Posted on: <?php echo date('F j, Y', strtotime($review['created_at'])); ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No reviews have been submitted yet for this salon.</p>
            <?php endif; ?>
        </div>

        <hr>

        <div class="report-form">
            <h3>Report an Issue</h3>
            <form action="review_reports.php?id=<?php echo $salon_id; ?>" method="post">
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
    </div>
</body>
</html>
