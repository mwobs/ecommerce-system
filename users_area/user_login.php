<?php

include('../includes/connect.php');
include('../functions/common_function.php');
@session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <!-- bootstrap  CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    
</head>

<style>
    body{
        overflow-x: hidden;
    }
</style>
<body>
    <div class="container-fluid my-3">
        <h2 class="text-center ">User Login</h2>
        <div class="row d-flex align-items-center justify-content-center mt-5">
            <div class="col-lg-12 col-xl-6">
        <form action="" method="post" enctype="multipart/form-data">
            <!-- username field -->
            <div class="form-outline mb-4">
                <label for="user_username" class="form-label">Username</label>
                <input type="text" id="user_username" class="form-control" placeholder="Enter your username"
                autocomplete="off" required="required" name="user_username">
            </div>

           
            <!-- password field -->
            <div class="form-outline mb-4">
                <label for="user_password" class="form-label">Password</label>
                <input type="password" id="user_password" class="form-control" placeholder="Enter your password"
                autocomplete="off" required="required" name="user_password">
            </div>

            
            <div class="mt-4 pt-2">
                <input type="Submit" value="Login" class="bg-info py-2 px-3 border-0"name="user_login">
                <p class="small fw-bold mt-2 pt-1">Don't have an account ? <a href="user_registration.php" class="text-danger"> Register</a></p>
            </div>
            
        </form>        


            </div>
        </div>


    </div>
    
</body>
</html>

<?php
// Check if login form is submitted
if (isset($_POST['user_login'])) {
    // Escape user inputs to prevent SQL injection
    $user_username = mysqli_real_escape_string($con, $_POST['user_username']);
    $user_password = mysqli_real_escape_string($con, $_POST['user_password']);

    // Query to fetch user details
    $select_query = "SELECT * FROM user_table WHERE username='$user_username'";
    $result = mysqli_query($con, $select_query);

    if (!$result) {
        die("SQL Error: " . mysqli_error($con)); // Debugging statement
    }

    // Check if user exists
    if (mysqli_num_rows($result) > 0) {
        $row_data = mysqli_fetch_assoc($result); // Fetch user data

        // Verify password
        if (password_verify($user_password, $row_data['user_password'])) {
            $user_ip = getUserIP(); // Get user IP address

            // Check if the user has items in the cart
            $select_query_cart = "SELECT * FROM cart_details WHERE ip_address='$user_ip'";
            $select_cart = mysqli_query($con, $select_query_cart);
            $row_count_cart = mysqli_num_rows($select_cart);

            // Redirect based on cart status
            if ($row_count_cart == 0) {
                $_SESSION['username']=$user_username;
                echo "<script>alert('Login successful'); window.location.href='profile.php';</script>";
            } else {
                $_SESSION['username']=$user_username;
                echo "<script>alert('Login successful'); window.location.href='payment.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid Credentials');</script>";
        }
    } else {
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
?>

