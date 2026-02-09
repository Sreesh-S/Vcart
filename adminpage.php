<?php
// Include database configuration
include('dbconfig.php');

// Initialize variables
$productid = $image = $title = $sub = $kg = $price = $type = $dailyoff = '';

// Database connection
$con = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);

// Insert product
if (isset($_POST['submit'])) {
    $image = $_POST['b'];
    $title = $_POST['c'];
    $sub = $_POST['d'];
    $kg = $_POST['e'];
    $price = $_POST['f'];
    $type = $_POST['g'];
    $dailyoff = $_POST['h'];

    $qry = "INSERT INTO products (image, title, sub, kg, price, type, dailyoff) VALUES ('$image', '$title', '$sub', '$kg', '$price', '$type', '$dailyoff')";
    $result = mysqli_query($con, $qry);

    if ($result) {
        echo '<script>alert("Product added successfully.");</script>';
    } else {
        echo '<script>alert("Error adding product.");</script>';
    }
}

// Update product
if (isset($_POST['submit2'])) {
    $productid = $_POST['a'];
    $image = $_POST['b'];
    $title = $_POST['c'];
    $sub = $_POST['d'];
    $kg = $_POST['e'];
    $price = $_POST['f'];
    $type = $_POST['g'];
    $dailyoff = $_POST['h'];

    $qry = "UPDATE products SET image='$image', title='$title', sub='$sub', kg='$kg', price='$price', type='$type', dailyoff='$dailyoff' WHERE productid='$productid'";
    $result = mysqli_query($con, $qry);

    if ($result) {
        echo '<script>alert("Product updated successfully.");</script>';
    } else {
        echo '<script>alert("Error updating product.");</script>';
    }
}

// Delete product
if (isset($_POST['submit3'])) {
    $productid = $_POST['aaa'];

    $qry = "DELETE FROM products WHERE productid='$productid'";
    $result = mysqli_query($con, $qry);

    if ($result) {
        echo '<script>alert("Product deleted successfully.");</script>';
    } else {
        echo '<script>alert("Error deleting product.");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>products section</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="productstyle.css">
    <style>

.card{
  transition: all 0.3s;
  border: 2px solid;
  border-radius: 20px;
  border-color: yellowgreen;
  box-shadow: 5px 5px 20px rgba( 1,  0.623,  0.623, 0.623);
  width: 13rem;
  margin: 20px;
  }


.row {
display: flex;
flex-wrap: wrap;
justify-content: center;
} 

.card:hover{
  transform: scale(105%);
}

.card-img-top{
  border-radius: 10px;
}

button:hover{
  transform: scale(1.2);
}
button{
  transition: all 0.3s;
}
</style>
</head>

</head>
<body>
  <!-- navbar code -->
<!--NAVBAR-->
<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
    <div class="container-fluid" id="head">
      <a class="navbar-brand" href="#"><img src="images/logonew.png" alt="" height="25" width="90px"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#head"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon" href="#head"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#insert">INSERT</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="#update">UPDATE</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="#delete">DELETE</a>
          </li>


        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>

        <div class="dropdown text-end">
          <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle show"
            data-bs-toggle="dropdown" aria-expanded="true">
            <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
          </a>
          <ul class="dropdown-menu text-small show" style="position: fixed; top: 60px; right: 10px;">
              <hr class="dropdown-divider">
          </li>
            <li><button class="btn btn-link dropdown-item" onclick="window.location.href='logout.php'">Sign out</button></li>
          </ul>
        </div>



      </div>
    </div>
  </nav>
<!-- INSERT -->
<div id="insert" class="container text-center " style="margin-top: 160px;">
    <div class="row">
        <div class="col">
            <h4>INSERT</h4>
        </div>
    </div>
</div>
<br><br>
<div class="card" style="width: 1200px; height: 700px ; margin-left:400px;">
    <div class="card-body">
        <form action="" method="post">
            <!-- Input fields for insert operation -->
            <div class="mb-3">
                <label for="image" class="form-label">Image URL</label>
                <input type="text" class="form-control" id="image" name="b" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="c" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Sub Title</label>
                <input type="text" class="form-control" id="sub" name="d" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Weights</label>
                <input type="text" class="form-control" id="kg" name="e" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">price</label>
                <input type="text" class="form-control" id="price" name="f" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">type</label>
                <input type="text" class="form-control" id="type" name="g" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Daily Fresh</label>
                <input type="text" class="form-control" id="dailyoff" name="h" required>
            </div>

            <center><input type="submit" name="submit" value="INSERT" class="btn btn-secondary"></center>
        </form>
    </div>
</div>
<br><br><br>

<!-- UPDATE -->
<div id="update" class="container text-center">
    <div class="row">
        <div class="col">
            <h4>UPDATE</h4>
        </div>
    </div>
</div>
<br><br>
<div class="card" style="width: 1200px; height: 700; margin-left:400px;">
    <div class="card-body">
        <form action="" method="post">
            <!-- Input fields for update operation -->
            <div class="mb-3">
                <label for="productid" class="form-label">Product ID</label>
                <input type="text" class="form-control" id="productid" name="a" required>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image URL</label>
                <input type="text" class="form-control" id="image" name="b" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Sub Title</label>
                <input type="text" class="form-control" id="sub" name="d" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Weights</label>
                <input type="text" class="form-control" id="kg" name="e" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">price</label>
                <input type="text" class="form-control" id="price" name="f" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">type</label>
                <input type="text" class="form-control" id="type" name="g" required>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Daily Fresh</label>
                <input type="text" class="form-control" id="dailyoff" name="h" >
            </div>


            <center><input type="submit" name="submit2" value="UPDATE" class="btn btn-secondary"></center>
        </form>
    </div>
</div>
<br><br><br>

<!-- DELETE -->
<div id="delete" class="container text-center">
    <div class="row">
        <div class="col">
            <h4>DELETE</h4>
        </div>
    </div>
</div>
<br><br>
<div class="card" style="width: 1200px; height: 200px;margin-left:400px;">
    <div class="card-body">
        <form action="" method="post">
            <!-- Input fields for delete operation -->
            <div class="mb-3">
                <label for="productid" class="form-label">Product ID</label>
                <input type="text" class="form-control" id="productid" name="aaa" required>
            </div>

            <center><input type="submit" name="submit3" value="DELETE" class="btn btn-secondary"></center>
        </form>
    </div>
</div>
<!--location-->
<div class="container text-center mt-5 py-5">
    <h3>
        BLOG
    </h3>
    <hr class="mx-auto">
</div>
<div class="row mx-auto container-fluid">
    <div class="product text-center col-12">

        <div class="col-12">
            <h1 class="text-dark">VCART - fresh and organic veggies</h1>
            <h4>kerala</h4>
            <h4>kottayam</h4>
            <p>contact: 8129410562</p>
            <p>Email : <a href="#" class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">vcartservices@gmail.com</a></p>
        </div>
        <div class="col-12">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1475.4919576314655!2d76.52204603957374!3d9.59206442328255!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b062b08daaaaaab%3A0x58307f67eb473317!2sMall%20of%20Joy!5e0!3m2!1sen!2sin!4v1698324479755!5m2!1sen!2sin"
                width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
