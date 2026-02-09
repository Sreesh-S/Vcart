<?php 
session_start();

include('dbconfig.php');

$loginok = false;
$pb = false;
if(isset($_POST['submit']))
{ 
  $pb = true;
  $email=$_POST['em'];
  $password=$_POST['pwd'];
  $conn=mysqli_connect($dbhost,$dbusername,$dbpass,$dbschema);
  if(!$conn)
  {
    echo "Connection failed!!";
    die();
  }

  $sql = "SELECT * FROM signin WHERE email='$email' AND  password='$password';";
  $result = mysqli_query($conn, $sql);
  if(mysqli_num_rows($result) > 0)
  {
    $row = mysqli_fetch_row($result);
    $_SESSION['userid'] = $row[0];
    $_SESSION['cart'] = [];
    mysqli_close($conn);
    header('location: home.php');
  }
  else
  {
    //echo "Login failed!! incorrect email or password";
    $loginok = false;
  }

  mysqli_close($conn);
  //die();
}
?>


<!doctype html>
<html lang="en">

<head>
    <title> login form </title>
    <link rel="stylesheet" href="stylesheet.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>loginform</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="fonts.css" rel="stylesheet">
    <link href="stylesheet.css" rel="stylesheet">
</head>

<body>

    <div id="LoginFailed" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Login Failed!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Login failed! Please provide the correct login credentials.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="images/logonew.png" alt="Bootstrap" width="35%" height="25%">
            </a>
        </div>
    </nav>
    <div class="loginbox">
        <img src="images/user.png" class="avatar">
        <h1> login Here</h1>
        <form action="" method="post">
            <p>Email</p>
            <input type="email" name="em" placeholder="Enter your email" required>
            <br>
            <p>Password</p>
            <input type="password" name="pwd" placeholder="Enter Password" required>
            <br><br>
            <input type="submit" name="submit" value="login">
            <div class="sign">
                &nbsp;&nbsp;&nbsp;&nbsp;Don't have a account : <a href="signin.php">signin?</a>
            </div>
        </form>
    </div>
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>

    <script>
    var loginok = "<?php echo $loginok; ?>";
    var pb = "<?php echo $pb; ?>";

    if (pb == true) {
        if (loginok == false) {
            const myModal = new bootstrap.Modal(document.getElementById('LoginFailed'), {});
            myModal.show();
        }
    }
    </script>
</body>

</html>