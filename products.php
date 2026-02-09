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
$res = mysqli_query($con, "SELECT * FROM products;");

$numcart = count($_SESSION['cart']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VCART - Products</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="productstyle.css">
    <style>
        .card {
            transition: all 0.3s;
            border: 2px solid;
            border-radius: 20px;
            border-color: yellowgreen;
            box-shadow: 5px 5px 20px rgba(1, 0.623, 0.623, 0.623);
            width: 13rem;
            margin: 20px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card:hover {
            transform: scale(105%);
        }

        .card-img-top {
            border-radius: 10px;
            height: 150px;
            /* Fixed height for consistency */
            object-fit: contain;
            /* Ensure images fit nicely */
            padding: 10px;
        }

        button:hover {
            transform: scale(1.1);
            /* Slightly reduced scale effect */
        }

        button {
            transition: all 0.3s;
        }

        /* Toast notification style */
        #cartToast {
            visibility: hidden;
            min-width: 250px;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 5px;
            padding: 16px;
            position: fixed;
            z-index: 1000;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            font-size: 17px;
        }

        #cartToast.show {
            visibility: visible;
            animation: fadein 0.5s, fadeout 0.5s 2.5s;
        }

        @keyframes fadein {
            from {
                bottom: 0;
                opacity: 0;
            }

            to {
                bottom: 30px;
                opacity: 1;
            }
        }

        @keyframes fadeout {
            from {
                bottom: 30px;
                opacity: 1;
            }

            to {
                bottom: 0;
                opacity: 0;
            }
        }
    </style>
</head>

<body>
    <!--navbar -->
    <?php include 'navbar.php'; ?>

    <!--product section-->
    <div class="container">
        <h3 class="text-center text-bg-trasparent p-2" id="daily"
            style="font-family: Georgia, serif; margin-top: 90px; text-shadow: 3px 2px 2px rgba(116, 245, 10, 0.5); border: 2px solid black; border-radius: 5px; background-color: #fff; text-align: left;">
            Daily Fresh And Offers</h3>
    </div>

    <div class="row">
        <?php
        $sql = "SELECT * FROM products WHERE dailyoff='fresh'";
        $result = $con->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='col'><div class='card'>";
                echo "<img src='./proimages/" . htmlspecialchars($row['image']) . "' class='card-img-top' alt='...'>";
                echo "<div class='card-body text-center'>";
                echo "<h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
                echo "<p class='card-text'>" . htmlspecialchars($row['sub']) . "</p>";
                echo "<p class='card-text'>" . htmlspecialchars($row['kg']) . " = ₹" . htmlspecialchars($row['price']) . "</p>";
                echo "<button class='btn btn-success' onclick='addToCart(" . $row['productid'] . ")'>Add to Cart</button>";
                echo "</div></div></div>";
            }
        }
        ?>
    </div>

    <div class="container">
        <h3 class="text-center text-bg-trasparent p-2" id="vegiee"
            style="font-family: Georgia, serif; margin-top: 90px; text-shadow: 3px 2px 2px rgba(116, 245, 10, 0.5); border: 2px solid black; border-radius: 5px; background-color: #fff; text-align: left;">
            Vegetables</h3>
    </div>

    <div class="row">
        <?php
        $sql = "SELECT * FROM products WHERE type='veg'";
        $result = $con->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='col'><div class='card'>";
                echo "<img src='./proimages/" . htmlspecialchars($row['image']) . "' class='card-img-top' alt='...'>";
                echo "<div class='card-body text-center'>";
                echo "<h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
                echo "<p class='card-text'>" . htmlspecialchars($row['sub']) . "</p>";
                echo "<p class='card-text'>" . htmlspecialchars($row['kg']) . " = ₹" . htmlspecialchars($row['price']) . "</p>";
                echo "<button class='btn btn-success' onclick='addToCart(" . $row['productid'] . ")'>Add to Cart</button>";
                echo "</div></div></div>";
            }
        }
        ?>
    </div>

    <div class="container">
        <h3 class="text-center text-bg-trasparent p-2" id="fruits"
            style="font-family: Georgia, serif; margin-top: 90px; text-shadow: 3px 2px 2px rgba(116, 245, 10, 0.5); border: 2px solid black; border-radius: 5px; background-color: #fff; text-align: left;">
            Fruits</h3>
    </div>

    <div class="row">
        <?php
        $sql = "SELECT * FROM products WHERE type='fruit'";
        $result = $con->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='col'><div class='card'>";
                echo "<img src='./proimages/" . htmlspecialchars($row['image']) . "' class='card-img-top' alt='...'>";
                echo "<div class='card-body text-center'>";
                echo "<h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
                echo "<p class='card-text'>" . htmlspecialchars($row['sub']) . "</p>";
                echo "<p class='card-text'>" . htmlspecialchars($row['kg']) . " = ₹" . htmlspecialchars($row['price']) . "</p>";
                echo "<button class='btn btn-success' onclick='addToCart(" . $row['productid'] . ")'>Add to Cart</button>";
                echo "</div></div></div>";
            }
        }
        ?>
    </div>

    <div class="container">
        <h3 class="text-center text-bg-trasparent p-2" id="spice"
            style="font-family: Georgia, serif; margin-top: 90px; text-shadow: 3px 2px 2px rgba(116, 245, 10, 0.5); border: 2px solid black; border-radius: 5px; background-color: #fff; text-align: left;">
            Spices And Dried Items</h3>
    </div>

    <div class="row">
        <?php
        $sql = "SELECT * FROM products WHERE type IN('spice','dried')";
        $result = $con->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='col'><div class='card'>";
                echo "<img src='./proimages/" . htmlspecialchars($row['image']) . "' class='card-img-top' alt='...'>";
                echo "<div class='card-body text-center'>";
                echo "<h5 class='card-title'>" . htmlspecialchars($row['title']) . "</h5>";
                echo "<p class='card-text'>" . htmlspecialchars($row['sub']) . "</p>";
                echo "<p class='card-text'>" . htmlspecialchars($row['kg']) . " = ₹" . htmlspecialchars($row['price']) . "</p>";
                echo "<button class='btn btn-success' onclick='addToCart(" . $row['productid'] . ")'>Add to Cart</button>";
                echo "</div></div></div>";
            }
        }
        ?>
    </div>

    <!--location-->
    <div class="container text-center mt-5 py-5">
        <h3>BLOG</h3>
        <hr class="mx-auto">
    </div>
    <div class="row mx-auto container-fluid">
        <div class="product text-center col-12">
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

    <!-- Toast Notification -->
    <div id="cartToast">Item added to cart!</div>

    <script src="bootstrap-5.3.2-dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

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
                        // Update cart count in navbar if element exists
                        const badge = document.querySelector('.badge.bg-warning');
                        if (badge) {
                            badge.textContent = data.count;
                        } else {
                            // If badge doesn't exist yet (count was 0), you might want to create it
                            // For simplicity, we assume user refreshes page to see count if it was 0, 
                            // or better yet, just show a notification.
                        }

                        // Show toast
                        const toast = document.getElementById("cartToast");
                        toast.className = "show";
                        setTimeout(function () { toast.className = toast.className.replace("show", ""); }, 3000);
                    } else {
                        alert('Error adding to cart');
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
</body>

</html>
<?php mysqli_close($con); ?>