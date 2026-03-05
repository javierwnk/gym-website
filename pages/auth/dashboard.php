<?php
session_start();
include_once ('../../php/functions.php');
$dbConnect = dbLink();
if ($dbConnect) {
    echo '<!-- Connection established -->';
}

// Validate email and password
$email = $_POST['email'];
$pwd = encrypt($_POST['password'],$_POST['email']);
$validation = validateUser($dbConnect, $email, $pwd);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerbank GYM | Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="../../css/style.css">
</head>

<?php
if ($validation || $_SESSION['validate'] == 'validated') {
    echo '<body>';
} else {
    echo '<body onload="bounce()">';
}
?>
<header>
    <div class="logo">
        <a href="../../index.php">
            <h1>Powerbank Gym</h1>
            <img src="../../images/logo.png" alt="Powerbank Gym Logo">
        </a>
    </div>

    <nav>

        <?php
        navigation('dashboard');
        ?>

    </nav>
</header>

<main>

    <div class="submenu">
        <?php
        dashboardNavigation('1')
            ?>
    </div>

    <div class="dashboardContent">
        <div>
            <h2 class="dashboardTitle">Dashboard</h2>
        </div>
        <div>

            <?php
            if ($_SESSION['role'] == 3) {
                echo '<p>The POWERBANK Gym dashboard is your one-stop shop for managing your fitness journey. Here, you\'ll
        find everything you need to stay organized, motivated, and on track to reach your goals.</p>
    <br>
    <p><b>Key Features:</b></p>
    <ul>
        <li><b>Routines:</b> Easily view and track your personalized workout routines. Access exercise
            descriptions, sets, reps, and rest periods – all in one place.</li>
        <li><b>Classes:</b> See your upcoming class schedule, including booked sessions and studio
            locations. Never miss a beat with convenient reminders.</li>
        <li><b>Profile:</b> Manage your personal information, update fitness goals, and track progress.</li>
    </ul>';
            } else {
                echo '<p>The POWERBANK Gym Staff & Admin Dashboard is your central hub for managing all aspects of the gym\'s operations. Here, you\'ll find the tools and resources to ensure a smooth-running operation and exceptional member experience. Access to some features might be different depending on the level of management.</p>

            <h2>Key Features:</h2>
            
            <h3>Member Management:</h3>
            <ul>
                <li>View comprehensive member profiles, including contact information, membership details, and progress reports.</li>
                <li>Easily update member profiles and add notes for personalized interactions.</li>
            </ul>

            <h3>Workout Creation:</h3>
            <ul>
                <li>Design and build customized workout routines, complete with exercise descriptions, sets, reps, and rest periods.</li>
                <li>Offer a variety of routines to cater to diverse member goals and experience levels.</li>
            </ul>

            <h3>Class Management:</h3>
            <ul>
                <li>Create new class schedules, including details like time, instructor, and capacity.</li>
                <li>Manage bookings and waitlists for classes.</li>
                <li>Monitor class attendance and track trends for effective planning.</li>
            </ul>';
            }
            ?>

        </div>
    </div>
</main>

<footer>
    <div class="logoSection">
        <div class="logoFooter">
            <img src="../../images/logo.png" alt="Powerbank Gym Logo">
        </div>
        <div class="socialMedia">
            <p>Follow Us on:</p>
            <a href="#"><img src="../../images/instagram.png" alt="Instagram Logo"></a>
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
            <li><a href="../about-us.php">About Us</a></li>
            <li><a href="../equipment.php">Equipment</a></li>
            <li><a href="../timetables.php">Timetables</a></li>
        </ul>
        <ul>
            <li style="visibility: hidden;"><b>Sitemap</b></li>
            <li><a href="../contact-us.php">Contact Us</a></li>
            <li><a href="../login.php">Members Login</a></li>
            <li><a href="../terms-and-conditions.php">Terms and Conditions</a></li>
        </ul>
    </div>
</footer>
<div class="copyright">
    <p>Copyright Claudio Javier Wensko</p>
</div>

<script>
    function bounce() {
        window.location.href = "../login.php";
    }

    document.getElementById("logout").addEventListener('click', () => {
        window.location.href = '../../index.php?logout=logout';
    }
    )
</script>
</body>

</html>