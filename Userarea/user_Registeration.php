<?php

include("../includes/connect.php");
include("../functions/commonfunction.php");

?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registeration</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
  <div class="container-fluid my-3">
    <h2 class="text-center">New User Registeration </h2>
    <div class="row d-flex  align-items-center justify-content-center">
      <div class="col-lg-6 col-xl-4">
   <form action="" method="post" enctype="multipart/form-data">
          <!--username field-->
          <div class="form-outline mb-4">
            <label for="user_username" class="form-label">Username</label>
            <input type="text" id="user_username" class="form-control" placeholder="enter your username" autocomplete="off" required="required" name="user_username"/>
          </div>

            <!--useremail field-->
          <div class="form-outline mb-4">
            <label for="useremail" class="form-label">Email</label>
            <input type="email" id="user_email" class="form-control" placeholder="enter your useremail" autocomplete="off" required="required" name="user_email"/>
          </div>
            <!--user-image-->
           <div class="form-outline mb-4">
            <label for="userimage" class="form-label">Userimage</label>
            <input type="file" id="user_image" class="form-control" placeholder="enter your userimage" autocomplete="off" required="required" name="user_image"/>
          </div>

           <!--user-password-->
           <div class="form-outline mb-4">
            <label for="userpassword" class="form-label">User_password</label>
            <input type="password" id="user_password" class="form-control" placeholder="enter your password" autocomplete="off" required="required" name="user_password"/>
          </div>

           <!--confirm-password-->
           <div class="form-outline mb-4">
            <label for="conf_userpassword" class="form-label">Confirm password</label>
            <input type="password" id="conf_user_password" class="form-control" placeholder="Confirm password" autocomplete="off" required="required" name="conf_user_password"/>
          </div>
           
           <!--User Address-->
           <div class="form-outline mb-4">
            <label for="user_address" class="form-label">Address</label>
            <input type="text" id="user_address" class="form-control" placeholder="enter your address" autocomplete="off" required="required" name="user_address"/>
          </div>

          <!--User Contanct-->
           <div class="form-outline mb-4">
            <label for="user_contact" class="form-label">Contact</label>
            <input type="text" id="user_contact" class="form-control" placeholder="enter your mobile number" autocomplete="off" required="required" name="user_contact"/>
          </div>

          <div class="">
            <input type="submit" value="Register" class="bg-info py-2 px-3 border-0"
            name="user_register">

            <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account ? <a class="text-danger" href="user_login.php">Login</a></p>
          </div>

          


    </form>
      </div>
    </div>
  </div>
</body>
</html>

<!--php code -->

<?php  
 
 if(isset($_POST['user_register'])){
  $user_username=$_POST['user_username'];
  $user_email=$_POST['user_email'];
  $user_password=$_POST['user_password'];
  $hash_password=password_hash($user_password,PASSWORD_DEFAULT);
  $conf_password=$_POST['conf_user_password'];
  $user_address=$_POST['user_address'];
  $user_contact=$_POST['user_contact'];
  $user_image=$_FILES['user_image']['name'];
  $user_image_temp=$_FILES['user_image']['tmp_name'];
  $user_ip=getIPAddress();
 

     $select_query= "Select * from `user_table` where user_name='$user_username' or user_email='$user_email'";
     $result=mysqli_query($con,$select_query);
      $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
      echo"<script>alert('username and email already exist')</script>";
    }
    else if($user_password!= $conf_password){
       echo"<script>alert('confirm password doesn't matched')</script>";

    }

    else{

      move_uploaded_file($user_image_temp,"./user_images/$user_image");
      $insert_query="insert into `user_table` (user_name,user_email,user_password,user_ip	,user_image,	user_address	,user_mobile) values('$user_username','$user_email','$hash_password','$user_ip', '$user_image', '$user_address','$user_contact')";
       $sql_execute=mysqli_query($con,$insert_query);
    
      if($sql_execute){
       echo"<script>alert('data inserted successfully')</script>";
      }
    
      else{
        die(mysqli_error($con));
      }
    
    }

    // selecting cart items

    $select_cart_item="select * from `cart_details` where ip_address='$user_ip'";
    $cart=mysqli_query($con, $select_cart_item);
    $rows_count=mysqli_num_rows($cart);
    if($rows_count>0){
      $_SESSION['username']=$user_username;
      echo "<script>alert('you have an items in your cart')</script>";
      echo "<script>window.open('checkout.php' '_self')</script>";
    }
    else{
      echo "<script>window.open('../index.php' '_self')</script>";

    }
 }  
?>