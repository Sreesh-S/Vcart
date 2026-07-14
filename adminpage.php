<?php
session_start();

// Strict Admin authentication check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('location: adminsign.php');
    exit();
}

include('dbconfig.php');

// Database connection
$con = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
if (!$con) {
    echo "Connection failed!!";
    die();
}

// Insert product (with SQL Injection protection)
if (isset($_POST['submit'])) {
    $image = mysqli_real_escape_string($con, $_POST['b']);
    $title = mysqli_real_escape_string($con, $_POST['c']);
    $sub = mysqli_real_escape_string($con, $_POST['d']);
    $kg = mysqli_real_escape_string($con, $_POST['e']);
    $price = mysqli_real_escape_string($con, $_POST['f']);
    $type = mysqli_real_escape_string($con, $_POST['g']);
    $dailyoff = mysqli_real_escape_string($con, $_POST['h']);

    $qry = "INSERT INTO products (image, title, sub, kg, price, type, dailyoff) VALUES ('$image', '$title', '$sub', '$kg', '$price', '$type', '$dailyoff')";
    $result = mysqli_query($con, $qry);

    if ($result) {
        echo '<script>alert("Product added successfully."); window.location.href="adminpage.php";</script>';
    } else {
        echo '<script>alert("Error adding product.");</script>';
    }
}

// Update product (with SQL Injection protection)
if (isset($_POST['submit2'])) {
    $productid = mysqli_real_escape_string($con, $_POST['a']);
    $image = mysqli_real_escape_string($con, $_POST['b']);
    $title = mysqli_real_escape_string($con, $_POST['c']);
    $sub = mysqli_real_escape_string($con, $_POST['d']);
    $kg = mysqli_real_escape_string($con, $_POST['e']);
    $price = mysqli_real_escape_string($con, $_POST['f']);
    $type = mysqli_real_escape_string($con, $_POST['g']);
    $dailyoff = mysqli_real_escape_string($con, $_POST['h']);

    $qry = "UPDATE products SET image='$image', title='$title', sub='$sub', kg='$kg', price='$price', type='$type', dailyoff='$dailyoff' WHERE productid='$productid'";
    $result = mysqli_query($con, $qry);

    if ($result) {
        echo '<script>alert("Product updated successfully."); window.location.href="adminpage.php";</script>';
    } else {
        echo '<script>alert("Error updating product.");</script>';
    }
}

// Delete product
if (isset($_POST['submit3'])) {
    $productid = mysqli_real_escape_string($con, $_POST['aaa']);

    $qry = "DELETE FROM products WHERE productid='$productid'";
    $result = mysqli_query($con, $qry);

    if ($result) {
        echo '<script>alert("Product deleted successfully."); window.location.href="adminpage.php";</script>';
    } else {
        echo '<script>alert("Error deleting product.");</script>';
    }
}

// Fetch dashboard statistics
$total_products = 0;
$total_veg = 0;
$total_fruit = 0;
$total_spices = 0;

