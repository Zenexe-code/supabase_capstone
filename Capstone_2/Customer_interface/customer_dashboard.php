<?php
session_start();
// Check if the user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Customer') {
    header("Location: login.php");
    exit();
}

include '../includes/db_connect.php';

$search_results = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $query = $conn->real_escape_string($_POST['query']);
    // SQL query to search for salons/freelancers by name or location
    $sql = "SELECT * FROM salon_freelancers WHERE name LIKE '%$query%' OR location LIKE '%$query%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="../css/CDashboard_style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Customer Dashboard</h1>
            <div class="nav-buttons-container">
                <a href="customer_profile.php" class="nav-button">Edit/Delete Profile</a>
                <a href="customer_history.php" class="nav-button">View Appointment History</a>
                <a href="../logout.php" class="logout-button">Logout</a>
            </div>
        </div>
        <hr>

        <div class="welcome-section">
            <h2>Welcome, Customer!</h2>
            <p>This is your personalized dashboard.</p>
        </div>

        <hr>

        <h3>Search for a Salon or Freelancer</h3>
        <form action="customer_dashboard.php" method="post" class="search-form">
            <input type="text" name="query" placeholder="Search by name or location..." required>
            <button type="submit" name="search">Search</button>
        </form>

        <div class="search-results">
            <?php if (!empty($search_results)): ?>
                <h4>Search Results:</h4>
                <?php foreach ($search_results as $salon): ?>
                    <div class="salon-card">
                        <h3><?php echo htmlspecialchars($salon['name']); ?></h3>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($salon['location']); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($salon['description'])); ?></p>
                        <a href="book_appointment.php?id=<?php echo $salon['id']; ?>">
                            <button class="book-button">View & Book</button>
                        </a>
                        <a href="review_reports.php?id=<?php echo $salon['id']; ?>">
                            <button class="review-button">View Reviews & Report</button>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])): ?>
                <p>No results found for your search.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
