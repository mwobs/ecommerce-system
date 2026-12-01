<?php
include('./includes/connect.php');
include('functions/common_function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabrica Online Fashion Store</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <style>
        /* Logo Styling */
        .logo {
            height: 60px; 
            width: auto; 
            border-radius: 8px;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-info">
        <div class="container-fluid">
            <!-- Logo -->
            <div class="d-flex align-items-center">
                <img src="./images/logo.jpg" alt="Fabrica Logo" class="logo">
            </div>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="display_all.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="./users_area/user_registration.php">Register</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>
                        <sup><?php cart_item(); ?></sup></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Total Price: <?php total_cart_price(); ?> /-</a>
                    </li>
                </ul>
                
                <form class="d-flex" role="search" action="search_product.php" method="get">
                    <input class="form-control me-2" type="search" placeholder="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
            </div>
        </div>
    </nav>

    <!-- Cart Function -->
    <?php cart(); ?>

    <!-- Secondary Navbar -->
    <nav class="navbar navbar-dark bg-secondary">
        <ul class="navbar-nav d-flex flex-row">
            <?php
            if (!isset($_SESSION['username'])) {
                echo '<li class="nav-item"><a class="nav-link mx-3" href="#">Welcome Guest</a></li>';
            } else {
                echo '<li class="nav-item"><a class="nav-link mx-3" href="#">Welcome ' . htmlspecialchars($_SESSION['username']) . '</a></li>';
            }

            if (!isset($_SESSION['username'])) {
                echo '<li class="nav-item"><a class="nav-link mx-3" href="./users_area/user_login.php">Login</a></li>';
            } else {
                echo '<li class="nav-item"><a class="nav-link mx-3" href="./users_area/logout.php">Logout</a></li>';
            }
            ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <div class="bg-light text-center">
        <h3>Fabrica Store</h3>
        <p>Communication is the heart of eCommerce and community</p>
    </div>

    <!-- Main Content -->
    <div class="row px-1">
        <div class="col-md-10">
            <div class="row">
                <?php
                getproducts();
                get_unique_categories();
                get_unique_brands();
                ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-2 bg-secondary p-0">
            <ul class="navbar-nav text-center">
                <li class="nav-item bg-info"><a class="nav-link text-light"><h4>Delivery Brands</h4></a></li>
                <?php getbrands(); ?>
            </ul>
            <ul class="navbar-nav text-center">
                <li class="nav-item bg-info"><a class="nav-link text-light"><h4>Category</h4></a></li>
                <?php getcategories(); ?>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <?php include("./includes/footer.php"); ?>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
