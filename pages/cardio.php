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
    <title>Powerbank GYM | Cardio</title>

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
        <div class="equipImage">
            <img src="../images/cardio-2.jpeg" alt="Cardio Image">
        </div>
        <div class="equipContent">
            <h2>Cardio</h2>
            <div class="equipBody">
                <p>Experience the ultimate cardio workout with our range of premium cardio machines. Whether you prefer cycling, running, or rowing, we have the equipment you need to get your heart pumping and calories burning.</p>
                <p>Our exercise bikes provide a low-impact option for cardiovascular training, allowing you to pedal your way to improved fitness without putting strain on your joints. With adjustable resistance levels and built-in workout programs, our bikes offer a customizable experience for users of all fitness levels.</p>
                <p>If running is more your style, our treadmills offer a convenient and effective way to get your daily dose of cardio. With features like incline settings, built-in heart rate monitors, and interactive workout programs, our treadmills provide a challenging yet enjoyable experience for runners of all abilities.</p>
                <p>For a full-body workout that targets multiple muscle groups, try our elliptical cross trainers. These machines simulate the motion of running while minimizing impact on your joints, making them ideal for users with joint issues or injuries. With adjustable resistance levels and pre-programmed workouts, our ellipticals offer a versatile and effective cardio option for all fitness enthusiasts.</p>
                <p>Looking to switch up your routine? Our rowing machines and ski trainers provide a unique and challenging cardio workout that engages both upper and lower body muscles. Whether you're rowing on water or skiing down slopes, our machines offer a fun and effective way to improve cardiovascular fitness and build strength.</p>
                <p>With our diverse selection of cardio machines, you can enjoy a variety of workouts to keep your fitness routine fresh and exciting. Explore our range of exercise bikes, treadmills, elliptical cross trainers, rowing machines, and ski trainers today and take your cardio workouts to the next level.</p>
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