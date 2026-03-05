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
    <title>Powerbank GYM | Create User</title>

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
                <h2 class="dashboardTitle">Users</h2>
            </div>
            
            <div class="personalInfo">
                <form action="action.php?action=create" method="post">
                    <div>
                        <label for="name">First Name</label>
                        <input type="text" name="name" id="name" placeholder="Name">

                        <label for="lastname">Last Name</label>
                        <input type="text" name="lastname" id="lastname" placeholder="Last name">
    
                        <label for="dob">Date of Birth</label>
                        <input type="date" name="dob" id="dob" placeholder="DOB">
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Email">

                        <label for="pwd">Password</label>
                        <input type="password" name="pwd" id="pwd" placeholder="Password">

                        <label for="role">Role</label>
                        <select name="role" id="role">
                        <?php
                                getSelectList($dbConnect,'role',NULL)
                            ?>                        
                            </select>
                    </div>
                    <div>
                        <label for="st">Street</label>
                        <input type="text" name="st" id="st" placeholder="Street">

                        <label for="suburb">Suburb</label>
                        <select name="suburb" id="suburb">
                            <option value="" disabled selected>Select suburb</option>
                        <?php
                                getSelectList($dbConnect,'suburbs',NULL)
                            ?>
                        </select>

                        <label for="postcode">Postcode</label>
                        <select name="postcode" id="postcode">
                        <option value="" disabled selected>Select postcode</option>
                        <?php
                                getSelectList($dbConnect,'postcode',NULL)
                            ?>        
                    </select>
                    </div>
                    <div>
                        <label for="state">State</label>
                        <select name="state" id="state">
                        <option value="" disabled selected>Select state</option>

                            <?php
                                getSelectList($dbConnect,'state',NULL)
                            ?>
                        </select>

                        <label for="billing">Next Billing Date</label>
                        <input type="date" name="billing" id="billing">

                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="1">Active</option>
                            <option value="0">Disabled</option>
                        </select>
                    </div>
                    <div>
                        <input type="submit" value="Create user">
                    </div>
                </form>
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