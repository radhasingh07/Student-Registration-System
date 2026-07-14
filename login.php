<?php
session_start();
include("db.php");
if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM admin
            WHERE username='$username'
            AND password='$password'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)==1)
    {
        $_SESSION['admin']=$username;
        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $error="Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
font-family:Arial;
background:#f5f5f5;
}
.login-box{
width:350px;
margin:100px auto;
background:white;
padding:30px;
border:2px solid navy;
border-radius:10px;
}
h2{
text-align:center;
color:navy;
margin-bottom:20px;
}
input{
width:100%;
padding:10px;
margin-bottom:15px;
}
button{
width:100%;
padding:10px;
background:navy;
color:white;
border:none;
cursor:pointer;
font-size:16px;
}
.error{
color:red;
text-align:center;
margin-bottom:10px;
}
</style>
</head>
<body>
<div class="login-box">
<h2>Admin Login</h2>
<?php
if(isset($error))
{
echo "<div class='error'>$error</div>";
}
?>
<form method="POST">
<input
type="text"
name="username"
placeholder="Username"
required>
<input
type="password"
name="password"
placeholder="Password"
required>
<button
type="submit"
name="login">
Login
</button>
</form>
</div>
</body>
</html>