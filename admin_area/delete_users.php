<?php



if (isset($_GET['delete_users'])) {
    // Get order ID from URL
    $delete_users = $_GET['delete_users'];

    // Ensure it's an integer (prevents SQL injection)
    $delete_users = intval($delete_users);

    // Delete query
    $delete_query = "DELETE FROM user_table WHERE user_id='$delete_users'";
    $result = mysqli_query($con, $delete_query);

    // Redirect with success or error message
    if ($result) {
        echo "<script>alert('User deleted successfully!');</script>";
        echo "<script>window.location.href='index.php?list_users';</script>";
    } else {
        die("Error deleting order: " . mysqli_error($con)); // Show error
    }
}
?>
>