<?php
include("../includes/connect.php");
include("../functions/commonfunction.php");
@session_start();



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Registration</title>
  <style>
    body{
      overflow-x:hidden;
    }

    .image-fluid{
      width:100%;
    
    }
  </style>

   <!--link bootstrap--> 

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

<!--font Awesome--> 

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
  
<div class="container-fluid m-3">
  <h2 class="text-center mb-3">Admin Registration</h2>
  <div class="row d-flex justify-content-center">
    <div class="col-lg-6 col-xl-5">
      <img src="../images/www.jpg" alt='Admin Registration' class="image-fluid"> 
    </div>

    <div class="col-lg-6 col-xl-4">
      <form action="" method="post">
        <div class="form-outlined mb-4">
          <lable for="username" class="form-label">Username</lable>
          <input type="text" id="username" name="username" placeholder="Enter your username" required="required" class="form-control">
         </div>
        
         <div class="form-outlined mb-4">
          <lable for="password" class="form-label">Password</lable>
          <input type="password" id="password" name="password" placeholder="Enter your password" required="required" class="form-control">
         </div>
         
         <div>
          <input type="submit" class="bg-info py-2 px-3 border-0" name="admin_login" value="login">
          <p class="small fw-bold mt-2 pt-1">Don't you have an account?<a href="admin_registeration.php" class="link-danger">Register</a></p>
         </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>

<?php

if(isset($_POST['admin_login'])){
  $admin_name=$_POST['username'];
  $admin_password=$_POST['password'];
  
  $select_query="Select *from `admin_table` where admin_name='$admin_name'";
  $result=mysqli_query($con,$select_query);
  $row_count=mysqli_num_rows($result);
  $row_data=mysqli_fetch_assoc($result);


  if($row_count>0){
    $_SESSION['username']=$admin_name;
    if(password_verify($admin_password, $row_data['admin_password'])){
      if($row_count==1){
        $_SESSION['username']=$admin_name;
        echo"<script>alert('login successfully')</script>";
        echo"<script>window.open('index.php', '_self')</script>";

      }
      else{
        echo"<script>alert('invalid credential')</script>";
      }
    }
    else{
      echo"<script>alert('invalid credential')</script>";
    }

  }


}


?>