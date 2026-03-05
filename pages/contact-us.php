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
    <title>Powerbank GYM | Contact Us</title>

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
            <h2>Contact Us</h2>
            <div class="form">
                <form action="">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="Full Name" required>

                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Email" required>

                    <label for="number">Phone Number</label>
                    <input type="tel" name="number" id="number" placeholder="Phone Number" required>

                    <label for="message">Message</label>
                    <textarea name="message" id="message" rows="8" placeholder="Message" required></textarea>
               
                    <input type="submit" value="Send Message">
                </form>
            </div>
            <div class="contactContent">
                <div class="methods">
                    <img src="../images/phone-black.jpg" alt="Phone Icon">
                    <a href="tel:+610422382952">0422 384 952</a>
                </div>
                <div class="methods">
                    <img src="../images/location-black.jpg" alt="Location Icon">
                    <p>144 Edward St, Brisbane City <br>QLD 4000</p>
                </div>
                <div class="methods">
                    <img src="../images/clock-black.jpg" alt="Clock Icon">
                    <p><b>Staff hours:</b><br>Mon-Sat 7am to 6pm</p>
                </div>
                <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3538.3883769870647!2d153.02680031545114!3d-27.468537482897303!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b915a08645f7c9f%3A0x2c7bbef7c99f1f5a!2s144%20Edward%20St%2C%20Brisbane%20City%20QLD%204000%2C%20Australia!5e0!3m2!1sen!2sus!4v1622537474537!5m2!1sen!2sus"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
            ></iframe>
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