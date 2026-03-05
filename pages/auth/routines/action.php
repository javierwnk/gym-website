<?php
    session_start();
    include_once('../../../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

    $action = $_GET['action'];

    print_r($_POST);
    $routineName = $_POST['name'];
    $workouts = $_POST['workouts'];
    $author = $_SESSION['userid'];

    if($action == 'create') {
        $result = createRoutine($dbConnect, $routineName, $workouts, $author);
    }

    if($action == 'edit') {
        $routineId = $_POST['routineId'];

        $result = editRoutine($dbConnect, $routineId, $routineName);
    }

    if($action == 'delete') {
        $id = $_GET['id'];
        deleteData($dbConnect, 'routines' , $id);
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
    function bounce(){

        const urlParams = new URLSearchParams(window.location.search);
        const action = urlParams.get('action');
        const userid = urlParams.get('id');

        if (action === 'edit') {
            window.location.href = 'routinedetails.php?action=edit&id='+userid;
        } else if (action == 'delete') 
        {
            window.location.href = 'routines.php';

        }
        else {
            window.location.href = 'routines.php';
        }

        
    }
</script>

</body>
</html>