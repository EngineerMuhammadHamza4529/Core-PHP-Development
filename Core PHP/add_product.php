<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_name = $_POST['p_name'];
    $p_price = $_POST['price'];
    $p_quantity = $_POST['qty'];
    $category_id = $_POST['category'];

    $filename = $_FILES['image']['name'];
    $filetype = $_FILES['image']['type'];
    $filesize = $_FILES['image']['size'];
    $file_temp = $_FILES['image']['tmp_name'];

    $upload_dir = "uploads/";

    if (!empty($filename)) 
    {
        if (move_uploaded_file($file_temp, $upload_dir . $filename)) {
            $sql = "INSERT INTO `products`(`name`, `price`, `quantity`, `image`, `category_id`) 
                    VALUES ('$p_name', '$p_price', '$p_quantity', '$filename', '$category_id')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Product Added Successfully!!');
                window.location.href = 'view_product.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } 
    } 
}


?>







<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


<h1>Add New product</h1>
<form action="#" method="post"  enctype="multipart/form-data">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Product Name</label>
    <input type="text" name="p_name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
   
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Product Price</label>
    <input type="text" name="price" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Product Quantity</label>
    <input type="text" name="qty" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Product Image</label>
    <input type="file" name="image" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category" class="form-select" required>
        <option value="">Select Categoreis</option>
        <?php
        $query = "SELECT * FROM categoies";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . $row['category_id'] . '">' . $row['name'] . '</option>';
        }
        ?>
      </select>
    </div>  
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-danger">Add Product</button>
</form>
