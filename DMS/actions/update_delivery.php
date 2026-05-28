<?php

include "../config.php";

$id = $_GET['id'];

mysqli_query($conn,

"UPDATE deliveries
SET status='Delivered'
WHERE id='$id'"

);

header("Location: ../dashboard.php");

?>