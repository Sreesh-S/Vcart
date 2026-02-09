<?php
session_start();
include('dbconfig.php');

$con = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
if (!$con) {
    echo "Connection failed!!";
    die();
}

// Redirect if no order details
if (!isset($_SESSION['order_details'])) {
    header('Location: endpage.php');
    exit();
}

// Calculate total amount
$totalAmount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $prodid) {
        $prodid = (int) $prodid;
        $result = $con->query("SELECT price FROM products WHERE productid = $prodid");
        if ($result && $row = $result->fetch_assoc()) {
            $totalAmount += $row['price'];
        }
    }
}

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethod = $_POST['payment_method'];

    // Retrieve details from session
    $details = $_SESSION['order_details'];
    $name = mysqli_real_escape_string($con, $details['name']);
    $email = mysqli_real_escape_string($con, $details['email']);
    $contactNumber = mysqli_real_escape_string($con, $details['contact_number']);
    $address = mysqli_real_escape_string($con, $details['address']);
    $landmark = mysqli_real_escape_string($con, $details['landmark']);
    $deliveryTime = mysqli_real_escape_string($con, $details['delivery_time']);
    $paymentMethod = mysqli_real_escape_string($con, $paymentMethod);

    // Insert order
    $insertQuery = "INSERT INTO orders (name, email, contact_number, address, landmark, delivery_time, payment_method, total_amount) 
                    VALUES ('$name', '$email', '$contactNumber', '$address', '$landmark', '$deliveryTime', '$paymentMethod', '$totalAmount')";

    if (mysqli_query($con, $insertQuery)) {
        // Store order ID for success page
        $_SESSION['last_order_id'] = mysqli_insert_id($con);

        // Clear session data
        unset($_SESSION['cart']);
        unset($_SESSION['order_details']);
        header('Location: endpage2.php');
        exit();
    } else {
        $error = "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Payment</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-option {
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-option:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .selected-method {
            border-color: #0d6efd !important;
            background-color: #f8f9fa;
        }

        body {
            padding-top: 80px;
        }
    </style>
</head>

<body>
    <?php include 'cartnav.php'; ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Select Payment Method</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" id="paymentForm">
                            <input type="hidden" name="payment_method" id="selected_payment_method" required>

                            <!-- Payment Options Grid -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="card h-100 border-2 payment-option"
                                        onclick="selectPayment('cash_on_delivery', this)">
                                        <div class="card-body text-center">
                                            <h5>Cash on Delivery</h5>
                                            <p class="small text-muted mb-0">Pay when received</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card h-100 border-2 payment-option"
                                        onclick="selectPayment('credit_card', this)">
                                        <div class="card-body text-center">
                                            <h5>Credit Card</h5>
                                            <p class="small text-muted mb-0">Visa, Mastercard</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card h-100 border-2 payment-option"
                                        onclick="selectPayment('paypal', this)">
                                        <div class="card-body text-center">
                                            <h5>PayPal</h5>
                                            <p class="small text-muted mb-0">Scan & Pay</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Dynamic Content Sections -->
                            <div id="cod_section" class="alert alert-info" style="display:none;">
                                <strong>Cash on Delivery Selected:</strong> Please have exact change ready upon
                                delivery.
                            </div>

                            <div id="card_section" class="border rounded p-3 bg-light" style="display:none;">
                                <h5 class="mb-3">Enter Card Details</h5>
                                <div class="mb-3">
                                    <label class="form-label">Card Number</label>
                                    <input type="text" class="form-control" name="card_number"
                                        placeholder="0000 0000 0000 0000">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Expiry Date</label>
                                        <input type="text" class="form-control" name="expiry" placeholder="MM/YY">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">CVV</label>
                                        <input type="text" class="form-control" name="cvv" placeholder="123">
                                    </div>
                                </div>
                            </div>

                            <div id="paypal_section" class="text-center border rounded p-3" style="display:none;">
                                <h5 class="mb-3">Scan Code to Pay</h5>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg"
                                    alt="QR Code" style="width: 200px; height: 200px;">
                                <p class="mt-2 mb-0">Open your PayPal app and scan this code</p>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg" id="payBtn" disabled>Complete
                                    Payment (₹
                                    <?php echo $totalAmount; ?>)
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Items:</strong>
                            <?php echo count($_SESSION['cart']); ?>
                        </p>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h4>Total:</h4>
                            <h4 class="text-success">₹
                                <?php echo $totalAmount; ?>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectPayment(method, element) {
            // Update hidden input
            document.getElementById('selected_payment_method').value = method;

            // Enable submit button
            document.getElementById('payBtn').disabled = false;

            // Visual selection state
            document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected-method'));
            element.classList.add('selected-method');

            // Hide all sections
            document.getElementById('cod_section').style.display = 'none';
            document.getElementById('card_section').style.display = 'none';
            document.getElementById('paypal_section').style.display = 'none';

            // Reset required attributes
            const cardInputs = document.querySelectorAll('#card_section input');
            cardInputs.forEach(input => input.removeAttribute('required'));

            // Show relevant section and set required
            if (method === 'cash_on_delivery') {
                document.getElementById('cod_section').style.display = 'block';
            } else if (method === 'credit_card') {
                document.getElementById('card_section').style.display = 'block';
                cardInputs.forEach(input => input.setAttribute('required', ''));
            } else if (method === 'paypal') {
                document.getElementById('paypal_section').style.display = 'block';
            }
        }
    </script>
    <script src="bootstrap-5.3.2-dist/js/bootstrap.min.js"></script>
</body>

</html>
<?php mysqli_close($con); ?>