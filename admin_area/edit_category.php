<?php
if(isset($_GET['edit_category'])){
    $edit_category=$_GET['edit_category'];
    
    $get_categories="SELECT * FROM categories WHERE category_id=$edit_category";
    $result=mysqli_query($con,$get_categories);
    $row=mysqli_fetch_assoc($result);
    $category_title=$row['category_title'];
    
}

if(isset($_POST['edit_cat'])){
    $cat_title=$_POST['category_title'];
    
    $update_query="UPDATE categories SET category_title='$cat_title' WHERE category_id=$edit_category";
    $result_cat=mysqli_query($con,$update_query);
    if($result_cat){
        echo "<script>alert('Category has been updated successfully')</script>";
        echo "<script>window.open('./index.php?view_categories','_self')</script>";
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
        <h1>Edit Category</h1>
        <form action="" method="post">
            <div class="mb-4">
                <label for="category_title" class="form-label">Category Title</label>
                <input type="text" name="category_title" id="category_title" class="form-control" required 
                value='<?php echo $category_title; ?>'>
            </div>
            <input type="submit" value="Update Category" class="btn btn-update" name="edit_cat">
        </form>
    </div>

</body>
</html>