$count_res = mysqli_query($con, "SELECT type, COUNT(*) as count FROM products GROUP BY type;");
if ($count_res) {
    while ($count_row = mysqli_fetch_assoc($count_res)) {
        $type = $count_row['type'];
        $cnt = (int)$count_row['count'];
        $total_products += $cnt;
        if ($type === 'veg') {
            $total_veg = $cnt;
        } else if ($type === 'fruit') {
            $total_fruit = $cnt;
        } else if ($type === 'spice' || $type === 'dried') {
            $total_spices += $cnt;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VCART - Admin Console</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Shared Global Editorial Stylesheet -->
  <link rel="stylesheet" href="homestylesheet.css">
  
  <!-- Admin Dashboard Specific Stylesheet -->
  <link rel="stylesheet" href="adminstyle.css">
</head>

<body>

  <!-- ADMIN FLOATING HEADER -->
  <header class="editorial-header">
    <div class="container h-100 d-flex align-items-center justify-content-between">
      
      <!-- Brand Logo -->
      <a href="adminpage.php" class="logo-wrapper">
        <img src="images/logonew.png" alt="VCART logo">
      </a>
      
      <!-- Admin Navigation Links -->
      <nav class="d-none d-lg-block">
        <ul class="editorial-nav">
          <li><a href="#stats" class="editorial-nav-link active">Dashboard</a></li>
          <li><a href="#insert" class="editorial-nav-link">Insert</a></li>
          <li><a href="#update" class="editorial-nav-link">Update</a></li>
          <li><a href="#delete" class="editorial-nav-link">Delete</a></li>
          <li><a href="#inventory" class="editorial-nav-link">Inventory</a></li>
        </ul>
      </nav>
      
      <!-- Header Actions -->
      <div class="header-actions">
        <!-- Sign out dropdown -->
        <div class="dropdown text-end">
          <button class="profile-btn d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://github.com/mdo.png" alt="Admin" width="34" height="34" class="rounded-circle">
            <span class="d-none d-md-inline fw-semibold text-dark" style="font-size: 0.9rem;">Admin Panel</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li class="px-3 py-2">
              <span class="d-block fw-bold text-dark" style="font-size: 0.9rem;">Administrator</span>
              <span class="d-block text-success" style="font-size: 0.75rem;"><i class="bi bi-shield-check"></i> Super User</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="home.php"><i class="bi bi-house me-2"></i> User View</a></li>
            <li><a class="dropdown-item" href="products.php"><i class="bi bi-bag me-2"></i> Catalog View</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a></li>
          </ul>
        </div>
      </div>
      
    </div>
  </header>

  <!-- DASHBOARD STATS CONTAINER -->
  <main class="container py-4" id="stats">
    <div class="row g-4 mt-2 mb-5">
      <!-- Card 1: Total Products -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="stats-card">
          <div class="stats-icon"><i class="bi bi-grid-fill"></i></div>
          <div>
            <div class="stats-number"><?php echo $total_products; ?></div>
            <div class="stats-label">Total items</div>
          </div>
        </div>
      </div>
      
      <!-- Card 2: Vegetables -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="stats-card">
          <div class="stats-icon"><i class="bi bi-leaf-fill"></i></div>
          <div>
            <div class="stats-number"><?php echo $total_veg; ?></div>
            <div class="stats-label">Vegetables</div>
          </div>
        </div>
      </div>
      
      <!-- Card 3: Fruits -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="stats-card">
          <div class="stats-icon"><i class="bi bi-apple"></i></div>
          <div>
            <div class="stats-number"><?php echo $total_fruit; ?></div>
            <div class="stats-label">Fruits</div>
          </div>
        </div>
      </div>
      
      <!-- Card 4: Spices -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="stats-card">
          <div class="stats-icon"><i class="bi bi-fire"></i></div>
          <div>
            <div class="stats-number"><?php echo $total_spices; ?></div>
            <div class="stats-label">Spices & Dry</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ROW 1: INSERT & UPDATE ACTIONS -->
    <div class="row g-5 mb-5">
      <!-- Insert Column -->
      <div class="col-lg-6 col-md-12" id="insert">
        <div class="admin-form-card">
          <h3 class="form-title"><i class="bi bi-plus-circle-fill text-success me-2"></i>Insert New Product</h3>
          <form action="" method="post">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="ins_title" class="form-label form-control-sm-label">Product Name</label>
                <input type="text" class="form-control" id="ins_title" name="c" placeholder="e.g. Fresh Potato" required>
              </div>
              <div class="col-md-6">
                <label for="ins_image" class="form-label form-control-sm-label">Image Filename</label>
                <input type="text" class="form-control" id="ins_image" name="b" placeholder="e.g. potato.jpg" required>
              </div>
              <div class="col-12">
                <label for="ins_sub" class="form-label form-control-sm-label">Short Description</label>
                <input type="text" class="form-control" id="ins_sub" name="d" placeholder="e.g. Farm picked fresh potatoes" required>
              </div>
              <div class="col-md-6">
                <label for="ins_kg" class="form-label form-control-sm-label">Weights (Pack size)</label>
                <input type="text" class="form-control" id="ins_kg" name="e" placeholder="e.g. 1 kg" required>
              </div>
              <div class="col-md-6">
                <label for="ins_price" class="form-label form-control-sm-label">Price (in ₹)</label>
                <input type="number" class="form-control" id="ins_price" name="f" placeholder="e.g. 50" required>
              </div>
              <div class="col-md-6">
                <label for="ins_type" class="form-label form-control-sm-label">Type (Category)</label>
                <select class="form-select form-control" id="ins_type" name="g" required>
                  <option value="" disabled selected>Select category...</option>
                  <option value="veg">Vegetable (veg)</option>
                  <option value="fruit">Fruit (fruit)</option>
                  <option value="spice">Spice (spice)</option>
                  <option value="dried">Dried Item (dried)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="ins_dailyoff" class="form-label form-control-sm-label">Daily Fresh Status</label>
                <select class="form-select form-control" id="ins_dailyoff" name="h" required>
                  <option value="none" selected>Standard Item (none)</option>
                  <option value="fresh">Fresh & Offers (fresh)</option>
                </select>
              </div>
              <div class="col-12 text-center mt-4">
                <button type="submit" name="submit" class="btn-editorial btn-editorial-dark w-100 justify-content-center">
                  <i class="bi bi-check-circle-fill"></i> Save Product
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
      
      <!-- Update Column -->
      <div class="col-lg-6 col-md-12" id="update">
        <div class="admin-form-card">
          <h3 class="form-title"><i class="bi bi-pencil-square text-warning me-2"></i>Update Product Details</h3>
          <form action="" method="post">
            <div class="row g-3">
              <div class="col-md-12">
                <label for="update_id" class="form-label form-control-sm-label">Product ID (Lookup ID)</label>
                <input type="text" class="form-control fw-bold border-warning" id="update_id" name="a" placeholder="Type ID (or click edit in inventory below)" required>
              </div>
              <div class="col-md-6">
                <label for="update_title" class="form-label form-control-sm-label">Product Name</label>
                <input type="text" class="form-control" id="update_title" name="c" required>
              </div>
              <div class="col-md-6">
                <label for="update_image" class="form-label form-control-sm-label">Image Filename</label>
                <input type="text" class="form-control" id="update_image" name="b" required>
              </div>
              <div class="col-12">
                <label for="update_sub" class="form-label form-control-sm-label">Short Description</label>
                <input type="text" class="form-control" id="update_sub" name="d" required>
              </div>
              <div class="col-md-6">
                <label for="update_kg" class="form-label form-control-sm-label">Weights (Pack size)</label>
                <input type="text" class="form-control" id="update_kg" name="e" required>
              </div>
              <div class="col-md-6">
                <label for="update_price" class="form-label form-control-sm-label">Price (in ₹)</label>
                <input type="number" class="form-control" id="update_price" name="f" required>
              </div>
              <div class="col-md-6">
                <label for="update_type" class="form-label form-control-sm-label">Type (Category)</label>
                <select class="form-select form-control" id="update_type" name="g" required>
                  <option value="veg">Vegetable (veg)</option>
                  <option value="fruit">Fruit (fruit)</option>
                  <option value="spice">Spice (spice)</option>
                  <option value="dried">Dried Item (dried)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="update_dailyoff" class="form-label form-control-sm-label">Daily Fresh Status</label>
                <select class="form-select form-control" id="update_dailyoff" name="h">
                  <option value="none">Standard Item (none)</option>
                  <option value="fresh">Fresh & Offers (fresh)</option>
                </select>
              </div>
              <div class="col-12 text-center mt-4">
                <button type="submit" name="submit2" class="btn-editorial btn-editorial-outline w-100 justify-content-center border-warning text-warning hover-warning-bg">
                  <i class="bi bi-arrow-repeat"></i> Update Product
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ROW 2: DELETE ACTIONS -->
    <div class="row g-5 mb-5" id="delete">
      <div class="col-lg-6 col-md-8 mx-auto">
        <div class="admin-form-card border-danger">
          <h3 class="form-title text-danger"><i class="bi bi-trash-fill text-danger me-2"></i>Delete Product</h3>
          <form action="" method="post">
            <div class="mb-4">
              <label for="del_id" class="form-label form-control-sm-label text-danger">Product ID to Remove</label>
              <input type="text" class="form-control border-danger" id="del_id" name="aaa" placeholder="Enter ID to permanently delete" required>
              <div class="form-text text-muted mt-2">Warning: Deleting a product removes it permanently from the customer storefront.</div>
            </div>
            <button type="submit" name="submit3" class="btn-editorial btn-editorial-dark w-100 justify-content-center bg-danger border-danger">
              <i class="bi bi-trash"></i> Permanently Delete Product
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- ROW 3: PRODUCT INVENTORY TABLE -->
    <section class="inventory-section" id="inventory">
      <div class="inventory-card">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
          <h3 class="m-0 font-serif"><i class="bi bi-list-ul text-success me-2"></i>Store Inventory Catalog</h3>
          <span class="badge bg-success py-2 px-3 fs-7" style="border-radius: 30px;"><?php echo $total_products; ?> Items Listed</span>
        </div>
        
        <div class="table-responsive">
          <table class="table-editorial">
            <thead>
              <tr>
                <th style="width: 80px;">ID</th>
                <th style="width: 80px;">Image</th>
                <th>Product Name</th>
                <th>Description</th>
                <th>Pack Weight</th>
                <th>Price</th>
                <th>Category</th>
                <th>Fresh Status</th>
                <th style="width: 100px; text-align: center;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $res = mysqli_query($con, "SELECT * FROM products ORDER BY productid DESC;");
              if ($res && mysqli_num_rows($res) > 0) {
                  while ($row = mysqli_fetch_assoc($res)) {
                      ?>
                      <tr>
                        <td class="fw-bold">#<?php echo $row['productid']; ?></td>
                        <td>
                          <div class="table-thumbnail">
                            <img src="./proimages/<?php echo htmlspecialchars($row['image']); ?>" alt="product">
                          </div>
                        </td>
                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td class="text-muted" style="max-width: 250px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                          <?php echo htmlspecialchars($row['sub']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['kg']); ?></td>
                        <td class="fw-bold">₹<?php echo htmlspecialchars($row['price']); ?></td>
                        <td>
                          <?php
                          $type = $row['type'];
                          $badge_class = 'badge-veg';
                          $label = 'Veg';
                          if ($type === 'fruit') { $badge_class = 'badge-fruit'; $label = 'Fruit'; }
                          else if ($type === 'spice') { $badge_class = 'badge-spice'; $label = 'Spice'; }
                          else if ($type === 'dried') { $badge_class = 'badge-dried'; $label = 'Dried'; }
                          ?>
                          <span class="badge-type <?php echo $badge_class; ?>"><?php echo $label; ?></span>
                        </td>
                        <td>
                          <?php if ($row['dailyoff'] === 'fresh'): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-8 rounded-5">Fresh Offer</span>
                          <?php else: ?>
                            <span class="text-muted">-</span>
                          <?php endif; ?>
                        </td>
                        <td style="text-align: center;">
                          <div class="d-flex gap-2 justify-content-center">
                            <!-- Quick edit button -->
                            <button class="btn-action-fill btn-action-edit" 
                                    onclick="populateUpdateForm(
                                      '<?php echo $row['productid']; ?>',
                                      '<?php echo htmlspecialchars($row['image']); ?>',
                                      '<?php echo htmlspecialchars($row['title']); ?>',
                                      '<?php echo htmlspecialchars($row['sub']); ?>',
                                      '<?php echo htmlspecialchars($row['kg']); ?>',
                                      '<?php echo htmlspecialchars($row['price']); ?>',
                                      '<?php echo htmlspecialchars($row['type']); ?>',
                                      '<?php echo htmlspecialchars($row['dailyoff']); ?>'
                                    )" 
                                    title="Load Details for Editing">
                              <i class="bi bi-pencil-square text-warning"></i>
                            </button>
                            <!-- Quick delete button -->
                            <button class="btn-action-fill btn-action-delete" 
                                    onclick="confirmDelete('<?php echo $row['productid']; ?>')" 
                                    title="Delete product">
                              <i class="bi bi-trash3 text-danger"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                      <?php
                  }
              } else {
                  ?>
                  <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                      <i class="bi bi-box-sealer fs-3 d-block mb-2"></i> No inventory items found.
                    </td>
                  </tr>
                  <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Dashboard helper JavaScript functions -->
  <script>
    // Autofill the Update Form and scroll to it
    function populateUpdateForm(id, image, title, sub, kg, price, type, dailyoff) {
      document.getElementById('update_id').value = id;
      document.getElementById('update_image').value = image;
      document.getElementById('update_title').value = title;
      document.getElementById('update_sub').value = sub;
      document.getElementById('update_kg').value = kg;
      document.getElementById('update_price').value = price;
      document.getElementById('update_type').value = type;
      document.getElementById('update_dailyoff').value = dailyoff || 'none';
      
      // Focus outline effect visual aid
      const idField = document.getElementById('update_id');
      idField.classList.add('border-warning');
      
      // Smooth scroll to update panel
      document.getElementById('update').scrollIntoView({ behavior: 'smooth' });
    }

    // Auto-fill delete form and trigger confirmation prompt
    function confirmDelete(id) {
      document.getElementById('del_id').value = id;
      document.getElementById('delete').scrollIntoView({ behavior: 'smooth' });
      
      setTimeout(function() {
        if(confirm("Are you sure you want to permanently delete Product #" + id + "?")) {
          // You could automatically submit here, or let them click the button
          // For safety, we fill it in and highlight it
          const delField = document.getElementById('del_id');
          delField.classList.add('border-danger');
        }
      }, 500);
    }
  </script>
</body>

</html>
<?php mysqli_close($con); ?>
