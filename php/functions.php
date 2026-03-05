<?php

function dbLink()
{
    $db_user = 'mri';
    $db_pass = 'password';
    $db_host = 'localhost';
    $db = 'powergym';
    try {
        $db = new PDO("mysql:host=$db_host;dbname=$db", $db_user, $db_pass);
    } catch (Exception $e) {
        echo "Unable to access database. " . $e;
    }
    error_reporting(0);
    return $db;
}

function encrypt($value, $key) {
    $cipher = 'AES-128-CTR';
    $iv = '1234567891011121';
    
    return openssl_encrypt($value, $cipher, $key, 0, $iv);
}

function decrypt($value, $key) {
    $cipher = 'AES-128-CTR';
    $iv = '1234567891011121';
    
    return openssl_decrypt($value, $cipher, $key, 0, $iv);
}


function validateUser($dbConnect, $email, $pwd)
{
    $sql = "SELECT * FROM user";
    foreach ($dbConnect->query($sql) as $row) {
        if ($email == $row['email']) {
            if ($pwd == $row['password']) {
                $_SESSION['email'] = $email;
                $_SESSION['password'] = $pwd;
                $_SESSION['role'] = $row['roleId'];
                $_SESSION['userid'] = $row['id'];
                $_SESSION['validate'] = 'validated';
                return true;

            }
        }
    }
    return false;
}
function navigation($page)
{
    if ($page == 'index') {
        if ($_SESSION['validate'] == 'validated') {
            //logged in index
            echo ' <ul class="navigation">
                <li><a href="./pages/about-us.php">About Us</a></li>
                <li class="dropdown"><a href="./pages/equipment.php">Equipment</a>

                    <div class="dropdown-content">
                        <ul>
                            <li><a href="./pages/weight-and-bars.php">Weight and Bars</a></li>
                            <li><a href="./pages/strengh-machines.php">Strengh Machines</a></li>
                            <li><a href="./pages/conditioning.php">Conditioning</a></li>
                            <li><a href="./pages/cardio.php">Cardio</a></li>
                        </ul>
                    </div>

                </li>
                <li><a href="./pages/timetables.php">Timetables</a></li>
                <li><a href="./pages/contact-us.php">Contact Us</a></li>
                <li><a href="./pages/auth/dashboard.php" class="membersLogin">Dashboard</a></li>
            </ul>';
        } else {
            //anonymous access
            echo ' <ul class="navigation">
                <li><a href="./pages/about-us.php">About Us</a></li>
                <li class="dropdown"><a href="./pages/equipment.php">Equipment</a>

                    <div class="dropdown-content">
                        <ul>
                            <li><a href="./pages/weight-and-bars.php">Weight and Bars</a></li>
                            <li><a href="./pages/strengh-machines.php">Strengh Machines</a></li>
                            <li><a href="./pages/conditioning.php">Conditioning</a></li>
                            <li><a href="./pages/cardio.php">Cardio</a></li>
                        </ul>
                    </div>

                </li>
                <li><a href="./pages/timetables.php">Timetables</a></li>
                <li><a href="./pages/contact-us.php">Contact Us</a></li>
                <li><a href="./pages/login.php" class="membersLogin">Members Login</a></li>
            </ul>';
        }
    } elseif ($page == 'content') {
        if ($_SESSION['validate'] == 'validated') {
            //logged in index
            echo ' <ul class="navigation">
                <li><a href="./about-us.php">About Us</a></li>
                <li class="dropdown"><a href="./equipment.php">Equipment</a>

                    <div class="dropdown-content">
                        <ul>
                            <li><a href="./weight-and-bars.php">Weight and Bars</a></li>
                            <li><a href="./strengh-machines.php">Strengh Machines</a></li>
                            <li><a href="./conditioning.php">Conditioning</a></li>
                            <li><a href="./cardio.php">Cardio</a></li>
                        </ul>
                    </div>

                </li>
                <li><a href="./timetables.php">Timetables</a></li>
                <li><a href="./contact-us.php">Contact Us</a></li>
                <li><a href="./auth/dashboard.php" class="membersLogin">Dashboard</a></li>
            </ul>';
        } else {
            //anonymous access
            echo ' <ul class="navigation">
                <li><a href="./about-us.php">About Us</a></li>
                <li class="dropdown"><a href="./equipment.php">Equipment</a>

                    <div class="dropdown-content">
                        <ul>
                            <li><a href="./weight-and-bars.php">Weight and Bars</a></li>
                            <li><a href="./strengh-machines.php">Strengh Machines</a></li>
                            <li><a href="./conditioning.php">Conditioning</a></li>
                            <li><a href="./cardio.php">Cardio</a></li>
                        </ul>
                    </div>

                </li>
                <li><a href="./timetables.php">Timetables</a></li>
                <li><a href="./contact-us.php">Contact Us</a></li>
                <li><a href="./login.php" class="membersLogin">Members Login</a></li>
            </ul>';
        }
    } elseif ($page == 'dashboard') {
        //logged in index
        echo ' <ul class="navigation">
                <li><a href="../about-us.php">About Us</a></li>
                <li class="dropdown"><a href="./equipment.php">Equipment</a>

                    <div class="dropdown-content">
                        <ul>
                            <li><a href="../weight-and-bars.php">Weight and Bars</a></li>
                            <li><a href="../strengh-machines.php">Strengh Machines</a></li>
                            <li><a href="../conditioning.php">Conditioning</a></li>
                            <li><a href="../cardio.php">Cardio</a></li>
                        </ul>
                    </div>

                </li>
                <li><a href="../timetables.php">Timetables</a></li>
                <li><a href="../contact-us.php">Contact Us</a></li>
                <li><a href="../auth/dashboard.php" class="membersLogin">Dashboard</a></li>
            </ul>';
    } else {
        echo ' <ul class="navigation">
                <li><a href="../../about-us.php">About Us</a></li>
                <li class="dropdown"><a href="./equipment.php">Equipment</a>

                    <div class="dropdown-content">
                        <ul>
                            <li><a href="../../weight-and-bars.php">Weight and Bars</a></li>
                            <li><a href="../../strengh-machines.php">Strengh Machines</a></li>
                            <li><a href="../../conditioning.php">Conditioning</a></li>
                            <li><a href="../../cardio.php">Cardio</a></li>
                        </ul>
                    </div>

                </li>
                <li><a href="../../timetables.php">Timetables</a></li>
                <li><a href="../../contact-us.php">Contact Us</a></li>
                <li><a href="../../auth/dashboard.php" class="membersLogin">Dashboard</a></li>
            </ul>';
    }
}
function dashboardNavigation($level)
{
    if ($level == '1') {
        if ($_SESSION['role'] == 1 || $_SESSION['role'] == 2) {
            echo '<ul>
                <li><a href="./users/users.php">Users</a></li>
                <li><a href="./routines/routines.php">Routines</a></li>
                <li><a href="./classes/classes.php">Classes</a></li>
            </ul>
            <button class="logout" id="logout">Logout</button>';
        } else {
            echo '<ul>
                <li><a href="./routines/routines.php">My Routines</a></li>
                <li><a href="./classes/classes.php">My Classes</a></li>
                <li><a href="./profile.php">My Profile</a></li>
            </ul>
            <button class="logout" id="logout">Logout</button>';
        }
    } elseif ($level == '2') {
        if ($_SESSION['role'] == 1 || $_SESSION['role'] == 2) {
            echo '<ul>
                <li><a href="../users/users.php">Users</a></li>
                <li><a href="../routines/routines.php">Routines</a></li>
                <li><a href="../classes/classes.php">Classes</a></li>
            </ul>
            <button class="logout" id="logout">Logout</button>';
        } else {
            echo '<ul>
                <li><a href="../routines/routines.php">My Routines</a></li>
                <li><a href="../classes/classes.php">My Classes</a></li>
                <li><a href="../profile.php">My Profile</a></li>
            </ul>
            <button class="logout" id="logout">Logout</button>';
        }
    }
}

