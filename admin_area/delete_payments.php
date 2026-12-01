<?php



if (isset($_GET['delete_payments'])) {
    // Get order ID from URL
    $delete_payments = $_GET['delete_payments'];

    // Ensure it's an integer (prevents SQL injection)
    $delete_payments = intval($delete_payments);

    // Delete query
    $delete_query = "DELETE FROM user_payments WHERE payment_id='$delete_payments'";
    $result = mysqli_query($con, $delete_query);

    // Redirect with success or error message
    if ($result) {
        echo "<script>alert('Payment deleted successfully!');</script>";
        echo "<script>window.location.href='index.php?list_payments';</script>";
    } else {
        die("Error deleting order: " . mysqli_error($con)); // Show error
    }
}
?>
>