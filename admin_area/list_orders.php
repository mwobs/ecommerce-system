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

   <h3>All Orders</h3>
   <table class="table table-bordered mt-5">
    <thead>
    <?php
    

    $get_orders = "SELECT * FROM user_orders";
    $result = mysqli_query($con, $get_orders);
    $row_count = mysqli_num_rows($result);

    echo '<tr>
            <th>Sl No</th>
            <th>Due Amount</th>
            <th>Invoice Number</th>
            <th>Total Products</th>
            <th>Order Date</th>
            <th>Status</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>';

    if ($row_count == 0) {
        echo "<h2 class='text-danger text-center mt-5'>No orders yet</h2>";
    } else {
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $order_id = $row_data['order_id'];
            $amount_due = $row_data['amount_due'];
            $invoice_number = $row_data['invoice_number'];
            $total_products = $row_data['total_products'];
            $order_date = $row_data['order_date'];
            $order_status = $row_data['order_status'];
            $number++;

            // Determine status class
            $status_class = "status-pending"; 
            if ($order_status == "Completed") {
                $status_class = "status-completed";
            } elseif ($order_status == "Canceled") {
                $status_class = "status-canceled";
            }

            echo " <tr>
                <td>$number</td>
                <td>$amount_due</td>
                <td>$invoice_number</td>
                <td>$total_products</td>
                <td>$order_date</td>
                <td><span class='$status_class'>$order_status</span></td>
                <td><a href='index.php?delete_orders=".$order_id."' 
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
