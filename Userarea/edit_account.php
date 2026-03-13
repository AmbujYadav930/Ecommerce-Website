<?php
if(isset($_GET['edit_account'])){
  $user_session_name=$_SESSION['username'];
  $select_query="Select * from `user_table` where user_name='$user_session_name'";
  $result_query=mysqli_query($con,$select_query);
  $row_fetch=mysqli_fetch_assoc($result_query);
  $user_id=$row_fetch['user_id'];
  $user_name=$row_fetch['user_name'];
  $user_email=$row_fetch['user_email'];
  $user_address=$row_fetch['user_address'];
  $user_image=$row_fetch['user_image'];
  $user_mobile=$row_fetch['user_mobile'];

}

if(isset($_POST['user_update'])){
  $update_id=$user_id;
  $username=$_POST['user_name'];
  $user_email=$_POST['user_email'];
  $user_address=$_POST['user_address'];
  $user_mobile=$_POST['user_mobile'];
  $user_image=$_FILES['user_image']['name'];
  $user_image_temp=$_FILES['user_image']['tmp_name'];
  move_uploaded_file($user_image_temp,"./user_images/$user_image");

  // update query

  $update_data="update `user_table` set user_name='$username',user_email='$user_email', user_image='$user_image',user_address='$user_address',user_mobile='$user_mobile' where user_id='$user_id' ";
  $result_query_update=mysqli_query($con,$update_data);
  if($result_query_update){
    echo"<script>alert('Data updated successfully')</script>";
    echo"<script>window.open('logout.php','_self')</script>";
  }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>edit_account</title>

    <link rel="stylesheet" href="./style.css">

  <!--link bootstrap--> 

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
  <h3 class="text-center text-success mb-4">Edit Account</h3>
  <form action="" method="post" enctype="multipart/form-data">
   <div class="form-outline mb-4">
    <input type="text" class="form-control w-50 m-auto"
    name="user_name" value="<?php echo $user_name?>">
   </div>

   <div class="form-outline mb-4 ">
    <input type="email" class="form-control w-50 m-auto"
    name="user_email" value="<?php echo $user_email?>">
   </div>
   <div class="form-outline mb-4 d-flex w-50 m-auto">
    <input type="file" class="form-control m-auto "
    name="user_image">
    <img src="./user_images/<?php echo $user_image?>" class="edit_images" alt="">
   </div>
   <div class="form-outline mb-4">
    <input type="text" class="form-control w-50 m-auto"
    name="user_address" value="<?php echo $user_address?>">
   </div>
   <div class="form-outline mb-4">
    <input type="text" class="form-control w-50 m-auto"
    name="user_mobile" value="<?php echo $user_mobile?>">
   </div>
   <div class="form-outline mb-4">
    <input type="submit" value="Update" class="bg-info py-2 px-3 border-0"
    name="user_update">
   </div>
   
   


   

  </form>
</body>
</html>