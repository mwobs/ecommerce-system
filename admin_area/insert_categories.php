<?php
include('../includes/connect.php');


if(isset($_POST['insert_cat'])){  
  $category_title = $_POST['cat_title']; // Use 'cat_title', not 'insert_cat'

  // Prevent SQL injection
  $category_title = mysqli_real_escape_string($con, $category_title);

  // Select data from database
  $select_query = "SELECT * FROM categories WHERE category_title='$category_title'";
  $result_select = mysqli_query($con, $select_query);
  $number = mysqli_num_rows($result_select);

  if($number > 0){
    echo "<script>alert('This category is already in the database')</script>";
  } else {
    // Insert query
    $insert_query = "INSERT INTO categories (category_title) VALUES ('$category_title')";
    $result = mysqli_query($con, $insert_query);

    if($result){
      echo "<script>alert('Category has been inserted successfully')</script>";
    } else {
      echo "<script>alert('Error: " . mysqli_error($con) . "')</script>";
    }
  }
}
?>



<form action="" method="post" class="mb-4 p-4 bg-light shadow rounded" style="max-width: 400px; margin: auto;">
  <h4 class="text-center text-info mb-3">Insert Category</h4>

  <div class="input-group mb-3">
    <span class="input-group-text bg-info text-white border-0">
      <i class="fa-solid fa-receipt"></i>
    </span>
    <input type="text" class="form-control border-0 shadow-sm" name="cat_title" placeholder="Insert categories" aria-label="Categories">
  </div>

  <div class="text-center">
    <input type="submit" class="btn btn-info text-white px-4 py-2 shadow" name="insert_cat" value="Insert Category" 
      style="border-radius: 25px; transition: 0.3s;">
  </div>
</form>

<style>
  input:focus, .form-control:focus {
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
    border-color: rgba(0, 123, 255, 0.5);
  }

  .btn-info:hover {
    background-color: #17a2b8;
    transform: scale(1.05);
  }
</style>
