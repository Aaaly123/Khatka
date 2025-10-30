<?php
// Start the session
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginScreen.html");
    exit;
}

// Import the database configuration
include('db_config.php');

// Handle the form submission to add a host
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_host'])) {
    $host_name = $_POST['host_name'];
    $host_email = $_POST['host_email'];
    $host_password = $_POST['host_password'];
    $host_cnic = $_POST['host_cnic'];
    $host_room_no = $_POST['host_room_no'];
    $admin_id = $_SESSION['admin_id'];

    // Fetch the project ID associated with the admin
    $stmt = $conn->prepare("SELECT project_id FROM Admin WHERE admin_id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($project_id);
    $stmt->fetch();
    $stmt->close();

    // Insert the new host into the Host table
    $stmt = $conn->prepare("INSERT INTO Host (host_name, host_email, host_password, host_cnic, host_room_no, project_id, admin_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $host_name, $host_email, $host_password, $host_cnic, $host_room_no, $project_id, $admin_id);
    $stmt->execute();
    $stmt->close();
}

// Handle the deletion of a host
if (isset($_GET['delete_host_id'])) {
    $host_id = $_GET['delete_host_id'];
    $stmt = $conn->prepare("DELETE FROM Host WHERE host_id = ?");
    $stmt->bind_param("i", $host_id);
    $stmt->execute();
    $stmt->close();
}

// Handle the deletion of a visitor request
if (isset($_GET['delete_request_id'])) {
    $request_id = $_GET['delete_request_id'];
    $stmt = $conn->prepare("DELETE FROM VisitorRequest WHERE request_id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Management System - Khatka</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./styles/mainPage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- FontAwesome -->
</head>

<body>



    <div class="page1">

        <div class="left">
            <div class="company-name">
                Khatka <span class="copyRight">&copy</span>
            </div>
            <div class="hero-text">
                <h2>Welcome, <span class="colorChange">Admin!</span></h2>
            </div>
            <div class="small-text">
                Khatka is a modern visitor management system that simplifies check-ins, making them fast, secure,
                and
                completely digital for a seamless experience.
            </div>
        </div>


        <div class="right">
            <!-- Add any content for the right div here if needed -->
            <div class="content" id="content">
            
            <div class="content-header"><h2>Existing Hosts</h2>
                <table>
                    <tr>
                        <th>Host Name</th>
                        <th>Email</th>
                        <th>Room No</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    // Fetch the existing hosts for this admin
                    $admin_id = $_SESSION['admin_id'];
                    $stmt = $conn->prepare("SELECT host_id, host_name, host_email, host_room_no FROM Host WHERE admin_id = ?");
                    $stmt->bind_param("i", $admin_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                    <td>{$row['host_name']}</td>
                    <td>{$row['host_email']}</td>
                    <td>{$row['host_room_no']}</td>
                    <td><a href='admin_dashboard.php?delete_host_id={$row['host_id']}'>Delete</a></td>
                  </tr>";
                    }

                    $stmt->close();
                    ?>
                </table></div>




            </div>
        </div>
    </div>




    <div class="page1">
        <div class="right">
                <div class="signup-container container">
                <h2>Add New Host</h2>
                    <form method="POST" action="admin_dashboard.php">
                        <label for="host_name">Host Name:</label>
                        <input type="text" id="host_name" name="host_name" required>

                        <label for="host_email">Host Email:</label>
                        <input type="email" id="host_email" name="host_email" required>

                        <label for="host_password">Host Password:</label>
                        <input type="password" id="host_password" name="host_password" required>

                        <label for="host_cnic">Host CNIC:</label>
                        <input type="text" id="host_cnic" name="host_cnic" required>

                        <label for="host_room_no">Host Room No:</label>
                        <input type="text" id="host_room_no" name="host_room_no" required>

                        <button type="submit" name="add_host">Add Host</button>
                    </form>
                </div>
        </div>
        <div class="left">
            <div class="content" id="content">
            <h2>Visitor Requests</h2>
                <table>
                    <tr>
                        <th>Visitor Name</th>
                        <th>Host Room No</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    // Fetch the visitor requests for hosts under the same admin
                    $stmt = $conn->prepare("
            SELECT Visitor.visitor_id, Visitor.visitor_name, Visitor.host_room_no, Visitor.request_status
            FROM Visitor
            INNER JOIN Host ON Visitor.host_room_no = Host.host_room_no
            WHERE Host.admin_id = ?
        ");
                    $stmt->bind_param("i", $admin_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                    <td>{$row['visitor_name']}</td>
                    <td>{$row['host_room_no']}</td>
                    <td>{$row['request_status']}</td>
                    <td><a href='admin_dashboard.php?delete_visitor_id={$row['visitor_id']}'>Delete</a></td>
                  </tr>";
                    }

                    $stmt->close();
                    $conn->close();
                    ?>
                </table>
            </div>
            <!-- Logout Button -->
            <div class="logout">
                        <a href="logout_host.php" class="logout-button">Logout</a>
                </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-container">

            <div class="footer-section">
                <h1>Khatka</h1>
                <p>Effortless Check-ins, Streamlined Access.</p>
            </div>


            <div class="footer-section author">
                <h3>Made by Aliyan Ahmed with <span class="authorLove">♡</span></h3>

            </div>



            <div class="footer-section">
                <h3>Connect with us</h3>
                <div class="social-icons">
                    <a href="https://www.linkedin.com/in/aliyan-ahmed-naqvi/"><img src="./public/images/linkedin.png"
                            alt="LinkedIn"></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 Khatka</p>
            <p><a href="#">Privacy Policy</a> | <a href="#">Cookie Policy</a></p>
        </div>
    </footer>




    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="script.js"></script>




</body>


</html>