function getSelectList($dbConnect, $table, $selectedValue)
{
    $sql = "SELECT * FROM $table";
    foreach ($dbConnect->query($sql) as $row) {

        if ($selectedValue == $row['id']) {
            echo '<option selected value="' . $row['id'] . '">' . $row['name'] . '</option>';
        } else {
            echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
        }
    }
}

// Users CRUD

function insertuser($dbConnect, $name, $lastname, $email, $pwd, $dob, $st, $suburb, $postcode, $state, $billing, $status, $role)
{
    $sql = "INSERT INTO user (id, name, lastName, email, password, st, suburb, postcode, state, roleId, status, dob, billing) 
            VALUES (NULL, :name, :lastname, :email, :pwd, :st, :suburb, :postcode, :state, :role, :status, :dob, :billing)";

    $query = $dbConnect->prepare($sql);

    $query->bindParam(":name", $name);
    $query->bindParam(":lastname", $lastname);
    $query->bindParam(":email", $email);
    $query->bindParam(":pwd", $pwd);
    $query->bindParam(":st", $st);
    $query->bindParam(":suburb", $suburb);
    $query->bindParam(":postcode", $postcode);
    $query->bindParam(":state", $state);
    $query->bindParam(":role", $role);
    $query->bindParam(":status", $status);
    $query->bindParam(":dob", $dob);
    $query->bindParam(":billing", $billing);

    $result = $query->execute();
    return $result;
}

