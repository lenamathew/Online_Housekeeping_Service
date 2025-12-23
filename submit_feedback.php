<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die('Unauthorized access');
}

$customer_id = $_SESSION['user_id'];
$rating = $_POST['rating'];
$review = $_POST['review'];

$conn = new mysqli('localhost', 'root', '', 'project_work');

// Insert feedback
$sql = "INSERT INTO feedback (customer_id, rating, review) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('iis', $customer_id, $rating, $review);

if ($stmt->execute()) {
    echo '<script>alert("Feedback submitted successfully!"); window.location.href = "feedback.php";</script>';
} else {
    echo '<script>alert("Error submitting feedback."); window.location.href = "feedback.php";</script>';
}

$conn->close();
?>

