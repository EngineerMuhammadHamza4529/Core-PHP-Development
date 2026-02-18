<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $cat_name = $_POST['c_name'];
    $cat_description = $_POST['desc'];

    $sql = "INSERT INTO `categoies`( `name`, `description`) VALUES ('$cat_name','$$cat_description')";

    if(mysqli_query($conn , $sql))
    {
      echo "<script>alert('Category Added Successfully!!');
      window.location.href = 'view_category.php';</script>";
  
    }
    else{
        echo "Category Not Found!!";
    }


}

?>







<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


<h1>Add New category</h1>
<form action="#" method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Category Name</label>
    <input type="text" name="c_name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
   
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Category Description</label>
    <input type="text" name="desc" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-danger">Add Category</button>
</form>
