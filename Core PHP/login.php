<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
   
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT user_id, name, password, role_id FROM users WHERE email = '$email'";

    $result = mysqli_query($conn, $sql);

    $user = mysqli_fetch_array($result);

    if($user && password_verify($password ,  $user['password']))
    {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role_id'] = $user['role_id'];

        if($user['role_id'] == 1)
        {
          header("Location: admin_dashboard.php");
        }
        else if($user["role_id"] == 2)
        {
          header("Location: user_dashboard.php");
        }
        else if($user["role_id"] == 3)
        {
          header("Location: faculty_dashboard.php");
        }
      
    }
 

}

?>







<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


<div class="container mt-5">
        <h3>Log In</h3>
        <form action="#" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Log In</button>
        </form>
    </div>
