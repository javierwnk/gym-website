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
    <title>Powerbank GYM | Timetables</title>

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
            <h2>Timetables</h2>
            <div>
                <p>Find the perfect class to fit your fitness goals and schedule!</p>
                <p>This timetable displays our weekly class schedule. </p>
                <p><b>Class Categories:</b></p>
                <ul>
                    <li>Mind & Body: Yoga • Pilates • Core & Stretch </li>
                    <li>Cardio Burn: Zumba • Cardio Kickboxing • Spin | HIIT</li>
                    <li>Strength & Conditioning: Strength Training • Barre</li>
                </ul>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Instructor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php displayClasses($dbConnect,NULL,NULL) ?>
                </tbody>
            </table>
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