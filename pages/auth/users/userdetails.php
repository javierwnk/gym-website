<?php
session_start();
include_once ('../../../php/functions.php');
$dbConnect = dbLink();
if ($dbConnect) {
    echo '<!-- Connection established -->';
}

$action = $_GET['action'];
$userId = $_GET['id'];

$userData = getDataByID($dbConnect, 'user', $userId);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerbank GYM | User</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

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
            <h2 class="dashboardTitle"> <?php

            if ($action == "edit") {
                echo 'Users >  Edit user ' . $userData['name'] . ' ' . $userData['lastName'];
            } elseif ($action == 'view') {
                echo 'Users > ' . $userData['name'] . ' ' . $userData['lastName'] . ' (#' . $userData['id'] . ') ';

                if ($userData['status'] == '1') {
                    echo '<span class="green">Active</span>';
                } else {
                    echo '<span class="red">Disabled</span>';
                }
            } elseif ($action == 'editUser') {
                echo 'Edit details';
            }

            ?></h2>
        </div>

        <div class="personalInfo">
            <form action='action.php?action=<?php echo $action ?>&id=<?php echo $userData['id'] ?>' method="post">
                <?php
                echo '<div>

                        <input type="hidden" name="userid" id="userid" value="' . $userData['id'] . '">

                        <label for="name">First Name</label>
                        <input type="text" name="name" id="name" placeholder="Name" value="' . $userData['name'] . '">

                        <label for="lastname">Last Name</label>
                        <input type="text" name="lastname" id="lastname" placeholder="Last name" value="' . $userData['lastName'] . '">
    
                        <label for="dob">Date of Birth</label>
                        <input type="date" name="dob" id="dob" placeholder="DOB" value="' . $userData['dob'] . '">
                    </div>
                         
                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Email" value="' . $userData['email'] . '">

                        <label for="pwd">Password</label>
                        <input type="password" name="pwd" id="pwd" placeholder="Password" value="' . decrypt($userData['password'],$userData['email']) . '">

                        <label for="role"';
                         if($action == 'editCustomer') { echo 'style="visibility: hidden;"';}
                         
                         echo '>Role</label>
                        <select name="role" id="role" ';
                         if($action == 'editCustomer') { echo 'style="visibility: hidden;"';}
                         
                         echo '>
                        ';

                getSelectList($dbConnect, 'role', $userData['roleId']);

                echo '                          
                            </select>
                    </div>
                    <div>
                        <label for="st">Street</label>
                        <input type="text" name="st" id="st" placeholder="Street" value="' . $userData['st'] . '">

                        <label for="suburb">Suburb</label>
                        <select name="suburb" id="suburb" value="' . $userData['suburb'] . '">
                            <option value="" disabled>Select suburb</option>
                        ';
                getSelectList($dbConnect, 'suburbs', $userData['suburb']);

                echo '
                        </select>

                        <label for="postcode">Postcode</label>
                        <select name="postcode" id="postcode" value="' . $userData['postcode'] . '">
                        <option value="" disabled>Select postcode</option>
                        ';

                getSelectList($dbConnect, 'postcode', $userData['postcode']);

                echo '      
                    </select>
                    </div>
                    <div>
                        <label for="state">State</label>
                        <select name="state" id="state" value="' . $userData['state'] . '">
                        <option value="" disabled >Select state</option>
                        ';
                getSelectList($dbConnect, 'state', $userData['state']);

                echo '
                        </select>

                        <label for="billing" ';
                         if($action == 'editCustomer') { echo 'style="visibility: hidden;"';}
                         
                         echo '>Next Billing Date</label>
                        <input type="date" name="billing" id="billing"value="' . $userData['billing'] . '" ';
                         if($action == 'editCustomer') { echo 'style="visibility: hidden;"';}
                         
                         echo '>

                        <label for="status" ';
                         if($action == 'editCustomer') { echo 'style="visibility: hidden;"';}
                         
                         echo '>Status</label> 
                        <select name="status" id="status"" ';
                         if($action == 'editCustomer') { echo 'style="visibility: hidden;"';}
                         
                         echo '>';

                if ($userData['status'] == '1') {
                    echo '<option value="1" selected>Active</option>
                            <option value="0">Disabled</option>';
                } else {
                    echo '<option value="1">Active</option>
                            <option value="0" selected>Disabled</option>';
                }

                echo '</select>
                    </div>
                   ';
                if ($action == 'edit' || $action == 'editCustomer') {
                    echo ' <div>
                        <input type="submit" value="Update details">
                    </div>';
                }
                ?>
            </form>
        </div>
        <?php
        if ($action != "editCustomer") {
            echo ' <div class="tables">
                <h3>Assigned routines</h3>

                <table class="dashboardTable">
                    <thead>
                        <tr>
                            <th>Routine Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody> ';
            viewRoutinesByUserID($dbConnect, $userId);
            echo '  </tbody>
                </table>
            </div>

            <div class="tables">
                <h3>Assigned Classes</h3>

                <table class="dashboardTable">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Day</th>
                            <th>Time</th>
                        <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    ';
            viewClassesByUserID($dbConnect, $userId);

            echo '
                    </tbody>
                </table>
            </div>
      </div>';
        }
        ;

        ?>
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

    document.addEventListener("DOMContentLoaded", function () {
        function disableInputsIfViewAction() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');

            if (action === 'view') {
                const elements = document.querySelectorAll('input, select');

                elements.forEach(function (element) {
                    element.disabled = true;
                });
            }
        }

        disableInputsIfViewAction();
    });
</script>
</body>

</html>