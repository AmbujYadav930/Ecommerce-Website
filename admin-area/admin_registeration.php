
<?php
include("../includes/connect.php");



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
          <lable for="email" class="form-label">Email</lable>
          <input type="email" id="email" name="email" placeholder="Enter your Email" required="required" class="form-control">
         </div>
         <div class="form-outlined mb-4">
          <lable for="password" class="form-label">Password</lable>
          <input type="password" id="password" name="password" placeholder="Enter your password" required="required" class="form-control">
         </div>
         <div class="form-outlined mb-4">
          <lable for="confirm_password" class="form-label">confirm password</lable>
          <input type="password" id="confirm_password" name="confirm_password" placeholder="Enter your Confirm_password" required="required" class="form-control">
         </div>
         
         <div>
          <input type="submit" class="bg-info py-2 px-3 border-0" name="admin_registration" value="Register">
          <p class="small fw-bold mt-2 pt-1">you have already an account?<a href="admin_login.php" class="link-danger">Login</a></p>
         </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>


<!--php--> 
<?php
if(isset($_POST['admin_registration'])){
  $admin_username=$_POST['username'];
  $admin_email=$_POST['email'];
  $admin_password=$_POST['password'];
  $hash_password=password_hash($admin_password,PASSWORD_DEFAULT);
  $admin_conf_password=$_POST['confirm_password'];



$select_query="select *from `admin_table` where admin_name='$admin_username' or admin_email='$admin_email' ";
$result=mysqli_query($con,$select_query);
$rows_count=mysqli_num_rows($result);

if($rows_count>0){
  echo"<script>alert('username and email already exit')</script>";
}
else if($admin_password!=$admin_conf_password){
  echo"<script>alert(confirm password doesn't matched to the password)</script>";
}

else{
  $insert_query="insert into `admin_table` (admin_name, admin_email,admin_password) values ('$admin_username','$admin_email','$hash_password')";

  $sql_execute=mysqli_query($con,$insert_query);
  if($sql_execute){
    echo"<script>alert('Admin data inserted successfully')</script>";
  }
  else{
    die('mysqli error');

  }


}
}


?>