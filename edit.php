<?php
require('db.php');
include("auth.php");

$id = $_GET['id'];

$result = mysqli_query($con,
"SELECT * FROM new_record WHERE id='$id'");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $age = $_POST['age'];

    mysqli_query($con,
    "UPDATE new_record
    SET name='$name', age='$age'
    WHERE id='$id'");

    header("Location:view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Record</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form">

<h1>Update Record</h1>

<form method="post">

<p>
<input type="text"
name="name"
value="<?php echo $row['name']; ?>"
required>
</p>

<p>
<input type="text"
name="age"
value="<?php echo $row['age']; ?>"
required>
</p>

<p>
<input type="submit"
name="submit"
value="Update">
</p>

</form>

</div>

</body>
</html>