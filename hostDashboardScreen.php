<?php
// Start the session
session_start();

// Check if the host is logged in
if (!isset($_SESSION['host_id'])) {
    header("Location: hostLogin.html");
    exit();
}

// Include database configuration
include('db_config.php');

// Fetch host details
$host_id = $_SESSION['host_id'];
$host_query = $conn->prepare("SELECT * FROM Host WHERE host_id = ?");
$host_query->bind_param("i", $host_id);
$host_query->execute();
$host_result = $host_query->get_result();
$host_details = $host_result->fetch_assoc();

// Fetch visitor requests associated only with the current host's room number
$request_query = $conn->prepare("
    SELECT * FROM Visitor 
    WHERE host_room_no = ? 
");
$request_query->bind_param("s", $host_details['host_room_no']); // Ensure the room number matches
$request_query->execute();
$request_result = $request_query->get_result();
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
    <h2>Welcome, <span class="colorChange">
    <?php echo htmlspecialchars($host_details['host_name']); ?></h2>
    </span>

    <div class="host-details">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($host_details['host_email']); ?></p>
            <p><strong>Room No:</strong> <?php echo htmlspecialchars($host_details['host_room_no']); ?></p>
        </div>
    
    </div>
    <div class="small-text">
        Khatka is a modern visitor management system that simplifies check-ins, making them fast, secure, and
        completely digital for a seamless experience.
    </div>

</div>

<div class="right">
    <!-- Add any content for the right div here if needed -->

    
    <div class="content" id="content">
        <h2>Visitor Requests</h2>

        <div class="right">
    <!-- Add any content for the right div here if needed -->
    <div class="dashboard-container">
        
        

        <div class="visitor-requests">
            <table>
                <thead>
                    <tr>
                        <th>Visitor Name</th>
                        <th>Visitor CNIC</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $request_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['visitor_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['visitor_cnic']); ?></td>
                        <td><?php echo htmlspecialchars($row['request_status']); ?></td>
                        <td>
                            <form method="POST" action="update_request_status.php">
                                <input type="hidden" name="visitor_id" value="<?php echo $row['visitor_id']; ?>">
                                <select name="request_status" required>
                                    <option value="Pending" <?php if ($row['request_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Allowed" <?php if ($row['request_status'] == 'Allowed') echo 'selected'; ?>>Allowed</option>
                                    <option value="Not Allowed" <?php if ($row['request_status'] == 'Not Allowed') echo 'selected'; ?>>Not Allowed</option>
                                </select>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
    </div>
    
        
    </div>
    <!-- Logout Button -->
    <div class="logout">
            <a href="logout_host.php" class="logout-button">Logout</a>
        </div>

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
              <a href="https://www.linkedin.com/in/aliyan-ahmed-naqvi/"><img src="./public/images/linkedin.png" alt="LinkedIn"></a>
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
// Close the connections
$host_query->close();
$request_query->close();
$conn->close();
?>



