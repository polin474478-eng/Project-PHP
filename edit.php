<?php
include('db.php');


$product = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $unit_price = $_POST['unit_price'];
    $description = $_POST['description'];

    $sql = "UPDATE products SET 
            name='$name', 
            unit_price='$unit_price', 
            description='$description' 
            WHERE product_id=$id";

    if ($conn->query($sql) === TRUE) {

        header("Location: List-of-Product.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
        exit();
    }
} else if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE product_id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "Product not found!";
        echo "<br><a href='List-of-Product.php'>Back to List</a>";
        exit();
    }
} else {
    header("Location: List-of-Product.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f5f5f5;
        }

        .container {
            background: white;
            padding: 20px;
            width: 500px;
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #555;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input:focus,
        textarea:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        button {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            flex: 1;
            font-size: 16px;
        }

        button:hover {
            background: #45a049;
        }

        .cancel {
            background: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            flex: 1;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            font-size: 16px;
        }

        .cancel:hover {
            background: #da190b;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2> Edit Product #<?php echo $product['product_id']; ?></h2>

        <form method="POST">

            <input type="hidden" name="id" value="<?php echo $product['product_id']; ?>">

            <label> Product Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

            <label> Price ($):</label>
            <input type="number" step="0.01" name="unit_price" value="<?php echo $product['unit_price']; ?>" required>

            <label> Description:</label>
            <textarea name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>

            <div class="button-group">
                <button type="submit">
                    Update Product
                </button>
                <a href="List-of-Product.php" class="cancel">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</body>

</html>