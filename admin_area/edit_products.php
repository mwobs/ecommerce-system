<?php


if (isset($_GET['edit_products'])) {
    $edit_id = intval($_GET['edit_products']); // Ensure it's an integer

    // Fetch product details
    $get_data = "SELECT * FROM products WHERE product_id = $edit_id";
    $result = mysqli_query($con, $get_data);

    if ($row = mysqli_fetch_assoc($result)) {
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_keywords = $row['product_keywords'];
        $category_id = $row['category_id'];
        $brand_id = $row['brand_id'];
        $product_image1 = $row['product_image1'];
        $product_image2 = $row['product_image2'];
        $product_image3 = $row['product_image3'];
        $product_price = $row['product_price'];
    } 

    // Fetch category name
    $category_title = "Unknown"; // Default value to avoid errors
    $select_category = "SELECT * FROM categories WHERE category_id = $category_id";
    $result_category = mysqli_query($con, $select_category);
    if ($row_category = mysqli_fetch_assoc($result_category)) {
        $category_title = $row_category['category_title'];
    }

    // Fetch brand name
    $brand_title = "Unknown"; // Default value to avoid errors
    $select_brand = "SELECT * FROM brands WHERE brand_id = $brand_id";
    $result_brand = mysqli_query($con, $select_brand);
    if ($row_brand = mysqli_fetch_assoc($result_brand)) {
        $brand_title = $row_brand['brand_title'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f4; }
        .form-container { max-width: 600px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); margin: auto; margin-top: 50px; }
        .form-label { font-weight: bold; color: #333; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #ccc; padding: 10px; }
        .btn-custom { background-color: #007bff; color: white; border-radius: 8px; padding: 10px 20px; font-size: 16px; font-weight: bold; transition: 0.3s; }
        .btn-custom:hover { background-color: #0056b3; }
        .product-img { width: 50px; height: 50px; border-radius: 5px; margin-left: 10px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2 class="text-center mb-4">Edit Product</h2>
    <form action="" method="post" enctype="multipart/form-data">

        <div class="form-outline">
            <label class="form-label">Product Title</label>
            <input type="text" name="product_title" value="<?php echo $product_title; ?>" class="form-control" required>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Description</label>
            <input type="text" name="product_desc" value="<?php echo $product_description; ?>" class="form-control" required>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Keywords</label>
            <input type="text" name="product_keywords" value="<?php echo $product_keywords; ?>" class="form-control" required>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Category</label>
            <select name="product_category" class="form-select">
                <option value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                <?php
                $resultCategories = mysqli_query($con, "SELECT * FROM categories");
                while ($rowCategory = mysqli_fetch_assoc($resultCategories)) {
                    echo "<option value='{$rowCategory['category_id']}'>{$rowCategory['category_title']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Brand</label>
            <select name="product_brands" class="form-select">
                <option value="<?php echo $brand_id; ?>"><?php echo $brand_title; ?></option>
                <?php
                $resultBrands = mysqli_query($con, "SELECT * FROM brands");
                while ($rowBrand = mysqli_fetch_assoc($resultBrands)) {
                    echo "<option value='{$rowBrand['brand_id']}'>{$rowBrand['brand_title']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Image 1</label>
            <div class="d-flex align-items-center">
                <input type="file" name="product_image1" class="form-control">
                <img src="./product_images/<?php echo $product_image1; ?>" class="product-img">
            </div>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Image 2</label>
            <div class="d-flex align-items-center">
                <input type="file" name="product_image2" class="form-control">
                <img src="./product_images/<?php echo $product_image2; ?>" class="product-img">
            </div>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Image 3</label>
            <div class="d-flex align-items-center">
                <input type="file" name="product_image3" class="form-control">
                <img src="./product_images/<?php echo $product_image3; ?>" class="product-img">
            </div>
        </div>

        <div class="form-outline">
            <label class="form-label">Product Price</label>
            <input type="text" name="product_price" value="<?php echo $product_price; ?>" class="form-control" required>
        </div>

        <div class="text-center">
            <input type="submit" name="edit_product" value="Update Product" class="btn btn-custom">
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
if (isset($_POST['edit_product'])) {
    $product_title = $_POST['product_title'];
    $product_desc = $_POST['product_desc'];
    $product_keywords = $_POST['product_keywords'];
    $product_category = $_POST['product_category'];
    $product_brands = $_POST['product_brands'];
    $product_price = $_POST['product_price'];

    // Fetch existing images from the database
    $get_images = "SELECT product_image1, product_image2, product_image3 FROM products WHERE product_id = '$edit_id'";
    $result_images = mysqli_query($con, $get_images);
    $row_images = mysqli_fetch_assoc($result_images);

    // Handle new image uploads, keeping old ones if no new image is uploaded
    $product_image1 = !empty($_FILES['product_image1']['name']) ? $_FILES['product_image1']['name'] : $row_images['product_image1'];
    $product_image2 = !empty($_FILES['product_image2']['name']) ? $_FILES['product_image2']['name'] : $row_images['product_image2'];
    $product_image3 = !empty($_FILES['product_image3']['name']) ? $_FILES['product_image3']['name'] : $row_images['product_image3'];

    // Move uploaded files to the correct directory
    if (!empty($_FILES['product_image1']['name'])) {
        move_uploaded_file($_FILES['product_image1']['tmp_name'], "./product_images/$product_image1");
    }
    if (!empty($_FILES['product_image2']['name'])) {
        move_uploaded_file($_FILES['product_image2']['tmp_name'], "./product_images/$product_image2");
    }
    if (!empty($_FILES['product_image3']['name'])) {
        move_uploaded_file($_FILES['product_image3']['tmp_name'], "./product_images/$product_image3");
    }

    // Update the database
    $update_products = "UPDATE products SET 
        product_title='$product_title', 
        product_description='$product_desc', 
        product_keywords='$product_keywords', 
        category_id='$product_category', 
        brand_id='$product_brands', 
        product_image1='$product_image1', 
        product_image2='$product_image2', 
        product_image3='$product_image3', 
        product_price='$product_price', 
        date=NOW() 
        WHERE product_id='$edit_id'";

    if (mysqli_query($con, $update_products)) {
        echo "<script>alert('Product updated successfully')</script>";
        echo "<script>window.open('index.php?view_products','_self')</script>";
    } else {
        echo "<script>alert('Error updating product')</script>";
    }
}
?>

