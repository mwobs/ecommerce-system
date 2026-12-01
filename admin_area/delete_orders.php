<?php



if (isset($_GET['delete_orders'])) {
    // Get order ID from URL
    $delete_orders = $_GET['delete_orders'];

    // Ensure it's an integer (prevents SQL injection)
    $delete_orders = intval($delete_orders);

    // Delete query
    $delete_query = "DELETE FROM user_orders WHERE order_id='$delete_orders'";
    $result = mysqli_query($con, $delete_query);

    // Redirect with success or error message
    if ($result) {
        echo "<script>alert('Order deleted successfully!');</script>";
        echo "<script>window.location.href='index.php?list_orders';</script>";
    } else {
        die("Error deleting order: " . mysqli_error($con)); // Show error
    }
}
?>
>