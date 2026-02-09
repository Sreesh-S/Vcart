<?php
session_start();
include('dbconfig.php');

$con = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
if (!$con) {
    echo "Connection failed!!";
    die();
}

$orderDetails = null;
if (isset($_SESSION['last_order_id'])) {
    $orderId = (int) $_SESSION['last_order_id'];
    // Check if table column is 'id' or 'order_id' - assuming 'id' based on typical structure, 
    // but if previous 'procart.php' used 'productid', let's verify. 
    // Standardizing on 'id' for orders table as per implementation plan context.
    $stmt = $con->prepare("SELECT * FROM orders WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $orderDetails = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
        }

        .success-card {
            border-radius: 20px;
            border: none;
            transition: transform 0.3s ease;
        }

        .success-card:hover {
            transform: translateY(-5px);
        }

        .checkmark-circle {
            width: 100px;
            height: 100px;
            position: relative;
            display: inline-block;
            vertical-align: top;
            margin-bottom: 20px;
        }

        .checkmark-circle .background {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #28a745;
            position: absolute;
        }

        .checkmark-circle .checkmark {
            border-radius: 5px;
        }

        .checkmark-circle .checkmark.draw:after {
            animation-delay: 100ms;
            animation-duration: 1s;
            animation-timing-function: ease;
            animation-name: checkmark;
            transform: scaleX(-1) rotate(135deg);
            animation-fill-mode: forwards;
        }

        .checkmark-circle .checkmark:after {
            opacity: 1;
            height: 50px;
            width: 25px;
            transform-origin: left top;
            border-right: 10px solid white;
            border-top: 10px solid white;
            content: '';
            left: 25px;
            top: 50px;
            position: absolute;
        }

        @keyframes checkmark {
            0% {
                height: 0;
                width: 0;
                opacity: 1;
            }

            20% {
                height: 0;
                width: 25px;
                opacity: 1;
            }

            40% {
                height: 50px;
                width: 25px;
                opacity: 1;
            }

            100% {
                height: 50px;
                width: 25px;
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <?php include 'cartnav.php'; ?>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
        <div class="card shadow-lg p-5 success-card text-center col-md-6 col-lg-5">
            <div class="card-body">
                <div class="checkmark-circle">
                    <div class="background"></div>
                    <div class="checkmark draw"></div>
                </div>

                <h2 class="display-6 fw-bold text-success mb-3">Order Successful!</h2>
                <p class="lead text-muted mb-4">
                    Thank you for your purchase. Your order has been placed successfully and is being processed.
                </p>

                <div class="d-grid gap-2 col-8 mx-auto">
                    <a href="home.php" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                        Continue Shopping
                    </a>
                    <?php if ($orderDetails): ?>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill mt-2"
                            data-bs-toggle="modal" data-bs-target="#orderModal">
                            View Order Details
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <?php if ($orderDetails): ?>
        <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title" id="orderModalLabel">Order Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item">
                                <small class="text-muted">Order ID</small>
                                <div class="fw-bold">#<?php echo htmlspecialchars($orderDetails['id'] ?? 'N/A'); ?></div>
                            </div>
                            <div class="list-group-item">
                                <small class="text-muted">Total Amount</small>
                                <div class="fw-bold text-success">
                                    ₹<?php echo htmlspecialchars($orderDetails['total_amount']); ?></div>
                            </div>
                            <div class="list-group-item">
                                <small class="text-muted">Payment Method</small>
                                <div class="fw-bold text-capitalize">
                                    <?php echo str_replace('_', ' ', htmlspecialchars($orderDetails['payment_method'])); ?>
                                </div>
                            </div>
                            <div class="list-group-item">
                                <small class="text-muted">Shipping Address</small>
                                <div><?php echo nl2br(htmlspecialchars($orderDetails['address'])); ?></div>
                                <div><?php echo htmlspecialchars($orderDetails['landmark']); ?></div>
                            </div>
                            <div class="list-group-item">
                                <small class="text-muted">Contact</small>
                                <div><?php echo htmlspecialchars($orderDetails['name']); ?></div>
                                <div><?php echo htmlspecialchars($orderDetails['contact_number']); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="bootstrap-5.3.2-dist/js/bootstrap.min.js"></script>
</body>

</html>
<?php mysqli_close($con); ?>