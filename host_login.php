<?php
// Start the session
session_start();

// Include database configuration
include('db_config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_id = $_POST['project_id'];
    $host_email = $_POST['host_email_login'];
    $host_password = $_POST['host_password_login'];

    // Prepare and execute query to verify host credentials
    $stmt = $conn->prepare("SELECT host_id FROM Host WHERE project_id = ? AND host_email = ? AND host_password = ?");
    $stmt->bind_param("iss", $project_id, $host_email, $host_password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Credentials are correct
        $stmt->bind_result($host_id);
        $stmt->fetch();
        $_SESSION['host_id'] = $host_id;

        // Redirect to the host dashboard
        header("Location: hostDashboardScreen.php");
        exit();
    } else {
        // Invalid credentials
        echo "Invalid email or password.";
    }

    $stmt->close();
}

$conn->close();
?>
