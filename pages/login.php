<?php 
    session_start();
    include_once('../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerbank GYM | Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <div class="logo">
            <a href="../index.php">
                <h1>Powerbank Gym</h1>
                <img src="../images/logo.png" alt="Powerbank Gym Logo">
            </a>
        </div>

        <nav>
            <?php 
                navigation('content');
           ?>
        </nav>
    </header>

    <main>
      
        <div class="login">
            <h2>Login</h2>
            <div class="loginContent">
                <form action="./auth/dashboard.php" method="POST">
                    <label for="email"></label>
                    <input type="email" name="email" id="email" placeholder="Enter your email address">

                    <label for="password"></label>
                    <input type="password" name="password" id="password" placeholder="Enter your password">
                
                    <input type="submit" value="Login">
                    <p>By logging in, you agree to our Terms & Conditions.</p><br>
                </form>
            </div>
        </div>

    </main>

    <footer>
        <div class="logoSection">
            <div class="logoFooter">
                <img src="../images/logo.png" alt="Powerbank Gym Logo">
            </div>
            <div class="socialMedia">
                <p>Follow Us on:</p>
                <a href="#"><img src="../images/instagram.png" alt="Instagram Logo"></a>
            </div>
        </div>

        <div class="address">
            <p><b>144 Edward St </b><br>Brisbane City <br>QLD 4000</p>
        </div>

        <div class="hours">
            <p><b>Staff hours: </b><br>Mon-Sat 7am to 6pm</p>
            <a href="tel:+610422384952"><b>0422 384 952</b></a>
        </div>

        <div class="sitemap">
            <ul>
                <li><b>Sitemap</b></li>
                <li><a href="./about-us.php">About Us</a></li>
                <li><a href="./equipment.php">Equipment</a></li>
                <li><a href="./timetables.php">Timetables</a></li>
            </ul>
            <ul>
                <li style="visibility: hidden;"><b>Sitemap</b></li>
                <li><a href="./contact-us.php">Contact Us</a></li>
                <li><a href="./login.php">Members Login</a></li>
                <li><a href="./terms-and-conditions.php">Terms and Conditions</a></li>
            </ul>
        </div>
    </footer>
    <div class="copyright">
        <p>Copyright Claudio Javier Wensko</p>
    </div>
</body>

</html>