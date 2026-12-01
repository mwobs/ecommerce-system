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
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">

    <style>
        /* General Body Styling */
        body {
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: #17a2b8 !important;
            display: flex;
            align-items: center;
            padding: 10px 20px;
        }

        .navbar .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .navbar .nav-link:hover {
            color: #f8f9fa !important;
            text-decoration: underline;
        }

        /* Dashboard Title */
        .dashboard-title {
            background: #f8f9fa;
            text-align: center;
            padding: 15px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #343a40;
            border-bottom: 3px solid #17a2b8;
        }

        /* Sidebar Navigation */
        .sidebar {
            background: #343a40;
            min-height: 100vh;
            padding: 15px;
        }

        .sidebar .nav-link {
            color: white;
            font-size: 1.1rem;
            padding: 10px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        .sidebar .nav-link:hover {
            background: #17a2b8;
            color: #fff;
        }

        /* Footer */
        .footer {
            background: #17a2b8;
            color: white;
            text-align: center;
            padding: 10px;
            position: relative;
            bottom: 0;
            width: 100%;
            margin-top: 20px;
        }

        /* Prevent footer from overlapping */
        .content-container {
            min-height: calc(100vh - 100px);
            margin-bottom: 50px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a href="#" class="navbar-brand text-white">
                <img src="../images/logo.jpg" alt="Logo" width="50" height="50" class="rounded-circle">
                Admin Panel
            </a>
            <ul class="navbar-nav ms-auto">
                <?php
                if (!isset($_SESSION['admin_name']) || empty($_SESSION['admin_name'])) {
                    echo '<li class="nav-item"><a class="nav-link" href="#">Welcome Admin</a></li>';
                    echo '<li class="nav-item"><a class="nav-link" href="admin_login.php">Login</a></li>';
                } else {
                    echo '<li class="nav-item"><a class="nav-link" href="#">Welcome ' . htmlspecialchars($_SESSION['admin_name']) . '</a></li>';
                    echo '<li class="nav-item"><a class="nav-link" href="admin_logout.php">Logout</a></li>';
                }
                ?>
            </ul>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-title">
        Manage Details
    </div>

    <!-- Sidebar & Content -->
    <div class="container-fluid content-container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <nav class="nav flex-column">
                    <a href="index.php?insert_products" class="nav-link"><i class="fas fa-plus-circle"></i> Insert Products</a>
                    <a href="index.php?view_products" class="nav-link"><i class="fas fa-box"></i> View Products</a>
                    <a href="index.php?insert_category" class="nav-link"><i class="fas fa-folder-plus"></i> Insert Categories</a>
                    <a href="index.php?view_categories" class="nav-link"><i class="fas fa-folder-open"></i> View Categories</a>
                    <a href="index.php?insert_brand" class="nav-link"><i class="fas fa-tags"></i> Insert Brands</a>
                    <a href="index.php?view_brands" class="nav-link"><i class="fas fa-tag"></i> View Brands</a>
                    <a href="index.php?list_orders" class="nav-link"><i class="fas fa-shopping-cart"></i> All Orders</a>
                    <a href="index.php?list_payments" class="nav-link"><i class="fas fa-credit-card"></i> All Payments</a>
                    <a href="index.php?list_users" class="nav-link"><i class="fas fa-users"></i> List Users</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">                    
                   <div class="d-flex flex-wrap justify-content-center gap-2 my-3">
                    <a href="index.php?insert_products" class="btn btn-info text-light">Insert Products</a>
                    <a href="index.php?view_products" class="btn btn-info text-light">View Products</a>
                    <a href="index.php?insert_category" class="btn btn-info text-light">Insert Categories</a>
                    <a href="index.php?view_categories" class="btn btn-info text-light">View Categories</a>
                    <a href="index.php?insert_brand" class="btn btn-info text-light">Insert Brands</a>
                    <a href="index.php?view_brands" class="btn btn-info text-light">View Brands</a>
                    <a href="index.php?list_orders" class="btn btn-info text-light">All Orders</a>
                    <a href="index.php?list_payments" class="btn btn-info text-light">All Payments</a>
                    <a href="index.php?list_users" class="btn btn-info text-light">List Users</a>

                </div>

                <!-- Dynamic Content Loading -->
                <div class="container my-1">
                    <?php
                    if (isset($_GET['insert_products'])) { include('insert_products.php'); }
                    if (isset($_GET['insert_category'])) { include('insert_categories.php'); }
                    if (isset($_GET['insert_brand'])) { include('insert_brands.php'); }
                    if (isset($_GET['view_products'])) { include('view_products.php'); }
                    if (isset($_GET['edit_products'])) { include('edit_products.php'); }
                    if (isset($_GET['delete_product'])) { include('delete_product.php'); }
                    if (isset($_GET['view_categories'])) { include('view_categories.php'); }
                    if (isset($_GET['view_brands'])) { include('view_brands.php'); }
                    if (isset($_GET['edit_category'])) { include('edit_category.php'); }
                    if (isset($_GET['edit_brands'])) { include('edit_brands.php'); }
                    if (isset($_GET['delete_category'])) { include('delete_category.php'); }
                    if (isset($_GET['delete_brands'])) { include('delete_brands.php'); }
                    if (isset($_GET['list_orders'])) { include('list_orders.php'); }
                    if (isset($_GET['list_payments'])) { include('list_payments.php'); }
                    if (isset($_GET['list_users'])) { include('list_users.php'); }
                    if (isset($_GET['delete_orders'])) { include('delete_orders.php'); }
                    if (isset($_GET['delete_payments'])) { include('delete_payments.php'); }
                    if (isset($_GET['delete_users'])) { include('delete_users.php'); }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>All rights reserved &copy; 2025 - Designed by Vivian</p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
