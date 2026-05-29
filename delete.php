<?php

require('db.php');

$id = $_GET['id'];

mysqli_query($con,
"DELETE FROM new_record WHERE id='$id'");

header("Location:view.php");

?>