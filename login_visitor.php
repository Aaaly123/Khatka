<?php
// login_visitor.php
include('db_config.php');

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect login data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if the email exists in the VisitorInfo table
    $sql = "SELECT * FROM VisitorInfo WHERE visitor_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_password = $row['visitor_password'];

        // Verify password
        if (password_verify($password, $stored_password)) {
            $_SESSION['visitor_id'] = $row['visitor_id']; // Store visitor_id in session
            header("Location: dashboard_visitor.php"); // Redirect to dashboard
            exit();
        } else {
            echo "Invalid Password!";
        }
    } else {
        echo "No account found with that email!";
    }
}
?>

<!-- login_visitor.html -->
<!-- <form method="POST" action="login_visitor.php">
    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Enter your password" required>
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="signup_visitor.php">Sign Up</a></p> -->



<!-- html -->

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
            Spend Time <span class="colorChange">Visiting</span>,<br> Not <span
                    class="colorChange">Waiting!</span>
            </div>
            <div class="small-text">
                Khatka is a modern visitor management system that simplifies check-ins, making them fast, secure, and
                completely digital for a seamless experience.
            </div>

        </div>
        
        <div class="right">
            <!-- Add any content for the right div here if needed -->

            <div class="content" id="content">
                <h2>Visitor Login</h2>

                <div class="right">
            <!-- Add any content for the right div here if needed -->
            <div class="signup-container">
        <!-- <h2>Login</h2> -->
        <form method="POST" action="login_visitor.php">
    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Enter your password" required>
    <button type="submit">Login</button>
</form>


        <p class="link">Don't have an account? <a href="signup_visitor.php">Sign Up</a></p>
        <button onclick="window.location.href='mainPage.html'" type="button" class="back-button">Go Back to Home Page</button>
    </div>

                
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