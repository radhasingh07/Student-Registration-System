<?php
session_start();
if(!isset($_SESSION['admin']))
{
header("Location: login.php");
exit();
}
include("db.php");
?>
<?php
include("db.php");
$id=$_POST['id'];
$first_name=$_POST['first_name'];
$last_name=$_POST['last_name'];
$email=$_POST['email'];
$contact=$_POST['contact'];
$course=$_POST['course'];
$sql="UPDATE students SET
first_name='$first_name',
last_name='$last_name',
email='$email',
contact='$contact',
course='$course'
WHERE id=$id";
if(mysqli_query($conn,$sql))
{
header("Location:view.php");
}
else
{
echo "Error";
}?>