<?php
// Include database connection
include('db_config.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['visitor_id'])) {
    header("Location: login_visitor.php");
    exit();
}

$visitor_id = $_SESSION['visitor_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the new request details
    $host_room_no = $_POST['host_room_no'];
    $project_id = $_POST['project_id'];

    // Insert the new request into the Visitor table
    $sql = "INSERT INTO Visitor (visitor_id, host_room_no, project_id, request_status)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $visitor_id, $host_room_no, $project_id, $status = 'Pending');
    $stmt->execute();

    echo "Request submitted successfully!";
}
?>
