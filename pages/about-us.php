<?php 
    session_start();
    include_once('../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerbank GYM | About Us</title>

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
        <div class="pagesContent">
            <h2>About Us</h2>
            <div>
                <p>POWERBANK Gym wasn't born overnight. It started with a simple idea: to create a fitness community where everyone feels welcome and empowered 
                    to reach their goals. Since then, we've grown into a thriving community of passionate individuals who support and motivate each other on their 
                    fitness journeys.</p>
            </div>

            <div class="mission">
                <h3>Our Mission</h3>
                <p>We believe that fitness is a journey, not a destination. Our mission is to provide a welcoming and inclusive environment 
                    where everyone, regardless of experience or background, feels comfortable pursuing a healthier lifestyle. We strive to:</p>
                <ul>
                    <li>Make fitness accessible: We offer a variety of classes, equipment, and membership options to fit your needs and budget.</li>
                    <li>Empower your goals: Our certified trainers provide personalized guidance and support to help you achieve your fitness aspirations.</li>
                    <li>Cultivate a supportive community: We foster a positive and encouraging atmosphere where you can connect with like-minded individuals.</li>
                </ul>
            </div>

            <div class="values">
                <h3>Our Values</h3>
                <p>These core values guide everything we do at POWERBANK Gym:</p>
                <ul>
                    <li>Inclusivity: We celebrate diversity and believe everyone deserves to feel welcome and valued.</li>
                    <li>Integrity: We conduct ourselves with honesty and transparency in all aspects of our business.</li>
                    <li>Excellence: We strive to continually improve our facilities, services, and staff expertise.</li>
                    <li>Passion: We're passionate about fitness and helping others unlock their full potential.</li>
                    <li>Fun: We believe that fitness should be enjoyable! We offer a variety of engaging classes and activities to keep you motivated.</li>
                </ul>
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
                <li><a href="./about-us">About Us</a></li>
                <li><a href="./equipment">Equipment</a></li>
                <li><a href="./timetables">Timetables</a></li>
            </ul>
            <ul>
                <li style="visibility: hidden;"><b>Sitemap</b></li>
                <li><a href="./contact-us">Contact Us</a></li>
                <li><a href="./login">Members Login</a></li>
                <li><a href="./terms-and-conditions">Terms and Conditions</a></li>
            </ul>
        </div>
    </footer>
    <div class="copyright">
        <p>Copyright Claudio Javier Wensko</p>
    </div>
</body>

</html>