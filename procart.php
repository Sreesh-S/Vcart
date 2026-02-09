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

if (isset($_POST['update_cart'])) {
}

if (isset($_POST['remove_item'])) {
    $remove_id = $_POST['remove_item'];
    $key = array_search($remove_id, $_SESSION['cart']);
    if ($key !== false) {
        unset($_SESSION['cart'][$key]);
    }
    header('Location: procart.php');
    exit();
}

if (isset($_POST['buy'])) {
    header('Location: endpage.php');
    exit();
}

$numcart = count($_SESSION['cart']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'cartnav.php'; ?>

    <div class="container mt-5">
        <h2 style="margin-top: 200px;">Your Shopping Cart</h2>
    </div>

    <?php
    if ($numcart > 0) {
        echo '<div class="container mt-3">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>';

        $totalAmount = 0;

        foreach ($_SESSION['cart'] as $prodid) {
            $prodid = (int) $prodid;

            $stmt = $con->prepare("SELECT * FROM products WHERE productid = ?");
            if (!$stmt) {
                echo "Error: " . mysqli_error($con);
                continue;
            }

            $stmt->bind_param("i", $prodid);
            if (!$stmt->execute()) {
                echo "Error: " . mysqli_error($con);
                continue;
            }

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                $totalAmount += $row['price'];

                echo '<tr>
                        <td>' . $row['productid'] . '</td>
                        <td>' . $row['title'] . '</td>
                        <td>1</td>
                        <td>' . $row['price'] . '</td>
                        <td>' . $row['price'] . '</td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="remove_item" value="' . $prodid . '">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>';
            } else {
                echo '<tr>
                        <td colspan="6">Product not found</td>
                    </tr>';
            }
        }

        echo '</tbody>
            </table>';

        echo '<div class="text-end">
                <p>Total Amount: ₹' . $totalAmount . '</p>
                <form method="post">
                    <button type="submit" name="buy" class="btn btn-success">Buy</button>
                </form>
            </div>';
    } else {
        echo '<div class="container mt-3">
                <p>Your cart is empty.</p>
            </div>';
    }
    ?>

    <script src="bootstrap-5.3.2-dist/js/bootstrap.min.js"></script>
</body>

</html>

<?php
mysqli_close($con);


