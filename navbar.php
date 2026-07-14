<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('dbconfig.php');

$nav_username = "Guest";
$nav_numcart = 0;

if (isset($_SESSION['userid'])) {
    $conn = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
    if ($conn) {
        $userid = mysqli_real_escape_string($conn, $_SESSION['userid']);
        $sql = "SELECT name FROM signin WHERE userid='$userid';";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $nav_username = $row['name'];
        }
        mysqli_close($conn);
    }
}

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $nav_numcart = count($_SESSION['cart']);
}
?>

<!-- EDITORIAL HEADER (SHARED) -->
<header class="editorial-header">
  <div class="container h-100 d-flex align-items-center justify-content-between">
    
    <!-- Brand Logo -->
    <a href="home.php" class="logo-wrapper">
      <img src="images/logonew.png" alt="VCART logo">
    </a>
    
    <!-- Editorial Navigation Links -->
    <nav class="d-none d-lg-block">
      <ul class="editorial-nav">
        <li><a href="home.php#home" class="editorial-nav-link">Home</a></li>
        <li><a href="products.php" class="editorial-nav-link active">Shop Products</a></li>
        <li><a href="products.php#daily" class="editorial-nav-link">Daily Fresh</a></li>
        <li><a href="products.php#vegiee" class="editorial-nav-link">Vegetables</a></li>
        <li><a href="products.php#fruits" class="editorial-nav-link">Fruits</a></li>
        <li><a href="products.php#spice" class="editorial-nav-link">Spices</a></li>
        <li><a href="home.php#Blogs" class="editorial-nav-link">Contacts</a></li>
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
        <?php if ($nav_numcart > 0): ?>
          <span class="bag-badge"><?php echo $nav_numcart; ?></span>
        <?php endif; ?>
      </a>
      
      <!-- User Profile Dropdown -->
      <div class="dropdown text-end">
        <button class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="https://github.com/mdo.png" alt="<?php echo htmlspecialchars($nav_username); ?>" width="34" height="34" class="rounded-circle">
        </button>
        <ul class="dropdown-menu dropdown-menu-end mt-2">
          <li class="px-3 py-2">
            <span class="d-block fw-bold text-dark" style="font-size: 0.9rem;">Hello, <?php echo htmlspecialchars($nav_username); ?></span>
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

<!-- FULLSCREEN SEARCH MODAL OVERLAY (SHARED) -->
<div id="searchOverlay" class="search-overlay-modal">
  <button class="search-modal-close" onclick="toggleSearch()"><i class="bi bi-x-lg"></i></button>
  <div class="search-modal-container">
    <form action="products.php" method="get">
      <input type="text" name="search" id="searchInput" class="search-modal-input" placeholder="Type to search vegetables..." autocomplete="off">
      <p class="search-modal-tip">Press Enter to search catalog</p>
    </form>
  </div>
</div>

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