
<?php
include 'db.php';

if (isset($_GET['product_id']))
{
   $product_id = $_GET['product_id'];

    $sql = "DELETE FROM `products` where product_id = $product_id";

    if(mysqli_query($conn , $sql))
    {
        echo "<script>alert('Product deleted Successfully!!');
      window.location.href = 'view_product.php';</script>";
    }
    else{
        echo "product Not Found!!";
    }


}

?>