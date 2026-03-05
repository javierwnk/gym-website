<?php 
    session_start();
    include_once('./php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

    $logoutStatus = $_GET['logout'];
    if($logoutStatus == 'logout'){
        $_SESSION['email'] = NULL;
        $_SESSION['password'] = NULL;
        $_SESSION['role'] = NULL;
        $_SESSION['userid'] = NULL;
        $_SESSION['validate'] = NULL;
        session_destroy();
        session_regenerate_id();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerbank GYM | Home</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <header>
        <div class="logo">
            <a href="index.php">
                <h1>Powerbank Gym</h1>
                <img src="./images/logo.png" alt="Powerbank Gym Logo">
            </a>
        </div>

        <nav>
           <?php 
                navigation('index');
           ?>
        </nav>
    </header>

    <main>
        <div class="hero">
            <h2>Fit Fitness into Your Busy Schedule</h2>
            <a href="./pages/contact-us.php" class="primaryBtn">Join Now!</a>
        </div>

        <div class="benefits">
            <div class="benefitContent">
                <img src="./images/mdi_clock.jpg" alt="Clock Icon">
                <h3>Quick & Efficient Workouts</h3>
                <p>Designed for busy schedules.</p>
                <p class="smaller">Get a full-body workout in as little as 20 minutes.</p>
            </div>

            <div class="benefitContent">
                <img src="./images/carbon_checkmark-filled.jpg" alt="Checkmark Icon">
                <h3>Flexible Schedule</h3>
                <p>Fit workouts in your day, any day.</p>
                <p class="smaller">Classes offered throughout the day to fit your busy schedule.</p>
            </div>

            <div class="benefitContent">
                <img src="./images/material-symbols_trophy.jpg" alt="Trophy image">
                <h3>Real Results</h3>
                <p>Achieve your fitness goals with experts</p>
                <p class="smaller">Get personalized guidance to reach your fitness goals faster.</p>
            </div>
        </div>

        <div class="equipmentGrid">
            <a class="weight" href="./pages/weight-and-bars.php">
                <h2><span class="black">WEIGHT</span><br>AND BARS</h2>
            </a>
            <a class="strength" href="./pages/strengh-machines.php">
                <h2><span class="white">STRENGTH</span> MACHINES</h2>
            </a>
            <a class="conditioning" href="./pages/conditioning.php">
                <h2><span class="white">CONDITIONING</span></h2>
            </a>
            <a class="cardio" href="./pages/cardio.php">
                <h2>CARDIO</h2>
            </a>
        </div>

        <div class="schedule">
            <div class="scheduleContent">
                <img src="./images/mdi_calendar.jpg" alt="Calendar icon">
                <h2><span class="black">FIND THE PERFECT CLASS</span><br>FOR YOUR SCHEDULE.</h2>
            </div>
            <p>Yoga • Zumba • Pilates  | Strength Training • Cardio Kickboxing • Barre | HIIT • Spin • Core & Stretch</p>
            <a href="./pages/timetables.php">View Our Full Class Schedule</a>
        </div>
    </main>

    <footer>
        <div class="logoSection">
            <div class="logoFooter">
                <img src="./images/logo.png" alt="Powerbank Gym Logo">
            </div>
            <div class="socialMedia">
                <p>Follow Us on:</p>
                <a href="#"><img src="./images/instagram.png" alt="Instagram Logo"></a>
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
                <li><a href="./pages/about-us.php">About Us</a></li>
                <li><a href="./pages/equipment.php">Equipment</a></li>
                <li><a href="./pages/timetables.php">Timetables</a></li>
            </ul>
            <ul>
                <li style="visibility: hidden;"><b>Sitemap</b></li>
                <li><a href="./pages/contact-us.php">Contact Us</a></li>
                <li><a href="./pages/login.php">Members Login</a></li>
                <li><a href="./pages/terms-and-conditions.php">Terms and Conditions</a></li>
            </ul>
        </div>
    </footer>
    <div class="copyright">
        <p>Copyright Claudio Javier Wensko</p>
    </div>
</body>

</html>