function editUser($dbConnect, $userid, $name, $lastname, $email, $pwd, $dob, $st, $suburb, $postcode, $state, $billing, $status, $role)
{
    $sql = 'UPDATE user 
    SET name = :name, 
        lastName = :lastname, 
        email = :email, 
        password = :pwd, 
        dob = :dob, 
        st = :st, 
        suburb = :suburb, 
        postcode = :postcode, 
        state = :state, 
        billing = :billing, 
        status = :status, 
        roleId = :role 
    WHERE id = :userid';

    $query = $dbConnect->prepare($sql);

    $query->bindParam(':userid', $userid, PDO::PARAM_INT);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':lastname', $lastname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':pwd', $pwd, PDO::PARAM_STR);
    $query->bindParam(':dob', $dob, PDO::PARAM_STR);
    $query->bindParam(':st', $st, PDO::PARAM_STR);
    $query->bindParam(':suburb', $suburb, PDO::PARAM_INT);
    $query->bindParam(':postcode', $postcode, PDO::PARAM_INT);
    $query->bindParam(':state', $state, PDO::PARAM_INT);
    $query->bindParam(':billing', $billing, PDO::PARAM_STR);
    $query->bindParam(':status', $status, PDO::PARAM_INT);
    $query->bindParam(':role', $role, PDO::PARAM_INT);

    return $query->execute();
}

function listUsers($dbConnect, $table)
{
    $sql = "SELECT * FROM $table";
    foreach ($dbConnect->query($sql) as $row) {
        echo '
        <tr>
                            <td>' . $row['id'] . '</td>
                            <td>' . $row['name'] . ' ' . $row['lastName'] . '</td>
                            <td style="text-transform: capitalize;">' . returndetail($dbConnect, 'role', $row['roleId']) . '</td>
                            <td>';


        if ($row['status'] == '1') {
            echo 'Active';
        } else {
            echo 'Disabled';
        }

        if ($_SESSION['role'] == 1) {
            echo '</td>
                                <td>
                                    <a href="userdetails.php?action=view&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/view.jpg" alt="view icon"></a>
                                    <a href="userdetails.php?action=edit&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/edit.jpg" alt="edit icon"></a>
                                    <a href="action.php?action=delete&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/delete.jpg" alt="delete icon"></a>
                                </td>
                            </tr>
                            ';
        } else {
            echo '</td>
                            <td>
                                <a href="userdetails.php?action=view&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/view.jpg" alt="view icon"></a>
                            </td>
                        </tr>
                        ';
        }
    }
}

