<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prodid'])) {
    $prodid = $_POST['prodid'];

    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Add product to cart
    array_push($_SESSION['cart'], $prodid);

    // Return the new cart count
    echo json_encode(['status' => 'success', 'count' => count($_SESSION['cart'])]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>