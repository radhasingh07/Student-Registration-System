<?php
session_start();
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
include("db.php");
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
<style>
.container{
    width:450px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}
h2{
    text-align:center;
    color:navy;
}
input[type=text],
input[type=email],
input[type=number]{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}
input[type=submit]{
    width:100%;
    padding:12px;
    background:navy;
    color:white;
    border:none;
    cursor:pointer;
    border-radius:5px;
}
input[type=submit]:hover{
    background:#003399;
}
</style>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container">
<h2>Edit Student</h2>
<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<label>First Name</label>
<input
type="text"
name="first_name"
value="<?php echo htmlspecialchars($row['first_name']); ?>"
required>
<label>Last Name</label>
<input
type="text"
name="last_name"
value="<?php echo htmlspecialchars($row['last_name']); ?>"
required>
<label>Email</label>
<input
type="email"
name="email"
value="<?php echo htmlspecialchars($row['email']); ?>"
required>
<label>Contact</label>
<input
type="number"
name="contact"
value="<?php echo htmlspecialchars($row['contact']); ?>"
required>
<label>Course</label>
<input
type="text"
name="course"
value="<?php echo htmlspecialchars($row['course']); ?>"
required>
<input
type="submit"
value="Update Student">
</form>
</div>
</body>
</html>