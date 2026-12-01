<?php
// Ensure session is active
if (!isset($_SESSION['username'])) {
    echo "<p class='text-danger text-center'>Session expired. Please log in again.</p>";
    exit();
}

$user_session_name = $_SESSION['username'];

// Secure the session username against SQL injection
$user_session_name = mysqli_real_escape_string($con, $user_session_name);

// Query to fetch user details
$select_query = "SELECT * FROM user_table WHERE username = '$user_session_name'";
$result_query = mysqli_query($con, $select_query);

if (!$result_query || mysqli_num_rows($result_query) == 0) {
    echo "<p class='text-danger text-center'>User not found!</p>";
    exit();
}

$row_fetch = mysqli_fetch_assoc($result_query);
$user_id = $row_fetch['user_id'];
$username = $row_fetch['username'];
$user_email = $row_fetch['user_email'];
$user_address = $row_fetch['user_address'];
$user_mobile = $row_fetch['user_mobile'];

if (isset($_POST['user_update'])) {
    // Get user inputs safely
    $new_username = mysqli_real_escape_string($con, $_POST['user_username']);
    $new_user_email = mysqli_real_escape_string($con, $_POST['user_email']);
    $new_user_address = mysqli_real_escape_string($con, $_POST['user_address']);
    $new_user_mobile = mysqli_real_escape_string($con, $_POST['user_mobile']);

    $update_data = "UPDATE user_table 
                    SET username = '$new_username', 
                        user_email = '$new_user_email', 
                        user_address = '$new_user_address', 
                        user_mobile = '$new_user_mobile'";

    // Handling file upload if a new image is selected
    if (!empty($_FILES['user_image']['name'])) {
        $user_image = $_FILES['user_image']['name'];
        $user_image_tmp = $_FILES['user_image']['tmp_name'];
        $image_path = "user_images/$user_image";

        // Ensure the image is uploaded before updating database
        if (move_uploaded_file($user_image_tmp, $image_path)) {
            $update_data .= ", user_image = '$user_image'"; // Append image update to query
        } else {
            echo "<script>alert('Image upload failed. Check folder permissions.');</script>";
        }
    }

    $update_data .= " WHERE user_id = '$user_id'";

    // Execute the update query
    $result_query_update = mysqli_query($con, $update_data);

    if ($result_query_update) {
        // Update session variables to reflect changes
        $_SESSION['username'] = $new_username;
        $_SESSION['user_email'] = $new_user_email;

        echo "<script>alert('Data updated successfully'); window.location.href='logout.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($con) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit account</title>
    <head>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: auto;
        }
        .form-control {
            border-radius: 5px;
        }
        .edit_image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-left: 10px;
        }
        .btn-update {
            background-color: #17a2b8;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-update:hover {
            background-color: #138496;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h3 class="text-center text-success mb-4">Edit Account</h3>
        <form action="" method="post" enctype="multipart/form-data" class="text-center">
            <div class="form-outline mb-3">
                <input type="text" class="form-control" name="user_username" placeholder="Username" 
                value="<?php echo $username ?>">
            </div>
            <div class="form-outline mb-3">
                <input type="email" class="form-control" name="user_email" placeholder="Email"
                value="<?php echo $user_email ?>">
            </div>
            <div class="form-outline mb-3 d-flex align-items-center">
                <input type="file" class="form-control" name="user_image">
                <img src="./user_images/<?php echo $user_image ?>" alt="" class="edit_image">
            </div>
            <div class="form-outline mb-3">
                <input type="text" class="form-control" name="user_address" placeholder="Address"
                value="<?php echo $user_address ?>">
            </div>
            <div class="form-outline mb-3">
                <input type="text" class="form-control" name="user_mobile" placeholder="Mobile Number"
                value="<?php echo $user_mobile ?>">
            </div>
            <input type="submit" value="Update" class="btn-update" name="user_update">
        </form>
    </div>
</body>

</html>