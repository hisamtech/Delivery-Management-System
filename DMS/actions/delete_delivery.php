<?php

include "../config.php";

$id = $_GET['id'];

mysqli_query($conn,

"DELETE FROM deliveries
WHERE id='$id'"

);

header("Location: ../dashboard.php");
?>