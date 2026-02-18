<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role_id = 2;

   

    $hashpassword = password_hash($password , PASSWORD_BCRYPT);

    $filename = $_FILES['image']['name'];
    $filetype = $_FILES['image']['type'];
    $filesize = $_FILES['image']['size'];
    $file_temp = $_FILES['image']['tmp_name'];

    $upload_dir = "uploads/";

    
    if (!empty($filename)) 
    {
        if (move_uploaded_file($file_temp, $upload_dir . $filename))
         {
            $sql = "INSERT INTO `users`( `name`, `email`, `password`, `image` , `role_id`)
             VALUES ('$name','$email','$hashpassword','$filename' , '$role_id')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('register Successfully!!');
                window.location.href = 'login.php';</script>";
            } 
            else
             {
                echo "Error: " . mysqli_error($conn);
            }
        } 
    } 
}

?>







<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


<h1>Register</h1>
<form action="#" method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name</label>
    <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
   
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Email</label>
    <input type="email" name="email" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label"> Image</label>
    <input type="file" name="image" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-danger">Register</button>
</form>
