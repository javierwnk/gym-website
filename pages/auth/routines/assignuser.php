<?php
    session_start();
    include_once('../../../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }
    print_r($_POST);
    $routine = $_POST['routineId'];
    $user = $_POST['user'];

    $action = $_GET['action'];
    if($action == "assign") {
        $result = assignUserToRoutine($dbConnect,$user,$routine);
    } else {
        $userid = $_GET['uid'];
        $routineid = $_GET['rid'];
        unassignUserToRoutine($dbConnect,$userid,$routineid);
    }

   ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>    
</head>
<body onload="bounce()">
<script>
    function bounce() {
            window.history.back();
    }
</script>

</body>
</html>