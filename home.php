<?php
session_start();
include('dbconfig.php');

$is_logged_in = false;
$username = "Guest";
$numcart = 0;

if (isset($_SESSION['userid'])) {
    $is_logged_in = true;
    $conn = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
    if ($conn) {
        $userid = mysqli_real_escape_string($conn, $_SESSION['userid']);
        $sql = "SELECT name FROM signin WHERE userid='$userid';";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $username = $row['name'];
        }
        mysqli_close($conn);
    }
} else {
    // Redirect to login if session is not active
    header('location: index.php');
    exit();
}

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $numcart = count($_SESSION['cart']);
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VCART - Premium Organic Market</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Custom Editorial Stylesheet -->
  <link rel="stylesheet" href="homestylesheet.css">
</head>

<body>

  <!-- EDITORIAL HEADER -->
  <header class="editorial-header">
    <div class="container h-100 d-flex align-items-center justify-content-between">
      
      <!-- Brand Logo -->
      <a href="home.php" class="logo-wrapper">
        <img src="images/logonew.png" alt="VCART logo">
      </a>
      
      <!-- Editorial Navigation Links -->
      <nav class="d-none d-lg-block">
        <ul class="editorial-nav">
          <li><a href="#home" class="editorial-nav-link active">Home</a></li>
          <li><a href="products.php" class="editorial-nav-link">Shop Products</a></li>
          <li><a href="#categories" class="editorial-nav-link">Categories</a></li>
          <li><a href="#Reviews" class="editorial-nav-link">Testimonials</a></li>
          <li><a href="#Blogs" class="editorial-nav-link">Contacts</a></li>
        </ul>
      </nav>
      
      <!-- Header Actions -->
      <div class="header-actions">
        <!-- Search Trigger -->
        <button class="search-icon-btn" onclick="toggleSearch()" title="Search site">
          <i class="bi bi-search"></i>
        </button>
        
        <!-- Cart Bag Button -->
        <a href="procart.php" class="bag-btn" title="View Cart">
          <i class="bi bi-bag"></i>
          <?php if ($numcart > 0): ?>
            <span class="bag-badge"><?php echo $numcart; ?></span>
          <?php endif; ?>
        </a>
        
        <!-- User Profile Dropdown -->
        <div class="dropdown text-end">
          <button class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://github.com/mdo.png" alt="<?php echo htmlspecialchars($username); ?>" width="34" height="34" class="rounded-circle">
          </button>
          <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li class="px-3 py-2">
              <span class="d-block fw-bold text-dark" style="font-size: 0.9rem;">Hello, <?php echo htmlspecialchars($username); ?></span>
              <span class="d-block text-muted" style="font-size: 0.75rem;">Premium Member</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="products.php"><i class="bi bi-bag me-2"></i> Browse Items</a></li>
            <li><a class="dropdown-item" href="procart.php"><i class="bi bi-cart me-2"></i> Open Cart</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a></li>
          </ul>
        </div>
      </div>
      
    </div>
  </header>

  <!-- SPLIT HERO SECTION -->
  <section class="hero-section container" id="home">
    <div class="row align-items-center g-5">
      <!-- Left Editorial Intro -->
      <div class="col-lg-7">
        <h1 class="hero-editorial-title">
          Fresh harvests, <span>plucked daily</span>, delivered to your table.
        </h1>
        <p class="hero-editorial-desc">
          We bring high-quality organic fruits, vegetables, and aromatic spices grown by local farmers directly to your home. Eat pure, live healthy.
        </p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="products.php" class="btn-editorial btn-editorial-dark">Explore Organic Selection <i class="bi bi-arrow-right"></i></a>
          <a href="#categories" class="btn-editorial btn-editorial-outline">Browse Categories</a>
        </div>
      </div>
      
      <!-- Right Spotlight Card -->
      <div class="col-lg-5">
        <div class="spotlight-card">
          <span class="spotlight-tag">Fresh spotlight</span>
          <h2 class="spotlight-title">Organic Avocado</h2>
          <div class="spotlight-price">₹120.00 / kg</div>
          <div class="spotlight-image-wrapper">
            <img src="proimages/avocado.jpg" alt="Organic Avocado">
          </div>
          <a href="products.php" class="btn-editorial btn-editorial-dark w-100 justify-content-center">Shop Now</a>
        </div>
      </div>
    </div>
  </section>

  <!-- BENTO CATEGORIES GRID -->
  <section class="bento-section container" id="categories">
    <div class="row mb-4 align-items-end">
      <div class="col-md-8">
        <h2 class="section-editorial-title">Direct from <span>local soils</span></h2>
      </div>
      <div class="col-md-4 text-md-end">
        <p class="text-muted d-none d-md-block m-0">Explore our curated selections</p>
      </div>
      <div class="col-12"><hr class="my-3 opacity-10"></div>
    </div>
    
    <div class="row g-4">
      <!-- Box 1 (Vegetables) -->
      <div class="col-lg-8 col-md-12">
        <a href="products.php#daily" class="bento-item">
          <div>
            <h3 class="bento-title">Daily Fresh Greens</h3>
            <p class="bento-desc">Crisp vegetables harvested fresh every morning and delivered immediately.</p>
          </div>
          <div class="bento-action-link">Explore Vegetables <i class="bi bi-arrow-right"></i></div>
          <img src="images/feature-img-1.png" alt="Vegetables" class="bento-bg-image">
        </a>
      </div>
      
      <!-- Box 2 (Fruits) -->
      <div class="col-lg-4 col-md-6">
        <a href="products.php#fruits" class="bento-item">
          <div>
            <h3 class="bento-title">Organic Fruits</h3>
            <p class="bento-desc">Sweet, nutrient-dense fruits packed with natural vitamins.</p>
          </div>
          <div class="bento-action-link">Explore Fruits <i class="bi bi-arrow-right"></i></div>
          <img src="proimages/apple.jpg" alt="Fruits" class="bento-bg-image" style="max-height: 70%; right: -5px;">
        </a>
      </div>
      
      <!-- Box 3 (Spices) -->
      <div class="col-lg-4 col-md-6">
        <a href="products.php#spice" class="bento-item">
          <div>
            <h3 class="bento-title">Spices & Combos</h3>
            <p class="bento-desc">Aromatic condiments, freshly powdered spices and blends.</p>
          </div>
          <div class="bento-action-link">Explore Spices <i class="bi bi-arrow-right"></i></div>
          <img src="proimages/masalacombo.jpg" alt="Spices" class="bento-bg-image" style="border-radius: 12px; max-height: 70%; right: -5px;">
        </a>
      </div>
      
      <!-- Box 4 (Promise Card) -->
      <div class="col-lg-8 col-md-12">
        <div class="bento-item accent-gold">
          <div>
            <h3 class="bento-title">Our Promise to You</h3>
            <p class="bento-desc">Zero chemical additives. We support eco-friendly local agriculture and offer free shipping on all orders in Kerala.</p>
          </div>
          <div class="d-flex gap-4 flex-wrap mt-3">
            <span><i class="bi bi-truck me-2"></i> Free Delivery</span>
            <span><i class="bi bi-shield-check me-2"></i> Secure Payments</span>
            <span><i class="bi bi-flower1 me-2"></i> 100% Organic</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUCT SPOTLIGHT GALLERY -->
  <section class="spotlight-section container">
    <div class="row mb-4 align-items-end">
      <div class="col-md-8">
        <h2 class="section-editorial-title">Spotlight <span>Harvests</span></h2>
      </div>
      <div class="col-md-4 text-md-end">
        <a href="products.php" class="section-editorial-link">View all 41 items <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="col-12"><hr class="my-3 opacity-10"></div>
    </div>
    
    <div class="row g-4">
      <!-- Item 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="product-item-card">
          <div class="product-image-container">
            <img src="proimages/carrot.jpg" alt="Carrot">
          </div>
          <div class="product-meta">
            <span class="product-category-tag">Vegetables</span>
            <h4 class="product-item-name">Organic Carrot</h4>
            <div class="product-price-row">
              <span class="product-item-price">₹60.00 / kg</span>
              <button onclick="window.location.href='products.php'" class="product-add-btn" title="Add to Cart">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Item 2 -->
      <div class="col-lg-3 col-md-6">
        <div class="product-item-card">
          <div class="product-image-container">
            <img src="proimages/tomato.jpg" alt="Tomato">
          </div>
          <div class="product-meta">
            <span class="product-category-tag">Vegetables</span>
            <h4 class="product-item-name">Fresh Tomato</h4>
            <div class="product-price-row">
              <span class="product-item-price">₹45.00 / kg</span>
              <button onclick="window.location.href='products.php'" class="product-add-btn" title="Add to Cart">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Item 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="product-item-card">
          <div class="product-image-container">
            <img src="proimages/avocado.jpg" alt="Avocado">
          </div>
          <div class="product-meta">
            <span class="product-category-tag">Fruits</span>
            <h4 class="product-item-name">Premium Avocado</h4>
            <div class="product-price-row">
              <span class="product-item-price">₹120.00 / kg</span>
              <button onclick="window.location.href='products.php'" class="product-add-btn" title="Add to Cart">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Item 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="product-item-card">
          <div class="product-image-container">
            <img src="proimages/garlic.jpg" alt="Garlic">
          </div>
          <div class="product-meta">
            <span class="product-category-tag">Spices & Blends</span>
            <h4 class="product-item-name">Whole Garlic</h4>
            <div class="product-price-row">
              <span class="product-item-price">₹140.00 / kg</span>
              <button onclick="window.location.href='products.php'" class="product-add-btn" title="Add to Cart">
                <i class="bi bi-plus-lg"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS SECTION -->
  <section class="testimonials-section py-5 my-5 bg-light" id="Reviews">
    <div class="container">
      <div class="row mb-4 align-items-end">
        <div class="col-md-8">
          <h2 class="section-editorial-title">Customer <span>journals</span></h2>
        </div>
        <div class="col-md-4 text-md-end">
          <p class="text-muted d-none d-md-block m-0">Feedback from the VCART family</p>
        </div>
        <div class="col-12"><hr class="my-3 opacity-10"></div>
      </div>
      
      <div class="row g-4">
        <!-- Review 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-editorial-card">
            <p class="testimonial-editorial-text">
              "VCART has completely changed how we shop for groceries. The vegetables are fresh and always packed beautifully."
            </p>
            <div class="testimonial-editorial-author">
              <div class="author-avatar">
                <img src="images/pic-2.png" alt="Megha">
              </div>
              <div class="author-info">
                <h6>Megha S.</h6>
                <span>Kottayam</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Review 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-editorial-card">
            <p class="testimonial-editorial-text">
              "The platform is extremely genuine and delivery is remarkably fast. Customer service responds in minutes."
            </p>
            <div class="testimonial-editorial-author">
              <div class="author-avatar">
                <img src="images/pic-1.png" alt="Hari">
              </div>
              <div class="author-info">
                <h6>Hari Prasad</h6>
                <span>Kochi</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Review 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-editorial-card">
            <p class="testimonial-editorial-text">
              "The garlic and carrots are of premium quality. Finding pure, pesticide-free fresh food locally has never been easier."
            </p>
            <div class="testimonial-editorial-author">
              <div class="author-avatar">
                <img src="images/pic-3.png" alt="Joel">
              </div>
              <div class="author-info">
                <h6>Joel Mathew</h6>
                <span>Kottayam</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- EDITORIAL FOOTER & PRESENCE -->
  <footer class="editorial-footer py-5" id="Blogs">
    <div class="container">
      <div class="row g-5 mb-5">
        <!-- Column 1: Brand Info -->
        <div class="col-lg-5">
          <div class="footer-logo">
            <h2>VCART</h2>
            <p>We are a dedicated collective bringing pesticide-free organic fresh fruits, vegetables, and condiments to households across Kerala. Direct relationships with farmers, straight delivery to your home.</p>
          </div>
        </div>
        
        <!-- Column 2: Navigation Links -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-nav-col">
            <h5>Quick Nav</h5>
            <ul class="footer-nav-list">
              <li><a href="#home">Home</a></li>
              <li><a href="products.php">Shop Catalog</a></li>
              <li><a href="#categories">Featured Collections</a></li>
              <li><a href="#Reviews">Testimonials</a></li>
            </ul>
          </div>
        </div>
        
        <!-- Column 3: Presence & Map -->
        <div class="col-lg-4 col-md-6">
          <div class="footer-map-col">
            <h5>Our Base</h5>
            <div class="footer-map-container mb-3">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1475.4919576314655!2d76.52204603957374!3d9.59206442328255!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b062b08daaaaaab%3A0x58307f67eb473317!2sMall%20of%20Joy!5e0!3m2!1sen!2sin!4v1698324479755!5m2!1sen!2sin"
                height="180" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="footer-contact-info">
              <span><i class="bi bi-geo-alt-fill me-2"></i> Mall of Joy, Kottayam, Kerala</span>
              <span><i class="bi bi-telephone-fill me-2"></i> +91 8129410562</span>
              <span><i class="bi bi-envelope-fill me-2"></i> <a href="mailto:vcartservices@gmail.com">vcartservices@gmail.com</a></span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Footer Copyright -->
      <div class="footer-bottom-row">
        <p class="m-0">&copy; <?php echo date("Y"); ?> VCART Premium Market. Crafted for high-end organic shopping.</p>
      </div>
    </div>
  </footer>

  <!-- FULLSCREEN SEARCH MODAL OVERLAY -->
  <div id="searchOverlay" class="search-overlay-modal">
    <button class="search-modal-close" onclick="toggleSearch()"><i class="bi bi-x-lg"></i></button>
    <div class="search-modal-container">
      <form action="products.php" method="get">
        <input type="text" name="search" id="searchInput" class="search-modal-input" placeholder="Type to search vegetables..." autocomplete="off">
        <p class="search-modal-tip">Press Enter to search catalog</p>
      </form>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Search Modal JavaScript Toggle -->
  <script>
    function toggleSearch() {
      const overlay = document.getElementById('searchOverlay');
      overlay.classList.toggle('active');
      if (overlay.classList.contains('active')) {
        document.getElementById('searchInput').focus();
      }
    }
    
    // Close search on Esc key
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        const overlay = document.getElementById('searchOverlay');
        if (overlay.classList.contains('active')) {
          toggleSearch();
        }
      }
    });
  </script>
</body>

</html>