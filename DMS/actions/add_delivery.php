<?php

include "../config.php";

$tracking = mysqli_real_escape_string($conn,
$_POST['tracking_number']);

$customer = mysqli_real_escape_string($conn,
$_POST['customer_name']);

$address = mysqli_real_escape_string($conn,
$_POST['address']);

$receiver = mysqli_real_escape_string($conn,
$_POST['receiver_name']);

$contact = mysqli_real_escape_string($conn,
$_POST['contact_number']);

$driver = mysqli_real_escape_string($conn,
$_POST['driver_id']);

$status = mysqli_real_escape_string($conn,
$_POST['status']);

$date = mysqli_real_escape_string($conn,
$_POST['delivery_date']);

$query = mysqli_query($conn,

"INSERT INTO deliveries

(
tracking_number,
customer_name,
address,
receiver_name,
contact_number,
driver_id,
status,
delivery_date
)

VALUES

(
'$tracking',
'$customer',
'$address',
'$receiver',
'$contact',
'$driver',
'$status',
'$date'
)"

);

if($query){

    echo "
    <script>
    alert('Package added successfully');
    window.location='../dashboard.php';
    </script>
    ";

}else{

    echo mysqli_error($conn);

}

?>