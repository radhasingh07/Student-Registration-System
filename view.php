<?php
session_start();
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
include("db.php");
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Students</title>
<link rel="stylesheet" href="style.css">
<style>
.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}
h2{
    text-align:center;
    color:navy;
    margin-bottom:20px;
}
.search-box{
    text-align:center;
    margin-bottom:20px;
}
.search-box input[type=text]{
    width:300px;
    padding:10px;
}
.search-box input[type=submit]{
    padding:10px 20px;
    background:navy;
    color:white;
    border:none;
    cursor:pointer;
}
table{
    width:100%;
    border-collapse:collapse;
}
th{
    background:navy;
    color:white;
    padding:12px;
}
td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}
tr:nth-child(even){
    background:#f2f2f2;
}
tr:hover{
    background:#ddd;
}
.edit{
    background:green;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}
.delete{
    background:red;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}
.edit:hover{
    background:darkgreen;
}
.delete:hover{
    background:darkred;
}
</style>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container">
<h2>Student Records</h2>
<div class="search-box">
<form action="search.php" method="GET">
<input
type="text"
name="search"
placeholder="Search by Name, Email or Contact"
required>
<input
type="submit"
value="Search">
</form>
</div>
<table>
<tr>
<th>ID</th>
<th>First Name</th>
<th>Last Name</th>
<th>Email</th>
<th>Contact</th>
<th>Course</th>
<th>Edit</th>
<th>Delete</th>
</tr>
<?php
if(mysqli_num_rows($result)>0)
{
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['first_name']); ?></td>
<td><?php echo htmlspecialchars($row['last_name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['contact']); ?></td>
<td><?php echo htmlspecialchars($row['course']); ?></td>
<td>
<a
class="edit"
href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>
</td>
<td>
<a
class="delete"
href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this student?')">
Delete
</a>
</td>
</tr>
<?php
}
}
else
{
?>
<tr>
<td colspan="8">No Student Records Found</td>
</tr>
<?php
}
?>
</table>
</div>
</body>
</html>