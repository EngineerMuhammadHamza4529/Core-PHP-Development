<?php
include("db.php");
if(isset($_GET['category_id']))
{
    $category_id = $_GET['category_id'];

    $sql = "Select * from categoies where category_id = $category_id";

    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
    } else {
        echo "Category ID not found.";
        exit; 
    }
    

}

if(isset($_POST['category_id']))
{
    $category_id = $_POST['category_id'];
    $cat_name = $_POST['c_name'];
    $cat_description = $_POST['desc'];

    $sql_update = "UPDATE `categoies` SET `name`='$cat_name',`description`='$$cat_description' WHERE category_id = $category_id";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Category Updated Successfully!!');
        window.location.href = 'view_category.php';</script>";
    } else {
        echo "Category update failed.";
    }


}

?>

















<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">




<h1>Edit category</h1>
<form action="#" method="post">
<input type="hidden" name="category_id" value="<?php echo $category_id; ?>" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Category Name</label>
    <input type="text" name="c_name" value="<?php echo $row['name']  ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
   
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Category Description</label>
    <input type="text" name="desc" value="<?php echo $row['description']  ?>" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-dark">Update Category</button>
  <a class="btn btn-danger" href="view_category.php">Cancel</a>
</form>