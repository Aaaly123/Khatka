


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
            <span class="colorChange">Admins</span>,<br> Say Goodbye to <span
            class="colorChange">Chaos</span><br>and Hello to <span
            class="colorChange">Control!</span> 

            </div>
            <div class="small-text">
                Khatka is a modern visitor management system that simplifies check-ins, making them fast, secure, and
                completely digital for a seamless experience.
            </div>

        </div>
        
        <div class="right">
            <!-- Add any content for the right div here if needed -->

            <div class="content" id="content">
                <h2>Admin Login</h2>

                <div class="right">
            <!-- Add any content for the right div here if needed -->
            <div class="signup-container">
        <!-- <h2>Login</h2> -->
        <?php
    if (isset($_GET['error']) && $_GET['error'] == 'invalid') {
        echo '<p style="color: red;">Invalid email or password. Please try again.</p>';
    }
    ?>
        <form id="loginForm" method="POST" action="login_admin.php">
        <!-- Admin Email -->
        <label for="admin_name_login">Admin Email:</label>
        <input type="email" id="admin_name_login" name="admin_name_login" required>

        <!-- Admin Password -->
        <label for="admin_pass_login">Password:</label>
        <input type="password" id="admin_pass_login" name="admin_pass_login" required>

        <!-- Submit Button -->
        <button type="submit">Login</button>
    </form>


        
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