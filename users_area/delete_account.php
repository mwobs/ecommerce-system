<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Ensure the parent container is a flexbox */
        body, html {
            height: 100%;
            margin: 0;
        }

        .main-content {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 250px); /* Reduce this value for even less top margin */
    width: 100%;
    background-color: #f8f9fa;
    padding-top: 5px; /* Slight padding for spacing */
}


        /* Center the delete container */
        .delete-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 400px;
        }

        .btn-danger, .btn-secondary {
            padding: 10px;
            width: 100%;
        }

        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <div class="main-content">
        <div class="delete-container">
            <h3 class="text-danger fw-bold">Delete Account</h3>
            <p class="text-muted">Are you sure you want to delete your account? This action cannot be undone.</p>
            <form action="" method="post">
                <div class="mb-3">
                    <input type="submit" name="delete" class="btn btn-danger" value="Delete Account">
                </div>
                <div>
                    <input type="submit" name="dont_delete" class="btn btn-secondary" value="Cancel">
                </div>
            </form>
        </div>
    </div>

</body>
</html>

<?php
$username_session=$_SESSION['username'];
if(isset($_POST['delete'])){
    $delete_query = "DELETE FROM user_table WHERE username = '$username_session'";
    $result=mysqli_query($con,$delete_query);
    if($result){
        session_destroy();
        echo "<script>alert('Account Deleted Successfully')</script>";
        echo "<script>window.open('../index.php','_self')</script>";
    }

}
if(isset($_POST['dont_delete'])){
    echo "<script>window.open('profile.php','_self')</script>";

}




?>
