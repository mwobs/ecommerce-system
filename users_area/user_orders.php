
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Table Styling */
        table {
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background-color: #17a2b8 !important; /* Bootstrap info color */
            color: white;
        }

        tbody {
            background-color: #343a40; /* Bootstrap secondary color */
            color: white;
        }

        th, td {
            text-align: center;
            padding: 12px;
        }

        tbody tr:hover {
            background-color: #495057; /* Darker shade on hover */
            transition: 0.3s;
        }

        .table-container {
            max-width: 90%;
            margin: auto;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }
    </style>

</head>

<?php
$username=$_SESSION['username'];
$get_user = "SELECT * FROM user_table WHERE username='$username'";
$result=mysqli_query($con,$get_user);
$row_fetch=mysqli_fetch_assoc($result);
$user_id=$row_fetch['user_id'];

?>
<body>
    <div class="container mt-5">
        <h3 class="text-success text-center">All My Orders</h3>
        <div class="table-container">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>Amount Due</th>
                        <th>Total Products</th>
                        <th>Invoice Number</th>
                        <th>Date</th>
                        <th>Complete/Incomplete</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
$get_order_details = "SELECT * FROM user_orders WHERE user_id='$user_id'";
$result_orders = mysqli_query($con, $get_order_details);
$number = 1;

while ($row_orders = mysqli_fetch_assoc($result_orders)) {
    $order_id = $row_orders['order_id'];
    $amount_due = $row_orders['amount_due'];
    $total_products = $row_orders['total_products'];
    $invoice_number = $row_orders['invoice_number'];
    $order_status = $row_orders['order_status'];
    $order_date = $row_orders['order_date'];

    // Convert order status
    $display_status = ($order_status == 'Pending') ? 'Incomplete' : 'Complete';

    echo "<tr>
        <td>$number</td>
        <td>$amount_due</td>
        <td>$total_products</td>
        <td>$invoice_number</td>
        <td>$order_date</td>
        <td><span class='badge bg-success'>$display_status</span></td>";

    if ($display_status == 'Complete') {
        echo "<td><span class='badge bg-primary p-2 text-white'>Paid</span></td>";
    } else {
        echo "<td>
                <button class='btn btn-warning btn-sm'>
                    <a href='confirm_payment.php?order_id=$order_id' class='text-decoration-none text-dark'>Confirm</a>
                </button>
            </td>";
    }

    echo "</tr>"; // Closing table row
    $number++;
}
?>

                    
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>