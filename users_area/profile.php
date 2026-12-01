<!-- connection file -->
<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome <?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></title>

    <!-- bootstrap  CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- font awesome link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- css file -->
     <link rel="stylesheet" href="../style.css">
     <style>
      .logo {
            height: 60px; 
            width: auto; 
            border-radius: 8px;
            object-fit: contain;
        }
      .profile_img{
    width: 40%;
    /* height: 40%; */
    margin: auto;
    display: block;
    object-fit: contain;
}
.edit_image{
    width: 100px;
    height: 100px;
    object-fit: contain;

}
     </style>

     
</head>
<body>
    <!-- navbar -->
<div class="container-fluid p-0">

    <!-- first child -->
 <nav class="navbar navbar-expand-lg bg-info">
  <div class="container-fluid">
  <img src="../images/logo.jpg" alt="logo" class="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" href="../display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php">My Account</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" href="../cart.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item();    ?></sup></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">TotalPrice: <?php total_cart_price(); ?> /-</a>
        </li>    
      </ul>
      <form class="d-flex" role="search" action="../search_product.php" method="get">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
        
         <input type="Submit" value="Search" class="btn btn-outline-light" name="search_data_product">
      </form>
    </div>
  </div>
</nav>

<!-- calling cart function -->
 <?php
   cart_item();
   cart();

?>

   <!-- second child -->
<nav class="navbar navbar-dark bg-secondary">
  <ul class="navbar-nav d-flex flex-row">
  <?php
    if (!isset($_SESSION['username'])) {
      echo '<li class="nav-item">
              <a class="nav-link mx-3" href="#">Welcome Guest</a>
            </li>';
  } else {
      echo '<li class="nav-item">
              <a class="nav-link mx-3" href="#">Welcome ' . htmlspecialchars($_SESSION['username']) . '</a>
            </li>';
  }
  
    if(!isset($_SESSION['username'])){
      echo '<li class="nav-item">
      <a class="nav-link mx-3" href="./users_area/user_login.php">Login</a>
    </li';
    }else{
      echo '<li class="nav-item">
      <a class="nav-link mx-3" href="./users_area/logout.php">Logout</a>
    </li';

    }
?>      
  </ul>
</nav>


 <!-- third child -->
<div class="bg-light">
  <h3 class="text-center">Fabrica Store</h3>
  <p class="text-center">Communication is the heart of ecommerce and community</p>
</div>

<!-- Profile Sidebar -->
<div class="row">
    <div class="col-md-2">
        <ul class="navbar-nav bg-dark text-center p-3 rounded">
            <li class="nav-item bg-info rounded p-2">
                <a class="nav-link text-light fw-bold" href="#"><h4>Your Profile</h4></a>
            </li>

            <?php
            $username = $_SESSION['username'] ?? ''; // Assign username if available

            if (!empty($username)) {
                include('../includes/connect.php'); // Include database connection

                // Fetch user image from the database
                $user_image_query = "SELECT user_image FROM user_table WHERE username='$username'";
                $result_image = mysqli_query($con, $user_image_query);

                if ($result_image && mysqli_num_rows($result_image) > 0) {
                    $row_image = mysqli_fetch_assoc($result_image);
                    $user_image = $row_image['user_image'];

                    echo "<li class='nav-item'>
                            <img src='./user_images/$user_image' alt='Profile Image' class='profile-img my-3 rounded-circle border border-light'>
                          </li>";
                } else {
                    echo "<li class='nav-item'><p class='text-light'>No Profile Image</p></li>";
                }
            } else {
                echo "<li class='nav-item'><p class='text-light'>Guest User</p></li>";
            }
            ?>

            <li class="nav-item">
                <a class="nav-link text-light fw-semibold py-2" href="profile.php">📌 Pending Orders</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light fw-semibold py-2" href="profile.php?edit_account">✏️ Edit Account</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light fw-semibold py-2" href="profile.php?my_orders">🛍️ My Orders</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger fw-semibold py-2" href="profile.php?delete_account">🗑️ Delete Account</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-warning fw-semibold py-2" href="logout.php">🚪 Logout</a>
            </li>
        </ul>
    </div>

    <div class="col-md-10 text-center">
        <!-- Content goes here -->
         <?php  get_user_order_details();  
         if(isset($_GET['edit_account'])){
            include('edit_account.php');
         }
         if(isset($_GET['my_orders'])){
            include('user_orders.php');
         }
         if(isset($_GET['delete_account'])){
            include('delete_account.php');
         }
         
         
         
         ?>
    </div>
</div>

<!-- Custom CSS -->
<style>
    .profile-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        display: block;
        margin: 0 auto;
    }

    .navbar-nav {
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    .nav-link {
        transition: all 0.3s ease-in-out;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 5px;
    }

    .bg-dark {
        background-color: #343a40 !important;
    }
</style>



<!-- last child -->
 <!-- include footer -->

 <?php include("../includes/footer.php")   ?>

<!-- bootstrap js link-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>