function deleteData($dbConnect,$table , $id)
{
    $sql = "DELETE FROM $table WHERE id = :id";
    $stmt = $dbConnect->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
}

function returndetail($dbConnect, $table, $id)
{
    $sql = "SELECT * FROM $table WHERE id=$id";
    foreach ($dbConnect->query($sql) as $row) {
        return $row['name'];
    }
}

function getDataByID($dbConnect, $table, $id)
{
    $query = $dbConnect->prepare("SELECT * FROM $table WHERE id = :id");
    $query->execute([':id' => $id]);
    return $query->fetch(PDO::FETCH_ASSOC);
}

// Routines CRUD
function listRoutines($dbConnect, $table)
{
    $sql = "SELECT * FROM $table";


    foreach ($dbConnect->query($sql) as $row) {
        echo '
            <tr>
                <td>'.$row['id'].'</td>
                <td>'.$row['routineName'].'</td>
                <td>'. returndetail($dbConnect, 'user', $row['author']) .'</td>
                <td>
                    <a href="routinedetails.php?action=view&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/view.jpg" alt="view icon"></a>
                    <a href="routinedetails.php?action=edit&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/edit.jpg" alt="edit icon"></a>
                    <a href="action.php?action=delete&id=' . $row['id'] . '"><img class="actionIcons" src="../../../images/delete.jpg" alt="delete icon"></a>
                </td>
            </tr>';
    }

}

function createRoutine($dbConnect, $routineName, $workouts, $author) {
    $sql = "INSERT INTO routines (id, routineName, workouts, author) 
            VALUES (NULL, :routineName, :workouts, :author)";

    $query = $dbConnect->prepare($sql);

    $query->bindParam(":routineName", $routineName);
    $query->bindParam(":workouts", $workouts);
    $query->bindParam(":author", $author);
    

    $result = $query->execute();
    return $result;
}

function jsonStringToArray($jsonString) {
    return json_decode($jsonString, true);
}

function generateTableRows($dbConnect, $workouts) {
    $output = '';
    foreach ($workouts as $index => $workout) {
        $name = returndetail($dbConnect,'exercise',$workout['exerciseId']);

        $output .= '<tr>';
        $output .= '<td>' . ($index + 1) . '</td>';
        $output .= '<td>' . htmlspecialchars($name) . '</td>';
        $output .= '<td>' . htmlspecialchars($workout['sets']) . '</td>';
        $output .= '<td>' . htmlspecialchars($workout['reps']) . '</td>';
        $output .= '<td>' . htmlspecialchars($workout['notes']) . '</td>';
        $output .= '</tr>';
    }
    return $output;
}

function editRoutine($dbConnect, $id, $routineName) {
    $sql = 'UPDATE routines
    SET routineName = :routineName 
    WHERE id = :id';

    $query = $dbConnect->prepare($sql);

    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->bindParam(':routineName', $routineName, PDO::PARAM_STR);

    return $query->execute();
}

// Assign users to Routine
function generateDataList($dbConnect) {
    $sql = "SELECT * FROM user";
    foreach ($dbConnect->query($sql) as $row) {
            echo '<option value="' . $row['id'] . '">' . $row['name'] . ' ' . $row['lastName'] . '</option>';
    }
}

function assignUserToRoutine($dbConnect, $user, $routine) {
    $sql = "INSERT INTO user_to_routine (id, userid, routineid) 
            VALUES (NULL, :userid, :routineid)";

    $query = $dbConnect->prepare($sql);

    $query->bindParam(":userid", $user);
    $query->bindParam(":routineid", $routine);
    

    $result = $query->execute();
    return $result;
}

function unassignUserToRoutine($dbConnect, $user, $routine) {
    $sql = "DELETE FROM user_to_routine WHERE userid = :userid AND routineid = :routineid";
    $stmt = $dbConnect->prepare($sql);
    $stmt->bindParam(":userid", $user);
    $stmt->bindParam(":routineid", $routine);
    $stmt->execute();
}

