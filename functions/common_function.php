<?php

// including connect file


// getting products
function getproducts(){

    global $con;

    // condition to check isset or not
    if(!isset($_GET['category'])){
        if(!isset($_GET['brand'])){

    
    $select_query = "SELECT * FROM `products` order by rand() LIMIT 0,9 "; 
    $result_query = mysqli_query($con, $select_query);
    
    while( $row = mysqli_fetch_assoc($result_query)){
      $product_id=$row['product_id'];
      $product_title=$row['product_title'];
      $product_description=$row['product_description'];
      $product_image1=$row['product_image1'];
      $product_price=$row['product_price'];
      $category_id=$row['category_id'];
      $brand_id=$row['brand_id'];
      echo '<div class="col-md-4 mb-2">
      <div class="card">
        <img src="./admin_area/product_images/' . $product_image1 . '" class="card-img-top" alt="' . $product_title . '">
        <div class="card-body">
          <h5 class="card-title">' . $product_title . '</h5>
          <p class="card-text">' . $product_description . '</p>
          <p class="card-text">Price:  '. $product_price .' /-</p>
          <a href="index.php?add_to_cart=' . $product_id . '" class="btn btn-info">Add to cart</a>
           <a href="product_details.php?product_id=' . $product_id . '" class="btn btn-secondary">View More</a>
        </div>
      </div>
    </div>';

    }
}
}
}


// getting all products
function get_all_products(){
    global $con;

    // condition to check isset or not
    if(!isset($_GET['category'])){
        if(!isset($_GET['brand'])){

    
    $select_query = "SELECT * FROM `products` order by rand() "; 
    $result_query = mysqli_query($con, $select_query);
    
    while( $row = mysqli_fetch_assoc($result_query)){
      $product_id=$row['product_id'];
      $product_title=$row['product_title'];
      $product_description=$row['product_description'];
      $product_image1=$row['product_image1'];
      $product_price=$row['product_price'];
      $category_id=$row['category_id'];
      $brand_id=$row['brand_id'];
      echo '<div class="col-md-4 mb-2">
      <div class="card">
        <img src="./admin_area/product_images/' . $product_image1 . '" class="card-img-top" alt="' . $product_title . '">
        <div class="card-body">
          <h5 class="card-title">' . $product_title . '</h5>
          <p class="card-text">' . $product_description . '</p>
           <p class="card-text">Price:  '. $product_price .' /-</p>
          <a href="index.php?add_to_cart=' . $product_id . '" class="btn btn-info">Add to cart</a>
         <a href="product_details.php?product_id=' . $product_id . '" class="btn btn-secondary">View More</a>
        </div>
      </div>
    </div>';

    }
}
}
}






// getting unique categories

function get_unique_categories(){

    global $con;

    // condition to check isset or not
    if(isset($_GET['category'])){
       $category_id=$_GET['category'];

    
    $select_query = "SELECT * FROM `products` where category_id=$category_id"; 
    $result_query = mysqli_query($con, $select_query);
    $num_of_rows=mysqli_num_rows($result_query);
    if($num_of_rows==0){
        echo"<h2 class='text-center text-danger'>No stock for this category</h2>";
    }
    
    while( $row = mysqli_fetch_assoc($result_query)){
      $product_id=$row['product_id'];
      $product_title=$row['product_title'];
      $product_description=$row['product_description'];
      $product_image1=$row['product_image1'];
      $product_price=$row['product_price'];
      $category_id=$row['category_id'];
      $brand_id=$row['brand_id'];
      echo '<div class="col-md-4 mb-2">
      <div class="card">
        <img src="./admin_area/product_images/' . $product_image1 . '" class="card-img-top" alt="' . $product_title . '">
        <div class="card-body">
          <h5 class="card-title">' . $product_title . '</h5>
          <p class="card-text">' . $product_description . '</p>
           <p class="card-text">Price:  '. $product_price .' /-</p>
          <a href="index.php?add_to_cart=' . $product_id . '" class="btn btn-info">Add to cart</a>
          <a href="product_details.php?product_id=' . $product_id . '" class="btn btn-secondary">View More</a>
        </div>
      </div>
    </div>';

    }
}
}


