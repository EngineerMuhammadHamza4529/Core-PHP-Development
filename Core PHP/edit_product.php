<?php
include("db.php");
if(isset($_GET['product_id']))
{
    $product_id = $_GET['product_id'];

    $sql = "Select * from products where product_id = $product_id";

    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
    } else {
        echo "product ID not found.";
        exit; 
    }
    

}

if(isset($_POST['product_id']))
{
    $product_id = $_POST['product_id'];
    $p_name = $_POST['p_name'];
    $p_price = $_POST['price'];
    $p_qty = $_POST['qty'];

    $sql_update = "UPDATE `products` SET `name`='$p_name',`price`='$p_price' , `quantity`='$p_qty' WHERE product_id = $product_id";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('product Updated Successfully!!');
        window.location.href = 'view_product.php';</script>";
    } else {
        echo "product update failed.";
    }


}

?>















<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


<h1>Add New product</h1>
<form action="#" method="post">
<input type="hidden" name="product_id" value="<?php echo $product_id; ?>" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Product Name</label>
    <input type="text" name="p_name" value="<?php echo $row['name']; ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
   
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Product Price</label>
    <input type="text" name="price" value="<?php echo $row['price']; ?>" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Product Quantity</label>
    <input type="text" name="qty" value="<?php echo $row['quantity']; ?>" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-danger">Update Product</button>
</form>
