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
    <title>Powerbank GYM | Terms and Conditions</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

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
            <h2>TERMS AND CONDITIONS</h2>
            <div>
                <p>Welcome to Powerbank Gym! By accessing our website, you agree to comply with and be bound by the
                    following terms and conditions of use.
                    Please read these terms carefully before using our website.</p>
                <br>
                <p>Acceptance of Terms: By accessing or using the Powerbank Gym website (the "Site"), you agree to be
                    bound by these Terms and Conditions and
                    our Privacy Policy. If you do not agree with any part of these terms, please do not use our website.
                </p>
                <br>
                <p>Use of Website: The content of the pages of this website is for your general information and use
                    only. It is subject to change without notice.
                    We reserve the right to modify or discontinue any aspect of the Site at any time.</p>
                <br>
                <p>Membership and Registration: Certain sections of the website may require you to register or obtain a
                    membership. By providing your information
                    and registering, you agree to provide accurate and complete information about yourself.</p>
                <br>
                <p>User Conduct: You agree to use the website only for lawful purposes and in a manner that does not
                    infringe the rights of, or restrict or inhibit
                    the use and enjoyment of, this site by any third party. Prohibited behavior includes harassing or
                    causing distress or inconvenience to any other
                    user, transmitting obscene or offensive content, or disrupting the normal flow of dialogue within
                    the website.</p>
                <br>
                <p>Intellectual Property: All trademarks reproduced in this website, which are not the property of, or
                    licensed to the operator, are acknowledged
                    on the website. This website contains material which is owned by or licensed to us. This material
                    includes, but is not limited to, the design,
                    layout, look, appearance, and graphics. Reproduction is prohibited other than in accordance with the
                    copyright notice, which forms part of
                    these terms and conditions.</p>
                <br>
                <p>Limitation of Liability: Your use of any information or materials on this website is entirely at your
                    own risk, for which we shall not be liable.
                    It shall be your own responsibility to ensure that any products, services, or information available
                    through this website meet your specific
                    requirements.</p>
                <br>
                <p>Third-Party Links: This website may also include links to other websites. These links are provided
                    for your convenience to provide further
                    information. They do not signify that we endorse the website(s). We have no responsibility for the
                    content of the linked website(s).</p>
                <br>
                <p>Changes to Terms: We reserve the right to update or modify these Terms and Conditions at any time
                    without prior notice. Your use of the
                    website following any such changes constitutes your agreement to follow and be bound by the modified
                    Terms and Conditions.</p>
                <br>
                <p>By using the Powerbank Gym website, you acknowledge that you have read, understood, and agree to be
                    bound by these terms and
                    conditions. If you have any questions or concerns about these terms, please contact us.</p>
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