function displayAssignedRoutine($dbConnect, $routineId) {
    $sql = "SELECT * FROM user_to_routine WHERE routineid = $routineId";


    foreach ($dbConnect->query($sql) as $row) {
        
        $userData = getDataByID($dbConnect, 'user', $row['userid']);
        
        echo '
            <tr>
                <td>#'.$userData['id'].'</td>
                <td>'.$userData['name'].' '.$userData['lastName'].'</td>
                <td>
                    <a href="assignuser.php?action=del&uid='.$row['userid'].'&rid='.$row['routineid'].'"><img class="actionIcons" src="../../../images/ph_x-bold.png" alt="unassign icon"></a>
                </td>
            </tr>';
    }
}

// Classes CRUD
function getTrainers($dbConnect, $selectedValue) {
    $sql = "SELECT id, name, lastName FROM user WHERE roleId = 2";

    foreach ($dbConnect->query($sql) as $row) {        
    
        if ($selectedValue == $row['id']) {
            echo '<option selected value="' . $row['id'] . '">' . $row['name'] . ' ' . $row['lastName'] . '</option>';
        } else {
            echo '<option value="' . $row['id'] . '">' . $row['name'] . ' ' . $row['lastName'] . '</option>';
        }
    }
}

function createClass($dbConnect, $class, $date, $time, $trainer) {
    $sql = "INSERT INTO scheduledClasses (id, class, trainer, date, time) 
            VALUES (NULL, :class, :trainer, :date, :time)";

    $query = $dbConnect->prepare($sql);

    $query->bindParam(":class", $class);
    $query->bindParam(":trainer", $trainer);
    $query->bindParam(":date", $date);
    $query->bindParam(":time", $time);


    $result = $query->execute();
    return $result;
}

function displayClasses($dbConnect, $role, $id) {

        $sql = "SELECT * FROM scheduledClasses";

    foreach ($dbConnect->query($sql) as $row) {

        $classData = getDataByID($dbConnect, 'classes', $row['class']);
        $trainerData = getDataByID($dbConnect, 'user', $row['trainer']);

        if($role == 1) {
            echo ' <tr>
                            <td>'.$classData['name'].'</td>
                            <td>'.$row['date'].'</td>
                            <td>'.$row['time'].'</td>
                            <td>'.$trainerData['name'].' '.$trainerData['lastName'].'</td>
                            <td>
                                <a href="classdetails.php?action=view&cid='.$row['id'].'"><img class="actionIcons" src="../../../images/view.jpg" alt="edit icon"></a>
                                <a href="classdetails.php?action=edit&cid='.$row['id'].'"><img class="actionIcons" src="../../../images/edit.jpg" alt="edit icon"></a>
                                <a href="action.php?action=del&cid='.$row['id'].'"><img class="actionIcons" src="../../../images/delete.jpg" alt="delete icon"></a>
                            </td>
                        </tr>';
        } elseif ($role == 2) {
            if($row['trainer'] == $id) {
                echo '
                        <tr>
                            <td>'.$classData['name'].'</td>
                            <td>'.$row['date'].'</td>
                            <td>'.$row['time'].'</td>
                            <td>'.$trainerData['name'].' '.$trainerData['lastName'].'</td>
                            <td>
                                <a href="classdetails.php?action=view&cid='.$row['id'].'"><img class="actionIcons" src="../../../images/view.jpg" alt="edit icon"></a>
                            </td>
                        </tr>';
            }
        }  else {
            echo '
                        <tr>
                            <td>'.$classData['name'].'</td>
                            <td>'.$row['date'].'</td>
                            <td>'.$row['time'].'</td>
                            <td>'.$trainerData['name'].' '.$trainerData['lastName'].'</td>
                        </tr>';
        } 
    }
}

