<?php
session_start();
include('dbconfig.php');

$con = mysqli_connect($dbhost, $dbusername, $dbpass, $dbschema);
if (!$con) {
    echo "Connection failed!!";
    die();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect additional details submitted through the form
    $_SESSION['order_details'] = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'contact_number' => $_POST['contact_number'],
        'address' => $_POST['address'],
        'landmark' => $_POST['landmark'],
        'delivery_time' => $_POST['delivery_time']
    ];

    // Redirect to the payment page
    header('Location: payment.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Shipping Details</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            padding-top: 80px;
        }

        .shipping-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: white;
            padding: 2rem;
        }

        .form-label {
            font-weight: 500;
            color: #555;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
            border-color: #0d6efd;
        }

        .btn-proceed {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-proceed:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }

        .step-indicator {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #0d6efd;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <?php include 'cartnav.php'; ?>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="shipping-card">
                    <div class="text-center mb-4">
                        <div class="step-indicator">Step 1 of 2</div>
                        <h2 class="fw-bold">Shipping Details</h2>
                        <p class="text-muted">Where should we deliver your order?</p>
                    </div>

                    <form method="post" action="">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                    placeholder="John Doe">
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                    placeholder="john@example.com">
                            </div>

                            <div class="col-md-6">
                                <label for="contact_number" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="contact_number" name="contact_number"
                                    required placeholder="9876543210">
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">Delivery Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required
                                    placeholder="House No, Street, City..."></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="landmark" class="form-label">Landmark</label>
                                <input type="text" class="form-control" id="landmark" name="landmark" required
                                    placeholder="Near Central Park">
                            </div>

                            <div class="col-md-6">
                                <label for="delivery_time" class="form-label">Preferred Time</label>
                                <select class="form-select" id="delivery_time" name="delivery_time" required>
                                    <option value="" selected disabled>Select a time slot</option>
                                    <option value="9 AM - 12 PM">9 AM - 12 PM</option>
                                    <option value="12 PM - 3 PM">12 PM - 3 PM</option>
                                    <option value="3 PM - 6 PM">3 PM - 6 PM</option>
                                    <option value="6 PM - 9 PM">6 PM - 9 PM</option>
                                </select>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-proceed w-100">
                                    Proceed to Payment <i class="ms-2">→</i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="bootstrap-5.3.2-dist/js/bootstrap.min.js"></script>
</body>

</html>
<?php mysqli_close($con); ?>