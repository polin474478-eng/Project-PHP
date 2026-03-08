<?php
    
    include('db.php');
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sql = "UPDATE products SET is_deleted = 1 WHERE product_id =$id";

        if($conn->query($sql) === TRUE){
            echo "<br> Product deleted successfully";
        }else{
            echo "Error" .$sql. "<br>" .$conn->error;
        }
    }
?>