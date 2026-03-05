<?php 
    session_start();
    include_once('../../../php/functions.php');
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
    <title>Powerbank GYM | Classes</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../../css/style.css">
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
            <a href="../../../index.php">
                <h1>Powerbank Gym</h1>
                <img src="../../../images/logo.png" alt="Powerbank Gym Logo">
            </a>
        </div>

        <nav>
        <?php
            navigation('subdash');
            ?>
        </nav>
    </header>

    <main>
        <div class="submenu">
        <?php 
            dashboardNavigation('2')
           ?>
        </div>

        <div class="dashboardContent">
            <div>
            <?php
            if ($_SESSION['role'] == '3') {
                echo '<h2 class="dashboardTitle">My Classes</h2>
                ';
            }  else {
                echo '<h2 class="dashboardTitle">Classes</h2>';
            }
            ?>
            
            <?php
            if ($_SESSION['role'] == '1') {
                echo '<a href="./createclass.php" class="createButton">Create</a>';
            }
            ?>
            </div>
            <div>
                <?php 
                if ($_SESSION['role'] == '3') {
                    echo '
                    <p>In this section you can see the classes you are assigned to.</p>
                    ';
                } elseif ($_SESSION['role'] == '2') {
                    echo '
                     <p>Here you can see the classes that you are assigned to.</p>';
                } else {
                    echo '
                    <p>Manage all classes.</p>';
                }
                ?>

                <table class="dashboardTable">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Trainer</th>
                            <?php
                            
                            if ($_SESSION['role'] == '1') {
                                echo '<th>Actions</th> ';
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        if($_SESSION['role'] == 3) {
                            viewClassesByUserID($dbConnect,$_SESSION['userid']);
                        } else {
                            displayClasses($dbConnect,$_SESSION['role'],$_SESSION['userid']);
                        }
                            
                    ?>
                    
                        </tbody>
                    </table>
                </div>
        </div>
    </main>

    <footer>
        <div class="logoSection">
            <div class="logoFooter">
                <img src="../../../images/logo.png" alt="Powerbank Gym Logo">
            </div>
            <div class="socialMedia">
                <p>Follow Us on:</p>
                <a href="#"><img src="../../../images/instagram.png" alt="Instagram Logo"></a>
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
                <li><a href="../../about-us.php">About Us</a></li>
                <li><a href="../../equipment.php">Equipment</a></li>
                <li><a href="../../timetables.php">Timetables</a></li>
            </ul>
            <ul>
                <li style="visibility: hidden;"><b>Sitemap</b></li>
                <li><a href="../../contact-us.php">Contact Us</a></li>
                <li><a href="../../login.php">Members Login</a></li>
                <li><a href="../../terms-and-conditions.php">Terms and Conditions</a></li>
            </ul>
        </div>
    </footer>
    <div class="copyright">
        <p>Copyright Claudio Javier Wensko</p>
    </div>
    <script>
    function bounce() {
            window.location.href = "../../login.php";
        }

        document.getElementById("logout").addEventListener('click', () => {
        window.location.href = '../../../index.php?logout=logout';
    }
    )
    </script>
</body>

</html>