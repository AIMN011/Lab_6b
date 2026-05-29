<?php
require('db.php');
include("auth.php");

$status = "";

if(isset($_POST['new']) && $_POST['new']==1){

    $trn_date = date("Y-m-d H:i:s");
    $name = $_REQUEST['name'];
    $age = $_REQUEST['age'];
    $submittedby = $_SESSION["username"];

    $ins_query = "INSERT INTO new_record
    (trn_date,name,age,submittedby)
    VALUES
    ('$trn_date','$name','$age','$submittedby')";

    mysqli_query($con,$ins_query);

    $status = "New Record Inserted Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Insert Record</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form">

<p>
<a href="dashboard.php">Dashboard</a> |
<a href="view.php">View Records</a> |
<a href="logout.php">Logout</a>
</p>

<h1>Insert New Record</h1>

<form method="post">
<input type="hidden" name="new" value="1">

<p>
<input type="text" name="name" placeholder="Enter Name" required>
</p>

<p>
<input type="text" name="age" placeholder="Enter Age" required>
</p>

<p>
<input type="submit" value="Submit">
</p>

</form>

<p><?php echo $status; ?></p>

</div>

</body>
</html>