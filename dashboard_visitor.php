<?php
// Start session
session_start();
require 'db_config.php';

// Check if the visitor is logged in
if (!isset($_SESSION['visitor_id'])) {
    header("Location: login_visitor.php");
    exit();
}

// Get visitor ID from session
$visitor_id = $_SESSION['visitor_id'];

// Fetch existing projects for the dropdown
$sql_projects = "SELECT project_id, project_name FROM Project";
$result_projects = $conn->query($sql_projects);

// Handle new request submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_request'])) {
    $visitor_name = $_POST['visitor_name'];
    $visitor_contact = $_POST['visitor_contact'];
    $visitor_cnic = $_POST['visitor_cnic'];
    $project_id = $_POST['project_id'];
    $host_room_no = $_POST['host_room_no'];
    $request_status = 'Pending'; // Initial status

    // Insert new request into Visitor table
    $sql_insert_request = "INSERT INTO Visitor (visitor_id, visitor_name, visitor_contact, visitor_cnic, project_id, host_room_no, request_status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_insert_request);
    $stmt->bind_param("isssisi", $visitor_id, $visitor_name, $visitor_contact, $visitor_cnic, $project_id, $host_room_no, $request_status);
    if ($stmt->execute()) {
        echo "Request submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Fetch previous requests for this visitor, join with Project table to get project name
$sql_requests = "
    SELECT Visitor.visitor_name, Visitor.visitor_contact, Visitor.visitor_cnic, 
           Visitor.host_room_no, Visitor.request_status, Project.project_name 
    FROM Visitor 
    JOIN Project ON Visitor.project_id = Project.project_id 
    WHERE Visitor.visitor_id = ?";
$stmt_requests = $conn->prepare($sql_requests);
$stmt_requests->bind_param("i", $visitor_id);
$stmt_requests->execute();
$result_requests = $stmt_requests->get_result();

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
                <h2>Welcome, <span class="colorChange">Visitor!</span></h2>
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

                <div class="content-header">
                    <h2>Submit a New Request</h2>
                    <form method="POST" action="dashboard_visitor.php">
                        <label for="visitor_name">Name:</label>
                        <input type="text" name="visitor_name" id="visitor_name" required><br>

                        <label for="visitor_contact">Contact Number:</label>
                        <input type="text" name="visitor_contact" id="visitor_contact" required><br>

                        <label for="visitor_cnic">CNIC:</label>
                        <input type="text" name="visitor_cnic" id="visitor_cnic" required><br>

                        <label for="project_id">Project:</label>
                        <select name="project_id" id="project_id" required>
                            <?php while ($row = $result_projects->fetch_assoc()): ?>
                                <option value="<?php echo $row['project_id']; ?>"><?php echo $row['project_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select><br>

                        <label for="host_room_no">Host Room Number:</label>
                        <input type="text" name="host_room_no" id="host_room_no" required><br>

                        <button type="submit" name="submit_request">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>







    <div class="page">
        <div class="right page">
        <h2 class="VisitorDash2">Your Previous Requests</h2>
            <div class="visitor-requests">
        
    <table class="content" id="content" border="1">
        <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>CNIC</th>
            <th>Project</th>
            <th>Host Room</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result_requests->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['visitor_name']; ?></td>
                <td><?php echo $row['visitor_contact']; ?></td>
                <td><?php echo $row['visitor_cnic']; ?></td>
                <td><?php echo $row['project_name']; ?></td> <!-- Display project name here -->
                <td><?php echo $row['host_room_no']; ?></td>
                <td><?php echo $row['request_status']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
     
            </div>
            <!-- Logout Button -->
            <div class="logoutVisitor">
                <a href="logout_visitor.php" style="text-decoration: none;">
                    <button class="logoutVisitor-button">Logout</button>
                </a>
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
<?php
$conn->close();
?>