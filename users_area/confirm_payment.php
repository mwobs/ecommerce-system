<?php
include('../includes/connect.php');
session_start();
if(isset($_GET['order_id'])){
    $order_id=$_GET['order_id'];
    //echo $order_id;
    $select_data= "SELECT * FROM user_orders WHERE order_id='$order_id'";
    $result=mysqli_query($con, $select_data);
    $row_fetch=mysqli_fetch_assoc($result);
    $invoice_number=$row_fetch['invoice_number'];
    $amount_due=$row_fetch['amount_due'];
}
if(isset($_POST['confirm_payment'])){
    $invoice_number=$_POST['invoice_number'];
    $amount=$_POST['amount'];
    $payment_mode=$_POST['payment_mode'];
    $insert_query = "INSERT INTO user_payments (order_id, invoice_number, amount, payment_mode) 
                 VALUES ('$order_id', '$invoice_number', '$amount', '$payment_mode')";
    $result=mysqli_query($con,$insert_query);
    if($result){
        echo "<h3 class='text-center text-light'>Successfully completed the payment</h3>";
        echo "<script>window.open('profile.php?my_orders','_self')</script>";
    } 
    $update_orders = "UPDATE user_orders SET order_status = 'Complete' WHERE order_id = $order_id";
    $result_orders=mysqli_query($con,$update_orders);       
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <!-- bootstrap  CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #343a40; /* Dark Grey */
        }

        .payment-container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        h1 {
            font-size: 26px;
            font-weight: bold;
            color: #17a2b8; /* Bootstrap info color */
        }

        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: #17a2b8; /* Light blue */
        }

        .btn-custom {
            background-color: #17a2b8; /* Info color */
            color: white;
            font-weight: bold;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #138496; /* Darker blue */
        }

        label {
            font-weight: bold;
            color: #343a40; /* Dark grey */
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="payment-container">
            <h1 class="text-center mb-4">Confirm Payment</h1>
            <form action="" method="post">
                <div class="mb-3">
                    <label>Invoice Number</label>
                    <input type="text" class="form-control" name="invoice_number" 
                    value="<?php echo $invoice_number; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label>Amount</label>
                    <input type="text" class="form-control" name="amount" 
                    value="<?php echo $amount_due; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label>Payment Mode</label>
                    <select name="payment_mode" class="form-select">
                        <option>Select Payment Mode</option>
                        
                        <option>Cash on Delivery</option>
                        <option>Pay Offline</option>
                    </select>
                </div>

                <div class="text-center">
                    <input type="submit" class="btn btn-custom py-2 px-4" value="Confirm" name="confirm_payment">
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>