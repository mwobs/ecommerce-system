<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <!-- bootstrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

     <!-- font awesome file -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" >

      <style>
           body{
            overflow: hidden;
           }
      </style>


</head>
<body>
    <div class="container-fluid m-3">
        <h2 class="text-center mb-5">Admin Registration</h2>
        <div class="row d-flex justify-content-center ">
            <div class="col-lg-6 col-xl-5">
                <img src="../images/image.jpg" alt="Admin Registration" class="img-fluid">
            </div>

            <div class="col-lg-6 col-xl-5">
                <form action="" method="post">
                    <div class="form-outline mb-4">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control"
                        placeholder="Enter your username" required="required">
                    </div>

                    <div class="form-outline mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                        placeholder="Enter your Email" required="required">
                    </div>

                    <div class="form-outline mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                        placeholder="Enter your Password" required="required">
                    </div>

                    <div class="form-outline mb-4">
    <label for="confirm_password" class="form-label">Confirm Password</label>
    <input type="password" name="confirm_password" id="confirm_password" class="form-control"
    placeholder="Enter your confirm password" required="required">
</div>

                    <div>
                        <input type="submit" name="admin_registration" value="Register" class="bg-info py-2 px-3 border-0" >
                        <p class="small fw-bold mt-2 pt-1">Do you already have an account? <a href="admin_login.php" class="link-danger">Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<!-- PHP Code for Admin Registration -->
<?php
include('../includes/connect.php');
session_start();

if (isset($_POST['admin_registration'])) {
    $admin_name = mysqli_real_escape_string($con, $_POST['username']); // Ensure correct input name
    $admin_email = mysqli_real_escape_string($con, $_POST['email']);
    $admin_password = mysqli_real_escape_string($con, $_POST['password']);
    $admin_confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);

    if ($admin_password !== $admin_confirm_password) {
        echo "<script>alert('Passwords do not match');</script>";
        exit();
    }

    $hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);

    $select_query = "SELECT * FROM admin_table WHERE admin_name = '$admin_name' OR admin_email = '$admin_email'";
    $result = mysqli_query($con, $select_query);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Username or Email already exists');</script>";
    } else {
        $insert_query = "INSERT INTO admin_table (admin_name, admin_email, admin_password) 
                         VALUES ('$admin_name', '$admin_email', '$hashed_password')";

        if (mysqli_query($con, $insert_query)) {
            $_SESSION['admin_name'] = $admin_name;
            session_write_close(); // Ensure session is saved
            echo "<script>alert('Registration successful! Redirecting...');</script>";
            echo "<script>window.location.href='admin_login.php';</script>";
        } else {
            echo "<script>alert('Error occurred during registration');</script>";
        }
    }
}
?>
