<?php

$dbhost = "localhost";
$dbusername = "root";
$dbpass = "";
$dbschema = "bcamin";


if(isset($_POST['submit']))
{
if ($_POST['pwd'] !== $_POST['tpwd']) {
    // The passwords do not match.
    echo 'Passwords do not match.';
    exit();
}


$name=$_POST['nm'];
$phonenumber=$_POST['nb'];
$email=$_POST['em'];
$password=$_POST['pwd'];
$cpassword=$_POST['tpwd'];


$con=mysqli_connect($dbhost,$dbusername,$dbpass,$dbschema);
$qry="insert into signin (name,phonenumber,email,password,cpassword) values('$name','$phonenumber','$email','$password','$cpassword')";
$cnt=mysqli_query($con,$qry);

if($cnt>0)
header('Location: home.php');
exit();
}
?>

<!doctype html>
<html lang="en">
<head>
 <title> signup form </title> 
 <link rel="stylesheet" href="style2.css">
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>loginform</title>
 <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet" >
</head>
<body>

    <nav class="navbar bg-body-transparent">
        <div class="container">
          <a class="navbar-brand" href="#">
            <img src="images/logonew.png" alt="Bootstrap" width="35%" height="25%">
          </a>
        </div>
      </nav>
        <div class="loginbox">
        <img src="images/user.png" class="avatar">
       <h3> SignIn</h3>
     <form action="" method="post">
       <p>Name</p>
       <input type="text" name="nm" placeholder="Enter your name" required>
       <br>
       <p>Phone Number</p>
        <input type="number" name="nb"  placeholder="Enter your email" required>
        <br>
        <p>Email</p>
        <input type="email" name="em"  placeholder="Enter your email" required>
        <br>
        <p>Password</p>
        <input type="password"  name="pwd" placeholder="Enter Password" required>
        <br>
        <p>Conform Password</p>
        <input type="password"  name="tpwd" placeholder="Enter Password" required>
        <input type="hidden" name="password_error" value="">
        <br><br>
        <input type="submit" name="submit" value="LogIn" >
        <div style="display: flex; justify-content: space-between; margin-top: 10px; font-size: 14px;">
            <a href="index.php" style="color: #ffc107; text-decoration: none;">Already have an account? Login</a>
            <a href="adminsign.php" style="color: #ffc107; text-decoration: none;">ADMIN?</a>
        </div>
      </form>
    </div>
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js" ></script>


</body>
</html>