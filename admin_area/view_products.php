<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
</head>
<body class="bg-light">

    <div class="container mt-4">
        <h3 class="text-center text-success">All Products</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center">
                <thead class="bg-info text-white">
                    <tr>
                        <th>Product Id</th>
                        <th>Product Title</th>
                        <th>Product Image</th>
                        <th>Product Price</th>
                        <th>Total Sold</th>
                        <th>Status</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody class="bg-secondary text-light">
                <?php
    $get_products = "SELECT * FROM products";
    $result = mysqli_query($con, $get_products);
    $number = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_image1 = $row['product_image1'];
        $product_price = $row['product_price'];
        $status = $row['status'];
        $number++;
?>
        <tr>
                <td> <?php echo $number ?></td>
                <td> <?php echo $product_title ?></td>
                <td><img src='./product_images/<?php echo $product_image1 ?>' alt='Product Image' class='img-fluid' style='width: 50px; height: 50px; border-radius: 5px;'></td>
                <td><?php echo $product_price ?>/- </td>
                <td>
                    <?php
                    $get_count = "SELECT COUNT(*) AS order_count FROM orders_pending WHERE product_id = $product_id";
                    $result_count=mysqli_query($con, $get_count);
                    $rows_count=mysqli_num_rows($result_count);
                    echo $rows_count;
                    
                    
                    
                    ?></td>
                <td><span class='badge bg-success'><?php echo $status ?></span></td>
                <td>
                    <a href='index.php?edit_products=<?php echo $product_id ?>' class='btn btn-warning btn-sm'>
                        <i class='fas fa-edit'></i> Edit
                    </a>
                </td>
                <td>
                    <a href='index.php?delete_product=<?php echo $product_id ?>' class='btn btn-danger btn-sm'>
                        <i class='fas fa-trash-alt'></i> Delete
                    </a>
                </td>
            </tr>
            <?php
    }
?>

                   
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
