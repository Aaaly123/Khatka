<?php
// Import the database configuration
include('db_config.php');

// Start the session
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the submitted form data
    $admin_email = $_POST['admin_name_login'];
    $admin_password = $_POST['admin_pass_login'];

    // Prepare and bind the statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT admin_id FROM Admin WHERE admin_email = ? AND admin_password = ?");
    $stmt->bind_param("ss", $admin_email, $admin_password);

    // Execute the statement
    $stmt->execute();

    // Store the result
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Fetch the result
        $stmt->bind_result($admin_id);
        $stmt->fetch();

        // Set session variables
        $_SESSION['admin_id'] = $admin_id;
        $_SESSION['admin_email'] = $admin_email;

        // Redirect to the admin dashboard or another page
        header("Location: admin_dashboard.php");
        exit;
    } else {
        // If login fails, redirect back to the login screen with an error
        header("Location: loginScreen.php?error=invalid");
        exit;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
