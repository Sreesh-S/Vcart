<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>foodsite</title>
  <link rel="stylesheet" href="homestylesheet.css">
  <link rel="stylesheet" href="https://cdn.jsdeliver.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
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
            <a class="nav-link active" aria-current="page" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="#features">Features</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="#Reviews">Reviews</a>
          </li>

          <li class="nav-item">
            <a class="nav-link active" href="#Blogs">Blogs</a>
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
            <li><button class="btn btn-link dropdown-item" onclick="window.location.href='logout.php'">Sign out</button>
            </li>
          </ul>
        </div>



      </div>
    </div>
  </nav>
  <!--closed navbar-->
  <!--corusel-->
  <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
        aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
        aria-label="Slide 2"></button>

    </div>
    <div class="carousel-inner" id="home">
      <div class="carousel-item active" data-bs-interval="10000">
        <img src="images/ban11.jpg" class="slide d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block">
          <h5 class="text-dark">Fresh And Organic </h5>
          <p class="text-dark">Products For You</p>
        </div>
      </div>
      <div class="carousel-item" data-bs-interval="1200">
        <img src="images/banner-img1.jpg" class="slide d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block">
          <h5 class="text-dark">Let's head to our Product Section</h5>
          <p><a href="products.php"
              class="link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Click Here</a>
          </p>

        </div>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>

  </div>
  <!--options section-->
  <div class="container text-center mt-5">
    <a href="products.php" style="text-decoration: none; color: inherit;">
      <div class="card bg-light p-4"
        style="border: 2px solid #007BFF; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
        <h3 class="mb-4"
          style="font-family: 'Georgia', serif; text-shadow: 3px 2px 2px rgba(200, 300, 10, 0.5); color: #007BFF;">
          Explore Our Products
        </h3>
        <p class="lead" style="color: #black; "><b>Discover a variety of fresh and organic products. Click to start your
            journey.</b></p>
        <buttonb class="btn btn-primary btn-lg" style="background-color: #007BFF; border: none;">Click Here</button>
      </div>
    </a>
  </div>
  <br>
  <!--features section-->

  <h1 class="text-center text-bg-success p-2 " id="features">Features</h1>
  <div class="container">
    <center>
      <div class="row">
        <div class="col-4">
          <div class="card border-2 border-warning" style="width: 15rem; height: 21rem;">
            <img src="images/feature-img-1.png" class="card-img-top" alt="...">
            <div class="card-body text-center ">
              <h5 class="card-title">Fresh and Organic </h5>
              <p class="card-text">We provides Fresh and Organic products </p>
              <a href="fresh.html" class="btn btn-primary">know More</a>
            </div>
          </div>
        </div>
        <div class="col-4">
          <div class="card border-2 border-warning" style="width: 15rem; height: 21rem;">
            <img src="images/feature-img-2.png" class="card-img-top -33px" alt="...">
            <div class="card-body text-center active">
              <h5 class="card-titl
              e">Free Delivary</h5>
              <p class="card-text"> Fast and free delivary avilable.No add on charges for delivary </p>
              <a href="delivary.html" class="btn btn-primary ">know More</a>
            </div>
          </div>
        </div>
        <div class="col-4">
          <div class="card border-2 border-warning" style="width: 15rem;  height: 21rem;">
            <img src="images/feature-img-3.png" class="card-img-top" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title">Easy Payment</h5>
              <p class="card-text"> We provide online and cash on delivary</p>
              <a href="payment.html" class="btn btn-primary">know More</a>
            </div>
          </div>
        </div>
      </div>
    </center>
  </div>
  <br>
  <!--reviews-->
  <br>
  <h1 class="text-center text-bg-warning p-2" id="Reviews">Reviews</h1>
  <br>
  <div class="container">
    <div class="row">
      <div class="col-3">
        <div class="card border-2 border-warning" style="width: 14rem;  height: 30rem;border-radius:20rem;">
          <img src="images/pic-1.png" class="card-img-top" style="border-radius:20rem;" alt="...">
          <div class="card-body text-center ">
            <h5 class="card-title">Hari</h5>
            <p><img src="images/review.png" style="width: 8rem; height: 2rem;" alt=""></p>
            <p class="card-text">Internationally most trusted and genuine platform. Products are original and costumer
              service is osm. </p>
          </div>
        </div>
      </div>
      <div class="col-3">
        <div class="card border-2 border-warning" style="width: 14rem;  height: 30rem;border-radius:20rem;">
          <img src="images/pic-2.png" class="card-img-top -33px" style="border-radius:20rem;" alt="...">
          <div class="card-body text-center active">
            <h5 class="card-title">Megha</h5>
            <p><img src="images/review.png" style="width: 8rem; height: 2rem;" alt=""></p>
            <p class="card-text">Everything is perfect. Proud to be an vcart Costumer </p>
          </div>
        </div>
      </div>
      <div class="col-3">
        <div class="card border-2 border-warning" style="width: 14rem;  height: 30rem;border-radius:20rem;">
          <img src="images/pic-3.png" class="card-img-top" style="border-radius:20rem;" alt="...">
          <div class="card-body text-center">
            <h5 class="card-title">Joel</h5>
            <p><img src="images/review.png" style="width: 8rem; height: 2rem;" alt=""></p>
            <p class="card-text">Best online veggies shoping app.very easy to use .thq vcart for your services</p>
          </div>
        </div>
      </div>
      <div class="col-3">
        <div class="card border-2 border-warning" style="width: 14rem;  height: 30rem;border-radius:20rem;">
          <img src="images/pic-4.png" class="card-img-top" style="border-radius:20rem;" alt="...">
          <div class="card-body text-center">
            <h5 class="card-title">Diya</h5>
            <p><img src="images/review.png" style="width: 8rem; height: 2rem;" alt=""></p>
            <p class="card-text">its a best site that provide us with faster servicess and the products are very
              fresh.tnq</p>

          </div>
        </div>
      </div>
    </div>
  </div>
  <br>

  <!--location-->
  <div class="container text-center mt-5 py-5" id="Blogs">
    <h3>
      BLOG
    </h3>
    <hr class="mx-auto">

  </div>
  <div class="row mx-auto container-fluid">
    <div class="product text-center  col-12">

      <div class="col-12">
        <h1 class="text-dark">VCART - fresh and organic veggies</h1>
        <h4>kerala</h4>
        <h4>kottayam</h4>
        <p>contact: 8129410562</p>
        <p>Email : <a href="#"
            class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">vcartservices@gmail.com</a>
        </p>
      </div>
      <div class="col-12">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1475.4919576314655!2d76.52204603957374!3d9.59206442328255!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b062b08daaaaaab%3A0x58307f67eb473317!2sMall%20of%20Joy!5e0!3m2!1sen!2sin!4v1698324479755!5m2!1sen!2sin"
          width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>