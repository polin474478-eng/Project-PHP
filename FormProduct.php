<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $unit_price = $_POST['unit_price'] ?? 0;
    $description = $_POST['description'];

    
    $sql = "INSERT INTO products (name, unit_price, description, is_deleted, created_at, updated_at)
            VALUES ('$name', '$unit_price', '$description', 0, NOW(), NOW())";

    if ($conn->query($sql) === TRUE) {
        header("Location: List-of-Product.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Add Product</title>
    <style>
        body {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            text-align: center;
            font-family: Arial, sans-serif;
            background-color: #f8bbd0;
           
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 600px;
            height: auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .btn-view {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .btn-view:hover {
            background-color: #45a049;
        }

        .btn-view a {
            color: white;
            text-decoration: none;
        }

        .btn-view i {
            margin-right: 5px;
        }

        .form-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
            outline: none;
        }

        .btn-save {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s;
        }

        .btn-save:hover {
            background-color: #45a049;
        }

        .btn-save i {
            margin-right: 5px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2><i class="fas fa-plus-circle text-success"></i> Add New Product</h2>

        <button class="btn-view">
            <a href="List-of-Product.php">
                <i class="fas fa-list"></i> View Product List
            </a>
        </button>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-tag"></i> Product Name:
                </label>
                <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-dollar-sign"></i> Price:
                </label>
                <input type="number" step="0.01" name="unit_price" class="form-control" placeholder="Enter price" required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-align-left"></i> Description:
                </label>
                <textarea name="description" class="form-control" placeholder="Enter product description" required></textarea>
            </div>

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Save Product
            </button>
        </form>
    </div>
</body>

</html>