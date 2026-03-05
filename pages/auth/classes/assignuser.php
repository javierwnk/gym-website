<?php
    session_start();
    include_once('../../../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }
    print_r($_POST);
    $class = $_POST['classId'];
    $user = $_POST['user'];

    $action = $_GET['action'];
    if($action == "assign") {
        $result = assignUserToClass($dbConnect,$user,$class);
    } else {
        $userid = $_GET['uid'];
        $classid = $_GET['cid'];
        unassignUserToClass($dbConnect,$userid,$classid);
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