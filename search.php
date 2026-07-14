<?php
session_start();
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
include("db.php");
$search = "";
if(isset($_GET['search']))
{
    $search = trim($_GET['search']);
}
if($search != "")
{
    $sql = "SELECT * FROM students
            WHERE first_name LIKE '%$search%'
            OR last_name LIKE '%$search%'
            OR email LIKE '%$search%'
            OR contact LIKE '%$search%'
            OR course LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM students";
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Search Students</title>
<link rel="stylesheet" href="style.css">
<style>
.container{
    width:90%;
    margin:30px auto;
}
h2{
    text-align:center;
    color:navy;
}
form{
    text-align:center;
    margin:20px 0;
}
input[type=text]{
    width:300px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}
input[type=submit]{
    padding:10px 20px;
    background:navy;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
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
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
}
.delete{
    background:red;
    color:white;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
}
.edit:hover{
    background:darkgreen;
}
.delete:hover{
    background:darkred;
}
.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:navy;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container">
<h2>Search Students</h2>
<form method="GET" action="search.php">
<input
type="text"
name="search"
placeholder="Search by Name, Email, Contact or Course"
value="<?php echo htmlspecialchars($search); ?>">
<input
type="submit"
value="Search">
</form>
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
<td colspan="8">No Student Found</td>
</tr>
<?php
}
?>
</table>
<br>
<a class="back" href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>