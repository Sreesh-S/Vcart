<?php 
session_start();
include('dbconfig.php');

$loginok = false;
$pb = false;

if (isset($_POST['submit'])) { 
  $pb = true;
  $email = $_POST['em'];
  $password = $_POST['pwd'];
  
  $conn = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
  if (!$conn) {
    echo "Connection failed!!";
    die();
  }

  $email = mysqli_real_escape_string($conn, $email);
  $password = mysqli_real_escape_string($conn, $password);

  $sql = "SELECT * FROM admin WHERE email='$email' AND password='$password';";
  $result = mysqli_query($conn, $sql);
  
  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_row($result);
    $_SESSION['userid'] = $row[0];
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['cart'] = [];
    mysqli_close($conn);
    header('location: adminpage.php');
    exit();
  } else {
    $loginok = false;
  }
  mysqli_close($conn);
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VCART - Admin Login</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Inter:wght@400;500;600&display=swap');

    :root {
      --primary-dark: #1b3824;
      --primary-brand: #2d6a4f;
      --bg-cream: #fafaf9;
      --text-charcoal: #1c1917;
      --text-muted: #57534e;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-cream);
      color: var(--text-charcoal);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-container {
      background-color: #ffffff;
      border: 1px solid rgba(27, 56, 36, 0.08);
      border-radius: 24px;
      padding: 40px;
      width: 100%;
      max-width: 440px;
      box-shadow: 0 10px 30px -10px rgba(27, 56, 36, 0.08);
    }

    .login-logo {
      text-align: center;
      margin-bottom: 30px;
    }

    .login-logo img {
      height: 40px;
      width: auto;
    }

    .login-title {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: 1.8rem;
      text-align: center;
      color: var(--primary-dark);
      margin-bottom: 8px;
    }

    .login-subtitle {
      color: var(--text-muted);
      font-size: 0.9rem;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-label {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--primary-dark);
    }

    .form-control {
      border: 1px solid rgba(27, 56, 36, 0.15);
      border-radius: 10px;
      padding: 12px 16px;
      font-size: 0.95rem;
      transition: all 0.25s ease;
    }

    .form-control:focus {
      border-color: var(--primary-brand);
      box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.12);
      outline: none;
    }

    .btn-login {
      background-color: var(--primary-dark);
      color: white;
      border: none;
      font-weight: 600;
      padding: 12px;
      border-radius: 10px;
      width: 100%;
      transition: all 0.25s ease;
      margin-top: 10px;
    }

    .btn-login:hover {
      background-color: var(--primary-brand);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(45, 106, 79, 0.15);
    }

    .back-home {
      display: block;
      text-align: center;
      margin-top: 25px;
      font-size: 0.85rem;
      color: var(--primary-brand);
      text-decoration: none;
      font-weight: 500;
    }

    .back-home:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="login-container">
    <div class="login-logo">
      <img src="images/logonew.png" alt="VCART Logo">
    </div>
    
    <h1 class="login-title">Admin Dashboard</h1>
    <p class="login-subtitle">Sign in to manage product catalogs</p>
    
    <?php if ($pb && !$loginok): ?>
      <div class="alert alert-danger" role="alert" style="font-size: 0.85rem; border-radius: 10px;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> Incorrect admin email or password.
      </div>
    <?php endif; ?>

    <form action="" method="post">
      <div class="mb-3">
        <label for="em" class="form-label">Admin Email</label>
        <input type="email" class="form-control" id="em" name="em" placeholder="admin@vcarmarket.com" required autocomplete="email">
      </div>
      
      <div class="mb-4">
        <label for="pwd" class="form-label">Password</label>
        <input type="password" class="form-control" id="pwd" name="pwd" placeholder="••••••••" required autocomplete="current-password">
      </div>
      
      <button type="submit" name="submit" class="btn-login">Sign In <i class="bi bi-box-arrow-in-right ms-1"></i></button>
      
      <a href="home.php" class="back-home"><i class="bi bi-arrow-left me-1"></i> Back to Homepage</a>
    </form>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>