// Getting unique brands
// Function to get products from a specific brand
function get_unique_brands() {
  global $con;

  // Check if 'brand' is set in GET request
  if (isset($_GET['brand'])) {
      $brand_id = intval($_GET['brand']); // Convert brand_id to integer

      

      // Use a prepared statement for security
      $select_query = "SELECT * FROM `products` WHERE brand_id = ?";
      $stmt = mysqli_prepare($con, $select_query);
      mysqli_stmt_bind_param($stmt, "i", $brand_id);
      mysqli_stmt_execute($stmt);
      $result_query = mysqli_stmt_get_result($stmt);

      if (!$result_query) {
          die("Query failed: " . mysqli_error($con)); // Debugging aid
      }

      // Check if products exist under the selected brand
      $num_of_rows = mysqli_num_rows($result_query);
      if ($num_of_rows == 0) {
          echo "<h2 class='text-center text-danger'>This brand is not available for service</h2>";
          return; // Stop execution if no products are found
      }

      // Display products under the selected brand
      while ($row = mysqli_fetch_assoc($result_query)) {
          $product_id = $row['product_id'];
          $product_title = $row['product_title'];
          $product_description = $row['product_description'];
          $product_image1 = $row['product_image1'];
          $product_price = $row['product_price'];

          echo '<div class="col-md-4 mb-2">
              <div class="card">
                  <img src="./admin_area/product_images/' . htmlspecialchars($product_image1) . '" class="card-img-top" alt="' . htmlspecialchars($product_title) . '">
                  <div class="card-body">
                      <h5 class="card-title">' . htmlspecialchars($product_title) . '</h5>
                      <p class="card-text">' . htmlspecialchars($product_description) . '</p>
                      <p class="card-text">Price:  ' . htmlspecialchars($product_price) . ' /-</p>
                      <a href="index.php?add_to_cart=' . $product_id . '" class="btn btn-info">Add to cart</a>
                      <a href="product_details.php?product_id=' . $product_id . '" class="btn btn-secondary">View More</a>
                  </div>
              </div>
          </div>';
      }
  }
}







// diplaying brands in sidenav
function getbrands() {
  global $con;    

  $select_brands = "SELECT * FROM `brands`"; // Corrected table name quotes
  $result_brands = mysqli_query($con, $select_brands);

  while ($row_data = mysqli_fetch_assoc($result_brands)) {
      $brand_title = htmlspecialchars($row_data['brand_title']); // Sanitize output
      $brand_id = intval($row_data['brand_id']); // Ensure brand_id is an integer

      echo "<li class='nav-item'>
              <a href='index.php?brand=$brand_id' class='nav-link text-light'>$brand_title</a>
            </li>";
  }
}




// diplaying categories in sidenav

function getcategories(){
    global $con;
    $select_categories = "SELECT * FROM `categories`"; // Corrected the table name quotes
    $result_categories = mysqli_query($con, $select_categories);
   
       while($row_data=mysqli_fetch_assoc($result_categories)){
         $category_title=$row_data['category_title'];
         $category_id=$row_data['category_id'];
         echo "<li class='nav-item'>
         <a href='index.php?category=$category_id' class='nav-link text-light'>$category_title</a>
       </li>";
       }

}

// searching products
function search_product(){
    global $con;

    // condition to check isset or not
    
    if(isset($_GET['search_data_product'])){
        $search_data_value=$_GET['search_data'];

    
    $search_query = "SELECT * FROM `products` where product_keywords like '%$search_data_value%'  "; 
    $result_query = mysqli_query($con, $search_query);

    $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows == 0) {
            echo "<h2 class='text-center text-danger'>No result match. No product found on this category</h2>";
            return; // Stop execution if no products are found
        }

    
    while( $row = mysqli_fetch_assoc($result_query)){
      $product_id=$row['product_id'];
      $product_title=$row['product_title'];
      $product_description=$row['product_description'];
      $product_image1=$row['product_image1'];
      $product_price=$row['product_price'];
      $category_id=$row['category_id'];
      $brand_id=$row['brand_id'];
      echo '<div class="col-md-4 mb-2">
      <div class="card">
        <img src="./admin_area/product_images/' . $product_image1 . '" class="card-img-top" alt="' . $product_title . '">
        <div class="card-body">
          <h5 class="card-title">' . $product_title . '</h5>
          <p class="card-text">' . $product_description . '</p>
           <p class="card-text">Price:  '. $product_price .' /-</p>
          <a href="index.php?add_to_cart=' . $product_id . '" class="btn btn-info">Add to cart</a>
           <a href="product_details.php?product_id=' . $product_id . '" class="btn btn-secondary">View More</a>
        </div>
      </div>
    </div>';

    }
}
}


// view details function
function view_details(){

  global $con;

    // condition to check isset or not
    if(isset($_GET['product_id'])){
    if(!isset($_GET['category'])){
        if(!isset($_GET['brand'])){
          $product_id=$_GET['product_id'];

    
    $select_query = "SELECT * FROM `products` where product_id=$product_id "; 
    $result_query = mysqli_query($con, $select_query);
    
    while( $row = mysqli_fetch_assoc($result_query)){
      $product_id=$row['product_id'];
      $product_title=$row['product_title'];
      $product_description=$row['product_description'];
      $product_image1=$row['product_image1'];
      $product_image2=$row['product_image2'];
      $product_image3=$row['product_image3'];
      $product_price=$row['product_price'];
      $category_id=$row['category_id'];
      $brand_id=$row['brand_id'];
      echo '<div class="col-md-4 mb-2">
      <div class="card">
        <img src="./admin_area/product_images/' . $product_image1 . '" class="card-img-top" alt="' . $product_title . '">
        <div class="card-body">
          <h5 class="card-title">' . $product_title . '</h5>
          <p class="card-text">' . $product_description . '</p>
           <p class="card-text">Price:  '. $product_price .' /-</p>
          <a href="index.php?add_to_cart=' . $product_id . '" class="btn btn-info">Add to cart</a>
          <a href="index.php" class="btn btn-secondary">Go Home</a>

        </div>
      </div>
    </div>

    <div class="col-md-8">
        <!-- related images -->
        <div class="row">
            <div class="col-md-12">
                <h4 class="text-center text-info mb-5">Related products</h4>
            </div>

            <div class="col-md-6">
                <img src="./admin_area/product_images/' . $product_image2 . '" class="card-img-top" alt="' . $product_title . '">
            </div>

            <div class="col-md-6">
                <img src="./admin_area/product_images/' . $product_image3 . '" class="card-img-top" alt="' . $product_title . '">
            </div>
        </div>
    </div>';


    }
}
}

}
}


