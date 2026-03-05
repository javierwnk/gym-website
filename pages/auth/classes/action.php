<?php
    session_start();
    include_once('../../../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

    $action = $_GET['action'];

    print_r($_POST);
    $class = $_POST['class'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $trainer = $_POST['trainer'];
    $id = $_GET['cid'];

    if($action == 'create') {
        $result = createClass($dbConnect, $class, $date, $time, $trainer);
    }

    if($action == 'edit') {

        $result = editClass($dbConnect, $id, $class, $date, $time, $trainer);
    }

    if($action == 'del') {
        
        deleteData($dbConnect, 'scheduledClasses' , $id);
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
        const userid = urlParams.get('cid');

        if (action === 'edit') {
            window.location.href = 'classdetails.php?action=edit&cid='+userid;
        } else if (action == 'delete') 
        {
            window.location.href = 'classes.php';

        }
        else {
            window.location.href = 'classes.php';
        }

        
    }
</script>

</body>
</html>