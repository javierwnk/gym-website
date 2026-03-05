<?php
    session_start();
    include_once('../../../php/functions.php');
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection established -->';
    }

    $action = $_GET['action'];

    print_r($_POST);
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $pwd = encrypt($_POST['pwd'],$_POST['email']);
    $dob = $_POST['dob'];
    $st = $_POST['st'];
    $suburb = $_POST['suburb'];
    $postcode = $_POST['postcode'];
    $state = $_POST['state'];
    $billing = $_POST['billing'];
    $status = $_POST['status'];
    $role = $_POST['role'];

    if($action == 'create') {
        $result = insertuser($dbConnect, $name, $lastname, $email, $pwd, $dob, $st, $suburb, $postcode, $state, $billing, $status, $role);
    }

    if($action == 'edit' || $action == 'editCustomer') {
        $userid = $_POST['userid'];

        $result = editUser($dbConnect, $userid, $name, $lastname, $email, $pwd, $dob, $st, $suburb, $postcode, $state, $billing, $status, $role);
    }

    if($action == 'delete') {
        $id = $_GET['id'];
        deleteData($dbConnect, 'user', $id);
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
            window.location.href = 'userdetails.php?action=edit&id='+userid;
        } else if (action == 'delete') 
        {
            window.location.href = 'users.php';

        } else if ( action == 'editCustomer') {
            window.location.href = '../profile.php';
        }
        else {
            window.location.href = 'createuser.php';
        }

        
    }
</script>

</body>
</html>