// get ip address function

function getUserIP() {
  // Check for shared internet/ISP IP
  if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      $ip = $_SERVER['HTTP_CLIENT_IP'];
  }
  // Check if IP is passed from a proxy
  elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }
  // Get the remote address (direct IP)
  else {
      $ip = $_SERVER['REMOTE_ADDR'];
  }
  
  return $ip;
}

// Example usage
// $user_ip = getUserIP();
// echo "User IP Address: " . $user_ip;

// cart function
function cart(){

  if(isset($_GET['add_to_cart'])){
    global $con;
    $user_ip = getUserIP();
    $get_product_id=$_GET['add_to_cart'];

    $select_query = "SELECT * FROM `cart_details` where ip_address='$user_ip' and product_id=$get_product_id";
    $result_query = mysqli_query($con, $select_query);

    $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows > 0) {
            echo "<script>alert('This item is already present inside the cart')</script>";
             echo"<script>window.open('index.php','_self')</script>";
        }else{
          $insert_query = "INSERT INTO `cart_details` (`product_id`, `ip_address`, `quantity`) 
                 VALUES ($get_product_id, '$user_ip', 0)";
           $result_query = mysqli_query($con, $insert_query);
           echo "<script>alert('Item is added to cart')</script>";
           echo"<script>window.open('index.php','_self')</script>";       

        }


  }

}

// function to get cart item numbers
function cart_item(){

  if(isset($_GET['add_to_cart'])){
    global $con;
    $user_ip = getUserIP();
    

    $select_query = "SELECT * FROM `cart_details` where ip_address='$user_ip' ";
    $result_query = mysqli_query($con, $select_query);
    
    

    $count_cart_items = mysqli_num_rows($result_query);
       
        }else{
          global $con;
          $user_ip = getUserIP();
          
      
          $select_query = "SELECT * FROM `cart_details` where ip_address='$user_ip' ";
          $result_query = mysqli_query($con, $select_query);
          
          
      
          $count_cart_items = mysqli_num_rows($result_query);
             
        }
        echo $count_cart_items;


  }

  //total price function
  function total_cart_price(){
    global $con;
    $user_ip = getUserIP();
    $total_price=0;
    $cart_query = "SELECT * FROM `cart_details` where ip_address='$user_ip' ";
    $result=mysqli_query($con,$cart_query);
    while($row=mysqli_fetch_array($result)){
      $product_id=$row['product_id'];
      $select_products= "SELECT * FROM `products` where product_id='$product_id' ";
      $result_products=mysqli_query($con,$select_products);
      while($row_product_price=mysqli_fetch_array($result_products)){
        $product_price=array($row_product_price['product_price']);
        $product_values=array_sum($product_price);
        $total_price+=$product_values;

      }  
  }
  echo $total_price;

  }

// Get user order details
function get_user_order_details() {
  global $con;

  if (!isset($_SESSION['username'])) {
      return;
  }

  $username = $_SESSION['username'];

  // Fetch user details
  $get_details = "SELECT user_id FROM user_table WHERE username = '$username'";
  $result_query = mysqli_query($con, $get_details);

  if ($row_query = mysqli_fetch_assoc($result_query)) {
      $user_id = $row_query['user_id'];

      // Ensure the function only runs when specific actions are not triggered
      if (!isset($_GET['edit_account']) && !isset($_GET['my_orders']) && !isset($_GET['delete_account'])) {
          
          // Fetch pending orders for the user
          $get_orders = "SELECT * FROM user_orders WHERE user_id = '$user_id' AND order_status = 'pending'";
          $result_orders_query = mysqli_query($con, $get_orders);
          $row_count = mysqli_num_rows($result_orders_query);

          // Display order details
          echo "<div class='order-status text-center mt-4'>";
          if ($row_count > 0) {
              echo "<h3 class='text-dark text-success'>You have <span class='text-success fw-bold'>$row_count</span> pending orders</h3>";
              echo "<p><a href='profile.php?my_orders' class='btn btn-primary mt-2'>View Order Details</a></p>";
          } else {
              echo "<h3 class='text-muted text-success'>You have no pending orders</h3>";
              echo "<p><a href='../index.php?my_orders' class='btn btn-outline-dark mt-2'>Explore Products</a></p>";
          }
          echo "</div>";
      }
  }
}





?>