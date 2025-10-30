<?php
// signup_visitor.php
include('db_config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect email and password
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // hash password

    // Check if email already exists in VisitorInfo table
    $sql_check_email = "SELECT * FROM VisitorInfo WHERE visitor_email = ?";
    $stmt = $conn->prepare($sql_check_email);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Email already exists. Please use a different email or <a href='login_visitor.php'>Login</a>";
    } else {
        // Insert into VisitorInfo table
        $sql_insert = "INSERT INTO VisitorInfo (visitor_email, visitor_password) VALUES (?, ?)";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();

        echo "Sign Up Successful! Please <a href='login_visitor.php'>Login</a>";
    }
}
?>

<!-- signup_visitor.html -->
<!-- <form method="POST" action="signup_visitor.php">
    <input type="email" name="email" placeholder="Enter your email" required>
    <input type="password" name="password" placeholder="Enter your password" required>
    <button type="submit">Sign Up</button>
</form>
<p>Already have an account? <a href="login_visitor.php">Login</a></p>
<p>
    <button onclick="window.location.href='mainPage.html'" type="button">Go Back to Home Page</button>
</p> -->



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
                Spend Time <span class="colorChange">Visiting</span>,<br> Not <span class="colorChange">Waiting!</span>
            </div>
            <div class="small-text">
                Khatka is a modern visitor management system that simplifies check-ins, making them fast, secure, and
                completely digital for a seamless experience.
            </div>

        </div>

        <div class="right">
            <!-- Add any content for the right div here if needed -->



            <div class="content" id="content">
                <h2>Visitor SignUp</h2>

                <div class="right">
                    <!-- Add any content for the right div here if needed -->
                    <div class="signup-container">
                        <!-- <h2>Sign Up</h2> -->
                        <form method="POST" action="signup_visitor.php">
                            <input type="email" name="email" placeholder="Enter email" required>
                            <input type="password" name="password" placeholder="Enter password" required>
                            <button type="submit">Sign Up</button>
                        </form>
                        <p class="link">Already have an account? <a href="login_visitor.php">Login</a></p>
                        <button onclick="window.location.href='mainPage.html'" type="button" class="back-button">Go Back
                            to Home Page</button>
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