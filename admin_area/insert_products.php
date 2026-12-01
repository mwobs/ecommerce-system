<?php
include('../includes/connect.php');

if(isset($_POST['insert_product'])){
  
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $product_description = mysqli_real_escape_string($con, $_POST['product_description']);
    $product_keywords = mysqli_real_escape_string($con, $_POST['product_keywords']);
    $product_category = mysqli_real_escape_string($con, $_POST['product_category']);
    $product_brands = mysqli_real_escape_string($con, $_POST['product_brands']);
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
    $product_status = 'true';

    // Accessing images
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'];
    $product_image3 = $_FILES['product_image3']['name'];

    // Accessing image tmp names
    $temp_image1 = $_FILES['product_image1']['tmp_name'];
    $temp_image2 = $_FILES['product_image2']['tmp_name'];
    $temp_image3 = $_FILES['product_image3']['tmp_name'];

    // Checking for empty fields
    if(empty($product_title) || empty($product_description) || empty($product_keywords) || empty($product_category) || 
       empty($product_brands) || empty($product_price) || empty($product_image1) || empty($product_image2) || empty($product_image3)) {
        echo "<script>alert('Please fill all the available fields')</script>";
        exit();
    } else {
        // Move images to the target directory
        move_uploaded_file($temp_image1, "./product_images/$product_image1");
        move_uploaded_file($temp_image2, "./product_images/$product_image2");
        move_uploaded_file($temp_image3, "./product_images/$product_image3");

        // Insert query (Fixed table name and correct column order)
        $insert_products = "INSERT INTO `products` 
        (product_title, product_description, product_keywords, category_id, brand_id, product_image1, product_image2, product_image3, product_price, date, status) 
        VALUES 
        ('$product_title', '$product_description', '$product_keywords', '$product_category', '$product_brands', '$product_image1', '$product_image2', '$product_image3', '$product_price', NOW(), '$product_status')";

        // Execute query
        $result_query = mysqli_query($con, $insert_products);

        if($result_query) {
            echo "<script>alert('Successfully Inserted The Products'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "')</script>";
        }
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products - Admin Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            background: #fff;
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-weight: bold;
            color: #333;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus, .form-select:focus {
            border-color: #17a2b8;
            box-shadow: 0 0 8px rgba(23, 162, 184, 0.5);
        }

        .btn-custom {
            background-color: #17a2b8;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #138496;
            transform: scale(1.05);
        }

    </style>
</head>
<body>

    <div class="container">
        <div class="form-container">
            <h2 class="text-center text-info mb-4">Insert Product</h2>
            
            <form action="" method="post" enctype="multipart/form-data">
                
                <!-- Product Title -->
                <div class="mb-3">
                    <label for="product_title" class="form-label">Product Title</label>
                    <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter Product Title" required>
                </div>

                <!-- Product Description -->
                <div class="mb-3">
                    <label for="product_description" class="form-label">Product Description</label>
                    <textarea name="product_description" id="product_description" class="form-control" rows="3" placeholder="Enter Product Description" required></textarea>
                </div>

                <!-- Product Keywords -->
                <div class="mb-3">
                    <label for="product_keywords" class="form-label">Product Keywords</label>
                    <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="Enter Product Keywords" required>
                </div>

                <!-- Product Category -->
                <div class="mb-3">
                    <label for="product_category" class="form-label">Select Category</label>
                    <select name="product_category" id="product_category" class="form-select">
                        <option value="">Select a Category</option>
                        <?php
                        $select_query = "SELECT * FROM `categories`";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {
                            echo "<option value='{$row['category_id']}'>{$row['category_title']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Product Brand -->
                <div class="mb-3">
                    <label for="product_brands" class="form-label">Select Brand</label>
                    <select name="product_brands" id="product_brands" class="form-select">
                        <option value="">Select a Brand</option>
                        <?php
                        $select_query = "SELECT * FROM `brands`";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {
                            echo "<option value='{$row['brand_id']}'>{$row['brand_title']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Product Images -->
                <div class="mb-3">
                    <label for="product_image1" class="form-label">Product Image 1</label>
                    <input type="file" name="product_image1" id="product_image1" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="product_image2" class="form-label">Product Image 2</label>
                    <input type="file" name="product_image2" id="product_image2" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="product_image3" class="form-label">Product Image 3</label>
                    <input type="file" name="product_image3" id="product_image3" class="form-control" required>
                </div>

                <!-- Product Price -->
                <div class="mb-3">
                    <label for="product_price" class="form-label">Product Price</label>
                    <input type="text" name="product_price" id="product_price" class="form-control" placeholder="Enter Product Price" required>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <input type="submit" name="insert_product" class="btn btn-custom" value="Insert Product">
                </div>

            </form>
        </div>
    </div>

</body>
</html>
