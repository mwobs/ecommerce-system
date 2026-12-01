<?php
if(isset($_GET['edit_brands'])){
    $edit_brand=$_GET['edit_brands'];
    
    $get_brands="SELECT * FROM brands WHERE brand_id=$edit_brand";
    $result=mysqli_query($con,$get_brands);
    $row=mysqli_fetch_assoc($result);
    $brand_title=$row['brand_title'];
    
}

if(isset($_POST['edit_brand'])){
    $brand_title=$_POST['brand_title'];
    
    $update_query="UPDATE brands SET brand_title='$brand_title' WHERE brand_id=$edit_brand";
    $result_brand=mysqli_query($con,$update_query);
    if($result_brand){
        echo "<script>alert('Brand has been updated successfully')</script>";
        echo "<script>window.open('./index.php?view_brands','_self')</script>";
    }

}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            width: 40%;
            margin: 60px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            color: #28a745;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 12px;
            font-size: 16px;
        }
        .btn-update {
            background: #17a2b8;
            color: white;
            font-weight: bold;
            padding: 12px 20px;
            border-radius: 8px;
            transition: 0.3s ease-in-out;
        }
        .btn-update:hover {
            background: #138496;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Edit Brands</h1>
        <form action="" method="post">
            <div class="mb-4">
                <label for="brand_title" class="form-label">Brand Title</label>
                <input type="text" name="brand_title" id="brand_title" class="form-control" required 
                value='<?php echo $brand_title; ?>'>
            </div>
            <input type="submit" value="Update Brand" class="btn btn-update" name="edit_brand">
        </form>
    </div>

</body>
</html>
