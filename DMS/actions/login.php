<?php

session_start();

include "../config.php";

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$q = mysqli_query($conn,

"SELECT * FROM users
WHERE username='$username'
AND role='$role'"

);

$user = mysqli_fetch_assoc($q);

if($user){

    if(md5($password) == $user['password']){

        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../dashboard.php");

    } else {

        header("Location: ../index.php?error=1");

    }

} else {

    header("Location: ../index.php?error=1");

}
?>