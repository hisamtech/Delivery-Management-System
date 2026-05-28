<?php

include "../config.php";

$name = mysqli_real_escape_string($conn,
$_POST['name']);

$phone = mysqli_real_escape_string($conn,
$_POST['phone']);

$vehicle = mysqli_real_escape_string($conn,
$_POST['vehicle']);

$query = mysqli_query($conn,

"INSERT INTO drivers
(name,phone,vehicle,status)

VALUES

('$name','$phone','$vehicle','Available')"

);

if($query){

    echo "
    <script>
    alert('Driver added successfully');
    window.location='../dashboard.php';
    </script>
    ";

}else{

    echo mysqli_error($conn);

}

?>