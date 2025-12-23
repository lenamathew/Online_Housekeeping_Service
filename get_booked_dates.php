<?php
// Example connection to your database
$conn = mysqli_connect('localhost', 'root', '', 'project_work');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to fetch booked dates
$sql = "SELECT DISTINCT DATE(Date) AS booked_date FROM ordering";
$result = mysqli_query($conn, $sql);

$bookedDates = [];
while ($row = mysqli_fetch_assoc($result)) {
    $bookedDates[] = $row['booked_date']; // Add each booked date to the array
}

// Send booked dates as a JSON response
echo json_encode($bookedDates);

mysqli_close($conn);
?>
