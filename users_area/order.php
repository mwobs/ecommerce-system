<?php

include('../includes/connect.php');
include('../functions/common_function.php');

if(isset($_GET['user_id'])){
    $user_id = $_GET['user_id'];
}

// Getting total items and total price of all items
$get_ip_address = getUserIP();
$total_price = 0;

// Fixed SELECT query syntax
$cart_query_price = "SELECT * FROM `cart_details` WHERE ip_address='$get_ip_address'";
$result_cart_price = mysqli_query($con, $cart_query_price);

if ($result_cart_price) {
    $invoice_number = mt_rand();
    $status='pending';

    $count_products = mysqli_num_rows($result_cart_price);
    
    while ($row_price = mysqli_fetch_array($result_cart_price)) {
        $product_id = $row_price['product_id'];

        // Fixed SELECT query syntax
        $select_product = "SELECT * FROM `products` WHERE product_id=$product_id";
        $run_price = mysqli_query($con, $select_product);

        while ($row_product_price = mysqli_fetch_array($run_price)) {
            $total_price += $row_product_price['product_price']; // Direct addition
        }
    }
}

// Getting quantity from cart
$get_cart = "SELECT * FROM `cart_details`";
$run_cart = mysqli_query($con, $get_cart);
$get_item_quantity = mysqli_fetch_array($run_cart);

$quantity = isset($get_item_quantity['quantity']) ? $get_item_quantity['quantity'] : 0;
if ($quantity == 0) {
    $quantity = 1;
    $subtotal = $total_price;
} else {
    $subtotal = $total_price * $quantity;
}

// Ensure $status is defined
$status = "Pending";

// Insert order details into database
$insert_orders = "INSERT INTO `user_orders` (user_id, amount_due, invoice_number, total_products, order_date, order_status) 
                  VALUES ($user_id, $subtotal, $invoice_number, $count_products, NOW(), '$status')";

$result_query = mysqli_query($con, $insert_orders);

if ($result_query) {
    echo "<script>alert('Orders are submitted successfully');</script>";
    echo "<script>window.open('profile.php','_self');</script>";
}

// orders pending
$insert_pending_orders = "INSERT INTO `orders_pending` (user_id,invoice_number,product_id,quantity,order_status) 
                  VALUES ($user_id, $invoice_number, $product_id,  $quantity, '$status')";

$result_pending_orders = mysqli_query($con, $insert_pending_orders);  


/// Deleting items from the cart
$empty_cart = "DELETE FROM `cart_details` WHERE ip_address='$get_ip_address'";
$result_delete = mysqli_query($con, $empty_cart);

if ($result_delete) {
    echo "<script>alert('Cart has been emptied successfully');</script>";
} else {
    echo "<script>alert('Error occurred while emptying the cart');</script>";
}




?>



