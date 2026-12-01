<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Table</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        h3 {
            text-align: center;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 20px;
        }
        table {
            border-radius: 10px;
            overflow: hidden;
        }
        thead {
            background: #17a2b8 !important;
            color: white;
        }
        tbody {
            background: #6c757d !important;
            color: white;
        }
        th, td {
            text-align: center;
            vertical-align: middle;
            padding: 15px;
        }
        td a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <div class="table-container">
        <h3>All Categories</h3>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Slno</th>
                    <th>Category Title</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>

            <<?php
$select_cat = "SELECT * FROM categories"; // Corrected query
$result = mysqli_query($con, $select_cat);

if (!$result) {
    die("Query Failed: " . mysqli_error($con)); // Debugging statement
}

$number = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $category_id = $row['category_id'];
    $category_title = $row['category_title'];
    $number++;
?>
<tr>
    <td><?php echo $number; ?></td>
    <td><?php echo $category_title; ?></td>
    <td>
        <a href='index.php?edit_category=<?php echo $category_id ?>' class='btn btn-warning btn-sm'>
            <i class='fas fa-edit'></i> Edit
        </a>
    </td>
    <td>
        <a href='index.php?delete_category=<?php echo $category_id ?>' class='btn btn-danger btn-sm'>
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

</body>
</html>
