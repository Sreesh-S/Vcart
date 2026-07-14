<?php
session_start();
include('dbconfig.php');

$con = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
if (!$con) {
    echo "Connection failed!!";
    die();
}
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$numcart = count($_SESSION['cart']);

// Check for search parameter
$search_keyword = "";
$is_search = false;
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_keyword = mysqli_real_escape_string($con, trim($_GET['search']));
    $is_search = true;
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VCART - Fresh Catalog</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Shared Global Editorial Stylesheet -->
  <link rel="stylesheet" href="homestylesheet.css">
  
  <!-- Products Page Specific Stylesheet -->
  <link rel="stylesheet" href="productstyle.css">
</head>

<body>

  <!-- Shared Header Navbar -->
  <?php include 'navbar.php'; ?>

  <!-- MAIN CATALOG CONTENT CONTAINER -->
  <main class="container py-4">
    
    <?php if ($is_search): ?>
      <!-- SEARCH RESULTS VIEW -->
      <div class="search-results-banner">
        <h2 class="search-results-title">
          Search Results for: <span>"<?php echo htmlspecialchars($_GET['search']); ?>"</span>
        </h2>
        <a href="products.php" class="text-success text-decoration-none d-inline-block mt-2">
          <i class="bi bi-x-circle me-1"></i> Clear Search and View All
        </a>
      </div>

      <div class="row g-4 mt-2 mb-5">
        <?php
        $sql = "SELECT * FROM products WHERE title LIKE '%$search_keyword%' OR sub LIKE '%$search_keyword%' OR type LIKE '%$search_keyword%'";
        $result = $con->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 catalog-card-wrapper">
                  <div class="product-catalog-card">
                    <div class="catalog-image-container">
                      <img src="./proimages/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    </div>
                    <div>
                      <span class="product-category-tag"><?php echo htmlspecialchars($row['type'] === 'veg' ? 'Vegetables' : ($row['type'] === 'fruit' ? 'Fruits' : 'Spices & Blends')); ?></span>
                      <h4 class="catalog-product-title"><?php echo htmlspecialchars($row['title']); ?></h4>
                      <p class="catalog-product-sub"><?php echo htmlspecialchars($row['sub']); ?></p>
                    </div>
                    <div class="catalog-price-row">
                      <span class="catalog-product-price">₹<?php echo htmlspecialchars($row['price']); ?> <small class="text-muted">/ <?php echo htmlspecialchars($row['kg']); ?></small></span>
                      <button class="catalog-add-btn" onclick="addToCart(<?php echo $row['productid']; ?>)">
                        <i class="bi bi-cart-plus"></i> Add
                      </button>
                    </div>
                  </div>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="col-12">
              <div class="no-results-card">
                <div class="no-results-icon"><i class="bi bi-emoji-frown"></i></div>
                <h3 class="no-results-text">No Harvests Found</h3>
                <p class="text-muted mb-4">We couldn't find any products matching "<?php echo htmlspecialchars($_GET['search']); ?>". Try another keyword.</p>
                <a href="products.php" class="btn-editorial btn-editorial-dark px-4 py-2">Back to Catalog</a>
              </div>
            </div>
            <?php
        }
        ?>
      </div>

    <?php else: ?>
      <!-- STANDARD CATEGORIZED CATALOG VIEW -->
      
      <!-- Section 1: Daily Fresh & Offers -->
      <section class="mb-5" id="daily">
        <div class="category-header">
          <h2 class="category-title">Daily Fresh <span>& Offers</span></h2>
          <hr class="category-divider">
        </div>
        
        <div class="row g-4">
          <?php
          $sql = "SELECT * FROM products WHERE dailyoff='fresh'";
          $result = $con->query($sql);
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  ?>
                  <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 catalog-card-wrapper">
                    <div class="product-catalog-card">
                      <div class="catalog-image-container">
                        <img src="./proimages/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                      </div>
                      <div>
                        <span class="product-category-tag">Featured Offer</span>
                        <h4 class="catalog-product-title"><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="catalog-product-sub"><?php echo htmlspecialchars($row['sub']); ?></p>
                      </div>
                      <div class="catalog-price-row">
                        <span class="catalog-product-price">₹<?php echo htmlspecialchars($row['price']); ?> <small class="text-muted">/ <?php echo htmlspecialchars($row['kg']); ?></small></span>
                        <button class="catalog-add-btn" onclick="addToCart(<?php echo $row['productid']; ?>)">
                          <i class="bi bi-cart-plus"></i> Add
                        </button>
                      </div>
                    </div>
                  </div>
                  <?php
              }
          }
          ?>
        </div>
      </section>

      <!-- Section 2: Vegetables -->
      <section class="mb-5" id="vegiee">
        <div class="category-header">
          <h2 class="category-title">Fresh <span>Vegetables</span></h2>
          <hr class="category-divider">
        </div>
        
        <div class="row g-4">
          <?php
          $sql = "SELECT * FROM products WHERE type='veg'";
          $result = $con->query($sql);
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  ?>
                  <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 catalog-card-wrapper">
                    <div class="product-catalog-card">
                      <div class="catalog-image-container">
                        <img src="./proimages/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                      </div>
                      <div>
                        <span class="product-category-tag">Vegetables</span>
                        <h4 class="catalog-product-title"><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="catalog-product-sub"><?php echo htmlspecialchars($row['sub']); ?></p>
                      </div>
                      <div class="catalog-price-row">
                        <span class="catalog-product-price">₹<?php echo htmlspecialchars($row['price']); ?> <small class="text-muted">/ <?php echo htmlspecialchars($row['kg']); ?></small></span>
                        <button class="catalog-add-btn" onclick="addToCart(<?php echo $row['productid']; ?>)">
                          <i class="bi bi-cart-plus"></i> Add
                        </button>
                      </div>
                    </div>
                  </div>
                  <?php
              }
          }
          ?>
        </div>
      </section>

      <!-- Section 3: Fruits -->
      <section class="mb-5" id="fruits">
        <div class="category-header">
          <h2 class="category-title">Organic <span>Fruits</span></h2>
          <hr class="category-divider">
        </div>
        
        <div class="row g-4">
          <?php
          $sql = "SELECT * FROM products WHERE type='fruit'";
          $result = $con->query($sql);
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  ?>
                  <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 catalog-card-wrapper">
                    <div class="product-catalog-card">
                      <div class="catalog-image-container">
                        <img src="./proimages/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                      </div>
                      <div>
                        <span class="product-category-tag">Fruits</span>
                        <h4 class="catalog-product-title"><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="catalog-product-sub"><?php echo htmlspecialchars($row['sub']); ?></p>
                      </div>
                      <div class="catalog-price-row">
                        <span class="catalog-product-price">₹<?php echo htmlspecialchars($row['price']); ?> <small class="text-muted">/ <?php echo htmlspecialchars($row['kg']); ?></small></span>
                        <button class="catalog-add-btn" onclick="addToCart(<?php echo $row['productid']; ?>)">
                          <i class="bi bi-cart-plus"></i> Add
                        </button>
                      </div>
                    </div>
                  </div>
                  <?php
              }
          }
          ?>
        </div>
      </section>

      <!-- Section 4: Spices & Dried Items -->
      <section class="mb-5" id="spice">
        <div class="category-header">
          <h2 class="category-title">Spices & <span>Dried Items</span></h2>
          <hr class="category-divider">
        </div>
        
        <div class="row g-4">
          <?php
          $sql = "SELECT * FROM products WHERE type IN('spice','dried')";
          $result = $con->query($sql);
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  ?>
                  <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 catalog-card-wrapper">
                    <div class="product-catalog-card">
                      <div class="catalog-image-container">
                        <img src="./proimages/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                      </div>
                      <div>
                        <span class="product-category-tag">Spices & Spreads</span>
                        <h4 class="catalog-product-title"><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="catalog-product-sub"><?php echo htmlspecialchars($row['sub']); ?></p>
                      </div>
                      <div class="catalog-price-row">
                        <span class="catalog-product-price">₹<?php echo htmlspecialchars($row['price']); ?> <small class="text-muted">/ <?php echo htmlspecialchars($row['kg']); ?></small></span>
                        <button class="catalog-add-btn" onclick="addToCart(<?php echo $row['productid']; ?>)">
                          <i class="bi bi-cart-plus"></i> Add
                        </button>
                      </div>
                    </div>
                  </div>
                  <?php
              }
          }
          ?>
        </div>
      </section>
      
    <?php endif; ?>

  </main>

  <!-- EDITORIAL FOOTER & MAP -->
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
              <li><a href="home.php#home">Home</a></li>
              <li><a href="products.php">Shop Catalog</a></li>
              <li><a href="home.php#categories">Featured Collections</a></li>
              <li><a href="home.php#Reviews">Testimonials</a></li>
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

  <!-- GLASSMORPHIC TOAST NOTIFICATION -->
  <div id="cartToast"><i class="bi bi-check2-circle fs-5"></i> Item added to cart successfully!</div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Add to Cart AJAX Script -->
  <script>
    function addToCart(prodid) {
        const formData = new FormData();
        formData.append('prodid', prodid);

        fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update cart count badge in navbar
                const badge = document.querySelector('.bag-badge');
                if (badge) {
                    badge.textContent = data.count;
                } else {
                    // Create badge dynamically if it was 0 previously
                    const bagBtn = document.querySelector('.bag-btn');
                    if (bagBtn) {
                        const newBadge = document.createElement('span');
                        newBadge.className = 'bag-badge';
                        newBadge.textContent = data.count;
                        bagBtn.appendChild(newBadge);
                    }
                }

                // Trigger toast notification
                const toast = document.getElementById("cartToast");
                toast.className = "show";
                setTimeout(function () { 
                    toast.className = toast.className.replace("show", ""); 
                }, 3000);
            } else {
                alert('Error adding item to cart.');
            }
        })
        .catch(error => console.error('Error:', error));
    }
  </script>
</body>

</html>
<?php mysqli_close($con); ?>