<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-3.7.1.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/2.2.2/datatables.js" type="text/javascript"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/datatables.dataTables.css">
    <style>
        body {
            text-align: center;
            place-items: center;
            font-family: Arial, sans-serif;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 80%;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
        }
        .btn {
            padding: 8px 15px;
            margin: 0 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-edit {
            background-color: #2196F3;
            color: white;
        }
        .btn-delete {
            background-color: #f44336;
            color: white;
        }
        .btn-add {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            margin: 10px;
            font-size: 16px;
            border-radius: 4px;
        }
        .btn-add a {
            color: white;
            text-decoration: none;
        }
        .btn-edit:hover {
            background-color: #0b7dda;
        }
        .btn-delete:hover {
            background-color: #da190b;
        }
        .btn-add:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h2>Product List</h2>
    
    <button class="btn-add"><a href="FormProduct.php"><i class="fa-solid fa-plus"></i> Create New Product</a></button>

    <br><br>
    
    <table border='1' cellpadding='10' cellspacing='0'>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Unit Price</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        
        <tbody>
        <?php
        include('db.php');
       
        $sql = "SELECT * FROM products WHERE is_deleted = 0";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['product_id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>$" . number_format($row['unit_price'], 2) . "</td>";
                echo "<td>" . $row['description'] . "</td>";
                echo "<td>
                    <a href='edit.php?id=" . $row['product_id'] . "' class='btn btn-edit'>Edit</a> 
                 <a href='delete.php?id=" . $row['product_id'] . "' class='btn btn-delete' onclick=\"return confirm('Are you ABSOLUTELY sure you want to remove this product?');\"><i class='fas fa-trash-alt'></i> Delete</a>
                </td>";
                echo "</tr>";
            } 
        } else {
            echo "<tr><td colspan='5' style='padding: 20px; color: #666;'>No Products found. Click 'Create New Product' to add one.</td></tr>";
        }
        
        $conn->close();
        ?>
        </tbody>
    </table>
</body>
<script type="text/javascript">
    $('#mytable').DataTable();
</script>
</html>