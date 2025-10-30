<?php
// Start the session
session_start();

// Include database configuration
include('db_config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['visitor_id'], $_POST['request_status'])) {
    $visitor_id = $_POST['visitor_id'];
    $request_status = $_POST['request_status'];

    // Update the status of the visitor request
    $stmt = $conn->prepare("UPDATE Visitor SET request_status = ? WHERE visitor_id = ?");
    $stmt->bind_param("si", $request_status, $visitor_id);
    $stmt->execute();

    // Redirect back to the host dashboard
    header("Location: hostDashboardScreen.php");
    exit();
}

$conn->close();
?>
