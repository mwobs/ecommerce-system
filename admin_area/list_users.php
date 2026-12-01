<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
       body {
           font-family: Arial, sans-serif;
           background: #f8f9fa; /* Light background */
           color: #212529;
           text-align: center;
       }
       h3 {
           font-size: 28px;
           font-weight: bold;
           margin: 20px;
           color: #17a2b8;
       }
       table {
           width: 90%;
           margin: auto;
           border-collapse: collapse;
           box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
           border-radius: 12px;
           overflow: hidden;
           background: white;
       }
       thead {
           background: #17a2b8;
           color: white;
           font-size: 18px;
       }
       tbody {
           font-size: 16px;
           color: #212529;
       }
       th, td {
           text-align: center;
           vertical-align: middle;
           padding: 15px;
           border: 1px solid #ddd;
       }
       tbody tr:nth-child(even) {
           background: #f1f1f1;
       }
       tbody tr:hover {
           background: #e2e6ea;
           transition: 0.3s ease-in-out;
       }
       .btn-delete {
           background: #ff3b3b;
           color: white;
           padding: 10px 15px;
           border-radius: 6px;
           text-decoration: none;
           font-weight: bold;
           transition: 0.3s ease-in-out;
       }
       .btn-delete:hover {
           background: #e62e2e;
       }
       img {
           width: 50px;
           height: 50px;
           border-radius: 50%;
           object-fit: cover;
       }
    </style>
</head>
<body>

   <h3>All Users</h3>
   <table class="table table-bordered mt-5">
    <thead>
    <?php
    include('../includes/connect.php'); // Ensure the database connection is included

    $get_users = "SELECT * FROM user_table";
    $result = mysqli_query($con, $get_users);
    $row_count = mysqli_num_rows($result);

    echo '<tr>
            <th>Sl No</th>
            <th>Username</th>
            <th>User Email</th>
            <th>User Image</th>
            <th>User Address</th>
            <th>User Mobile</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>';

    if ($row_count == 0) {
        echo "<h2 class='text-danger text-center mt-5'>No Users yet</h2>";
    } else {
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $user_id = $row_data['user_id'];
            $username = $row_data['username'];
            $user_email = $row_data['user_email'];
            $user_image = $row_data['user_image'];
            $user_address = $row_data['user_address'];
            $user_mobile = $row_data['user_mobile'];
            $number++;
        
            echo " <tr>
                <td>$number</td>
                <td>$username</td>
                <td>$user_email</td>
                <td><img src='../users_area/user_images/$user_image' alt='$username'/></td>
                <td>$user_address</td>
                <td>$user_mobile</td>
                <td><a href='index.php?delete_users=$user_id' 
                class='btn-delete' onclick=\"return confirm('Are you sure you want to delete this user?');\">
                <i class='fas fa-trash-alt'></i> Delete</a></td>
            </tr>";
        }
    }
    ?>
    </tbody>
   </table>

</body>
</html>
