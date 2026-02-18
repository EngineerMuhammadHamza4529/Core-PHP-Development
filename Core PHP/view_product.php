<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<div class="container mt-4">
  <a class="btn btn-danger mb-3" href="add_product.php">ADD New Product</a>
  <h2>Product List</h2>
  
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Product Name</th>
        <th scope="col">Price</th>
        <th scope="col">Quantity</th>
        <th scope="col">Product Image</th>
 
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
        include("db.php");

        $sql = "SELECT 
                  p.product_id,
                  p.name ,
                  p.price,
                  p.quantity,
                  p.image,
                  c.name 
                FROM 
                  products p
                JOIN 
                  categoies c ON p.category_id = c.category_id";

        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
      ?>
        <tr>
          <th scope="row"><?php echo $row['product_id']; ?></th>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['price']; ?></td>
          <td><?php echo $row['quantity']; ?>
      
       
          <td><img src="uploads/<?php echo $row['image']; ?>" style="width:60px; height:auto;"></td>
          </td>
          <td>
            <a href="edit_product.php?product_id=<?php echo $row['product_id']; ?>" class="btn btn-dark btn-sm">Edit</a>
            <a href="delete_product.php?product_id=<?php echo $row['product_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php
          }
        }
      ?>
    </tbody>
  </table>
</div>
