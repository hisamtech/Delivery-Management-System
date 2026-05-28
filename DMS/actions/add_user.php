<?php

include "../config.php";

$username = mysqli_real_escape_string($conn,
$_POST['username']);

$password = md5($_POST['password']);

$role = mysqli_real_escape_string($conn,
$_POST['role']);

$check = mysqli_query($conn,

"SELECT * FROM users
WHERE username='$username'");

if(mysqli_num_rows($check) > 0){

    echo "
    <script>
    alert('Username already exists');
    window.location='../dashboard.php';
    </script>
    ";

    exit();

}

$query = mysqli_query($conn,

"INSERT INTO users
(username,password,role,status)

VALUES

('$username','$password','$role','active')"

);

if($query){

    echo "
    <script>
    alert('User added successfully');
    window.location='../dashboard.php';
    </script>
    ";

}else{

    echo mysqli_error($conn);

}

?>