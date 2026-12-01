<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
       body {
           font-family: Arial, sans-serif;
           background: #f8f9fa; /* Light background */
           color: #212529;
           text-align: center;
       }
       h3 {
           font-size: 28px;
           font-weight: bold;
           margin: 20px;
           color: #17a2b8;
       }
       table {
           width: 90%;
           margin: auto;
           border-collapse: collapse;
           box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
           border-radius: 12px;
           overflow: hidden;
           background: white;
       }
       thead {
           background: #17a2b8;
           color: white;
           font-size: 18px;
       }
       tbody {
           font-size: 16px;
           color: #212529;
       }
       th, td {
           text-align: center;
           vertical-align: middle;
           padding: 15px;
           border: 1px solid #ddd;
       }
       tbody tr:nth-child(even) {
           background: #f1f1f1;
       }
       tbody tr:hover {
           background: #e2e6ea;
           transition: 0.3s ease-in-out;
       }
       .btn-delete {
           background: #ff3b3b;
           color: white;
           padding: 10px 15px;
           border-radius: 6px;
           text-decoration: none;
           font-weight: bold;
           transition: 0.3s ease-in-out;
       }
       .btn-delete:hover {
           background: #e62e2e;
       }
       .status-pending {
           background: #ffc107;
           color: black;
           padding: 8px 12px;
           border-radius: 6px;
           font-weight: bold;
       }
       .status-completed {
           background: #28a745;
           color: white;
           padding: 8px 12px;
           border-radius: 6px;
           font-weight: bold;
       }
       .status-canceled {
           background: #dc3545;
           color: white;
           padding: 8px 12px;
           border-radius: 6px;
           font-weight: bold;
       }
    </style>
</head>
<body>

   <h3>All Payments</h3>
   <table class="table table-bordered mt-5">
    <thead>
    <?php
    

    $get_payments = "SELECT * FROM user_payments";
    $result = mysqli_query($con, $get_payments);
    $row_count = mysqli_num_rows($result);

    echo '<tr>
            <th>Sl No</th>
            <th>Invoice Number</th>
            <th>Amount</th>
            <th>Payment mode</th>
            <th>Order date</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>';

    if ($row_count == 0) {
        echo "<h2 class='text-danger text-center mt-5'>No Payments Received yet</h2>";
    } else {
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $order_id = $row_data['order_id'];
            $payment_id = $row_data['payment_id'];
            $amount = $row_data['amount'];
            $invoice_number = $row_data['invoice_number'];
            $payment_mode = $row_data['payment_mode'];
            $date = $row_data['date'];
            
            $number++;
        
            echo " <tr>
                <td>$number</td>
                <td>$invoice_number</td>
                <td>$amount</td>
                <td>$payment_mode</td>
                <td>$date</td>
                <td><a href='index.php?delete_payments=".$payment_id."' 
                class='btn-delete' onclick=\"return confirm('Are you sure you want to delete this order?');\">
                <i class='fas fa-trash-alt'></i> Delete</a></td>
            </tr>";
        }
    }
        
    
    ?>
    </tbody>
   </table>

</body>
</html>
