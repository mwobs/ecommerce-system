<?php

include('../includes/connect.php');
include('../functions/common_function.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment page</title>
    <!-- bootstrap  CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
</head>
<style>
    img{
        width: 50%;
        margin: auto;
        display: block;

    }
</style>
<body>

<!-- php code to access user id -->

<?php
// Function to get User IP


$user_ip = getUserIP();

// Assuming you have a database connection in `$con`
$get_user = "SELECT user_id FROM user_table WHERE user_ip = ?";
$stmt = mysqli_prepare($con, $get_user);
mysqli_stmt_bind_param($stmt, "s", $user_ip);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($run_query = mysqli_fetch_assoc($result)) {
    $user_id = $run_query['user_id'];
} else {
    $user_id = null; // Handle case where user is not found
}
?>
<div class="container">
    <h2 class="text-center text-info">Payment Options</h2>
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col-md-6">
            <!-- Replace with your actual M-Pesa payment link -->
            <a href="https://mpesa.com/pay" target="_blank">
                <img src="../images/mpesa.jpg" alt="M-Pesa Payment" class="payment_img">
            </a>
        </div>
        <div class="col-md-6">
            <?php if ($user_id !== null): ?>
                <a href="order.php?user_id=<?php echo htmlspecialchars($user_id); ?>">
                    <h2>Pay offline</h2>
                </a>
            <?php else: ?>
                <h2>User not found</h2>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>