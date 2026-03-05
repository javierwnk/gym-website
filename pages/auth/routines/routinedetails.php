<?php 
    session_start();
    include_once('../../../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

    $action = $_GET['action'];
    $routineId = $_GET['id'];

    $routineData = getDataByID($dbConnect, 'routines', $routineId);
    $existingWorkout = jsonStringToArray($routineData['workouts']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerbank GYM | Routines</title>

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
                <h2 class="dashboardTitle">Routines 
                    <?php 
                
                if($action == "edit") {
                    echo '>  Edit  "'.$routineData['routineName'].'"';
                } elseif ($action == 'view') {
                    echo '> '.$routineData['routineName'].' (#'.$routineData['id'].') ';
                }
                
                ?></h2>
            </div>
            
            <div class="routineCru">
            <form action='action.php?action=edit&id=<?php echo $routineData['id']?>' method="post">
               
            <?php

            if($action == 'edit') {
                echo '<div class="routineName">
                    <label for="name">Routine name</label>
                    <input type="text" name="name" id="name" placeholder="Name" value="'.$routineData['routineName'].'">
                    <input type="hidden" name="routineId" id="routineId" value="'.$routineData['id'].'">
                </div>
                <p>Only the name can be edited. If you need to modify the routine, you need to create a new one and assign to user again</p>
                <div>
                    <input type="submit" value="Edit Routine"></input>
                </div>';
            }
            
            ?>
            </form>
        </div>

        <div class="tables">
            <h3>Workout</h3>
            <table class="dashboardTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Exercise</th>
                        <th>Sets</th>
                        <th>Repetitions</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php echo generateTableRows($dbConnect,$existingWorkout); ?>
                </tbody>
            </table>
        </div>

        <?php if($_SESSION['role'] !=3) {
            echo '        <div class="tables">
                <p>Assign users to the routine</p>

                <form action="assignuser.php?action=assign" class="assign" method="post">
                    
                    ';

                    echo '<input type="hidden" name="routineId" id="routineId" value="'.$routineData['id'].'">';
                    
                    echo '
                    <input list="users" name="user" placeholder="Type the user name or id">
                    <datalist id="users">
                        ';
                        generateDataList($dbConnect);
                    echo '     
                    </datalist>
                    <button class="primaryBtn">Assign</button>
                </form>

            <div class="tables">
                <h3>Assigned users</h3>

                <table class="dashboardTable">
                    <thead>
                        <tr>
                            <th>Membership Number</th>
                            <th>User Name</th>
                            <th>Unassign</th>
                        </tr>
                    </thead>
                    <tbody>
                    ';

                        displayAssignedRoutine($dbConnect, $routineId);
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
    <script src="../../../js/routine.js"></script>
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