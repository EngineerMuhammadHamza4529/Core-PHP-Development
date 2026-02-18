


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


<a class="btn btn-danger" href="add_category.php">ADD New category</a>
<table class="table">
  <thead>
    <h2>Category List</h2>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Category Name</th>
      <th scope="col">Category Description</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <?php
include("db.php");
$sql = "SELECT * FROM categoies";

$result = mysqli_query($conn, $sql);
  if(mysqli_num_rows($result) > 0) 
  {

    while($row = mysqli_fetch_assoc($result)) 
    {
?>

      <tr>
      <th scope="row"><?php echo $row['category_id']   ?></th>
      <td><?php echo $row['name']   ?></td>
      <td><?php echo $row['description']   ?></td>
      <td>
      <a href="edit_cat.php?  category_id=<?php echo $row['category_id'];  ?>" class="btn btn-dark">Edit</a>
      <a href="delete_cat.php?  category_id=<?php echo $row['category_id'];  ?>" class="btn btn-danger">Delete</a>
      </td>
    </tr>
   
    <?php
    }   
  }
    ?>


  <tbody>
 

 
  </tbody>
</table>