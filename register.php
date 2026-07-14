<?php
include("db.php");
$first_name=$_POST['first_name'];
$first_name = trim($first_name);
if(empty($first_name))
{
    die("First Name is required.");
}
if(!preg_match("/^[a-zA-Z ]+$/",$first_name))
{
    die("First Name can contain only letters.");
}
$last_name=$_POST['last_name'];
$last_name = trim($last_name);
if(empty($last_name))
{
    die("Last Name is required.");
}
if(!preg_match("/^[a-zA-Z ]+$/",$last_name))
{
    die("Last Name can contain only letters.");
}
$dob=$_POST['dob'];
if(empty($dob))
{
    die("Date of Birth is required.");
}
if($dob > date("Y-m-d"))
{
    die("Date of Birth cannot be in the future.");
}
$gender=$_POST['gender'];
$address=$_POST['address'];
$address = trim($address);
if(empty($address))
{
    die("Address is required.");
}
$contact=$_POST['contact'];
$contact = trim($contact);
if(empty($contact))
{
    die("Contact Number is required.");
}
if(!preg_match("/^[0-9]{10}$/", $contact))
{
    die("Contact Number must contain exactly 10 digits.");
}
$alt_contact=$_POST['alt_contact'];
$alt_contact = trim($alt_contact);
if(!empty($alt_contact))
{
    if(!preg_match("/^[0-9]{10}$/", $alt_contact))
    {
        die("Alternative Contact Number must contain exactly 10 digits.");
    }
}
$email=$_POST['email'];
$email = trim($email);
if(empty($email))
{
    die("Email is required.");
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    die("Please enter a valid email address.");
}
$alt_email=$_POST['alt_email'];
$alt_email = trim($alt_email);
if(!empty($alt_email))
{
    if(!filter_var($alt_email, FILTER_VALIDATE_EMAIL))
    {
        die("Please enter a valid Alternative Email.");
    }
}
$course=$_POST['course'];
if(empty($course))
{
    die("Please select a Grade.");
}
$previous_school=$_POST['previous_school'];
$previous_school = trim($previous_school);
if(empty($previous_school))
{
    die("Previous School is required.");
}
$check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
if(mysqli_num_rows($check) > 0)
{
    die("Email already registered.");
}
$sql="INSERT INTO students(first_name,last_name,dob,gender,address,contact,alt_contact,email,alt_email,course,previous_school)
VALUES('$first_name','$last_name','$dob','$gender','$address','$contact','$alt_contact','$email','$alt_email','$course','$previous_school')";
if(mysqli_query($conn,$sql))
{
echo "Registration Successful";
}
else
{
echo mysqli_error($conn);
}
mysqli_close($conn);
?>