function editClass($dbConnect, $id, $class, $date, $time, $trainer) {
    $sql = 'UPDATE scheduledClasses
    SET class = :class,
    date = :date,
    time = :time,
    trainer = :trainer 
    WHERE id = :id';

    $query = $dbConnect->prepare($sql);

    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->bindParam(':class', $class, PDO::PARAM_INT);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->bindParam(':time', $time, PDO::PARAM_STR);
    $query->bindParam(':trainer', $trainer, PDO::PARAM_INT);

    return $query->execute();
}


// Assign Users to Class

function assignUserToClass($dbConnect, $user, $class) {
    $sql = "INSERT INTO user_to_class (id, userid, classid) 
            VALUES (NULL, :userid, :classid)";

    $query = $dbConnect->prepare($sql);

    $query->bindParam(":userid", $user);
    $query->bindParam(":classid", $class);
    

    $result = $query->execute();
    return $result;
}

function unassignUserToClass($dbConnect, $user, $class) {
    $sql = "DELETE FROM user_to_class WHERE userid = :userid AND classid = :classid";
    $stmt = $dbConnect->prepare($sql);
    $stmt->bindParam(":userid", $user);
    $stmt->bindParam(":classid", $class);
    $stmt->execute();
}

function displayAssignedClass($dbConnect, $classId) {
    $sql = "SELECT * FROM user_to_class WHERE classid = $classId";


    foreach ($dbConnect->query($sql) as $row) {
        
        $userData = getDataByID($dbConnect, 'user', $row['userid']);
        
        echo '
            <tr>
                <td>#'.$userData['id'].'</td>
                <td>'.$userData['name'].' '.$userData['lastName'].'</td>
             ';
        if($_SESSION['role'] == 1) {
            echo '<td>
                    <a href="assignuser.php?action=del&uid='.$row['userid'].'&cid='.$row['classid'].'"><img class="actionIcons" src="../../../images/ph_x-bold.png" alt="unassign icon"></a>
                </td>';
        } 
         echo '</tr>';
    }
}

function viewClassesByUserID($dbConnect, $userid) {

    // Classes
    $sql = "SELECT * FROM user_to_class WHERE userid = $userid";
    
    foreach ($dbConnect->query($sql) as $row) {
        $classData = getDataByID($dbConnect, 'scheduledClasses', $row['classid']);

        if($_SESSION['role'] == 1 || $_SESSION['role'] == 2) {
        echo '
            <tr>
                <td>'.returndetail($dbConnect, 'classes', $classData['class']).'</td>
                <td>'.$classData['date'].'</td>
                <td>'.$classData['time'].'</td>
                <td>
                    <a href="../classes/classdetails.php?action=view&cid='.$row['classid'].'"><img class="actionIcons" src="../../../images/view.jpg" alt="edit icon"></a>
                </td>
                </tr>
             ';
        } else {
        echo '<tr>
                <td>'.returndetail($dbConnect, 'classes', $classData['class']).'</td>
                <td>' . $classData['date'] . '</td>
                <td>' . $classData['time'] . '</td> 
                <td>' . returndetail($dbConnect, 'user', $classData['trainer']) . '</td> 
            </tr>';
    }
    } 
}

function viewRoutinesByUserID($dbConnect, $userid) {

    // Classes
    $sql = "SELECT * FROM user_to_routine WHERE userid = $userid";
    
    foreach ($dbConnect->query($sql) as $row) {
        $routineData = getDataByID($dbConnect, 'routines', $row['routineid']);

        if($_SESSION['role'] == 1 || $_SESSION['role'] == 2) {

        echo '
            <tr>
                        <td>'.$routineData['routineName'].'</td>
                        <td>
                            <a href="../routines/routinedetails.php?action=view&id='.$routineData['id'].'"><img class="actionIcons" src="../../../images/view.jpg" alt="view icon"></a>
                        </td>
                    </tr>
             ';
        ;
        } else {
            echo '
               <tr>
                <td>'.$routineData['routineName'].'</td>
                 <td class="action"><a href="../routines/routinedetails.php?action=view&id='.$routineData['id'].'">View</a>
                    </td>
                </tr>
             ';
        }
    }
}