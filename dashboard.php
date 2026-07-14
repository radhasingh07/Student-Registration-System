<?php include("navbar.php"); ?>
<?php
session_start();
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
include("db.php");
// Total Students
$total = mysqli_query($conn,"SELECT * FROM students");
$total_students = mysqli_num_rows($total);
// Male Students
$male = mysqli_query($conn,"SELECT * FROM students WHERE gender='Male'");
$total_male = mysqli_num_rows($male);
// Female Students
$female = mysqli_query($conn,"SELECT * FROM students WHERE gender='Female'");
$total_female = mysqli_num_rows($female);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1 class="title">Student Registration Dashboard</h1>
<div class="cards">
<div class="card">
<h2>Total Students</h2>
<h1><?php echo $total_students; ?></h1>
</div>
<div class="card">
<h2>Male Students</h2>
<h1><?php echo $total_male; ?></h1>
</div>
<div class="card">
<h2>Female Students</h2>
<h1><?php echo $total_female; ?></h1>
</div>
<div class="card">
<h2>Welcome</h2>
<h1><?php echo $_SESSION['admin']; ?></h1>
</div>
</div>
<div class="buttons">
<a href="index.html">Register Student</a>
<a href="view.php">View Students</a>
<a href="search.php">Search Student</a>
<a href="logout.php">Logout</a>
</div>
</div>
</body>
</html>