<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Table</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            transition: all 0.3s ease-in-out;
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
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: bold;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
            border: none;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }

        /* Custom Modal Styling */
        .modal-backdrop {
            background: rgba(0, 0, 0, 0.4) !important;
            backdrop-filter: blur(5px);
        }
        .modal-content {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
            border: none;
            color: #fff;
            padding: 20px;
        }
        .modal-body h4 {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            color: #f8f9fa;
        }
        .modal-footer {
            justify-content: center;
            border-top: none;
            padding-bottom: 15px;
        }
        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.3);
            color: #f8f9fa;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
            font-weight: bold;
        }
        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.5);
            color: #000;
        }
        .btn-danger {
            background: #ff3b3b;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
            font-weight: bold;
        }
        .btn-danger:hover {
            background: #e62e2e;
        }
        
    </style>
</head>
<body>

    <div class="table-container">
        <h3>All Brands</h3>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Slno</th>
                    <th>Brand Title</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>

            <?php
$select_brand = "SELECT * FROM brands"; // Corrected query
$result = mysqli_query($con, $select_brand);

if (!$result) {
    die("Query Failed: " . mysqli_error($con)); // Debugging statement
}

$number = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $brand_id = $row['brand_id'];
    $brand_title = $row['brand_title'];
    $number++;
?>
<tr>
    <td><?php echo $number; ?></td>
    <td><?php echo $brand_title; ?></td>
    <td>
        <a href='index.php?edit_brands=<?php echo $brand_id ?>' class='btn btn-warning btn-sm btn-edit'>
            <i class='fas fa-edit'></i> Edit
        </a>
    </td>
    <td>
    <a href="#" class="btn btn-danger btn-sm btn-delete" data-bs-toggle="modal" data-bs-target="#exampleModal" 
   data-id="<?php echo $brand_id; ?>">
    <i class='fas fa-trash-alt'></i> Delete
</a>

    </td>
</tr>
<?php
}
?>

            </tbody>
        </table>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <h4>⚠ Are you sure you want to delete this?</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <!-- Yes Button (Dynamically Updated with Brand ID) -->
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Yes</a>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript to Dynamically Set Delete URL -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Select all delete buttons
    let deleteButtons = document.querySelectorAll(".btn-delete");
    let confirmDeleteBtn = document.getElementById("confirmDeleteBtn");

    deleteButtons.forEach(button => {
      button.addEventListener("click", function() {
        let brandId = this.getAttribute("data-id");
        confirmDeleteBtn.href = "index.php?delete_brands=" + brandId; // Set dynamic delete link
      });
    });
  });
</script>

    </div><
</body>
</html>
