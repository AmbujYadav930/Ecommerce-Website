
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
  <title>E-Commerece Website Using PHP</title>

  <link rel="stylesheet" href="style.css">

  <!--link bootstrap--> 

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <!--link font awesome-->

 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

 <style>
   body{
    overflow-x:hidden;
   }
  </style> 
</head>
<body>
      <!--navbar-->
    <div class="container-fluid p-0">
      <!--first-child--> 
     <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <img src="./images/toy-shopping.jpg"  alt="" class="logo"/>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="Userarea/user_Registeration.php">Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
      </ul>
     
      <form class="d-flex" action="search_product.php" method="get">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="Search_data">
        <!--<button class="btn btn-outline-success" type="submit">Search</button>--> 
        <input type="submit" value="Search"
        class="btn btn-outline-light" name="search_data_product">
      </form>
    </div>
  </div>
</nav>

<!-- getting add to cart function--> 
 
<!--second child--> 
  <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
     <ul class="navbar-nav me-auto">
        <?php

        if(!isset($_SESSION['username'])){
          echo"<li class='nav-item'>
          <a class='nav-link' href='#'>Welcome Guest</a>
        </li>";
        }
        else{
          echo"<li class='nav-item'>
          <a class='nav-link' href='#'>Welcome ".$_SESSION['username']."</a>
        </li>";
        }
      
      if(!isset($_SESSION['username'])){
        echo "<li class='nav-item'>
          <a class='nav-link' href='./Userarea/user_login.php'>Login</a>
        </li>";

      }
      else{
        echo "<li class='nav-item'>
          <a class='nav-link' href='./Userarea/logout.php'>Logout</a>
        </li>";
      }
      
      ?>    
      </ul>
   </nav>

   <!--Third child-->

   <div class="bg-light">
      <h3 class="text-center">Hidden Store</h3>
      <p class="text-center">Communication is at the heart of e-commerce and community</p>
   </div>


   <!-- Fourth Child-->
     <div class="container-fluid my-3">
    <h2 class="text-center">User Login </h2>
        <div class="row d-flex  align-items-center justify-content-center">
       <div class="col-lg-6 col-xl-4">
          <form action="" method="post" enctype="multipart/form-data">
          <!--username field-->
          <div class="form-outline mb-4">
            <label for="user_username" class="form-label">Username</label>
            <input type="text" id="user_username" class="form-control" placeholder="enter your username" autocomplete="off" required="required" name="user_username"/>
          </div>

           <!--user-password-->
           <div class="form-outline mb-4">
            <label for="userpassword" class="form-label">User_password</label>
            <input type="password" id="user_password" class="form-control" placeholder="enter your password" autocomplete="off" required="required" name="user_password"/>
          </div>


          <div class="">
            <input type="submit" value="Login" class="bg-info py-2 px-3 border-0" name="user_login">

            <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account ? <a class="text-danger" href="user_Registeration.php">Register</a></p>
          </div>

          


    </form>
      </div>
    </div>
  </div>
    
  <!--last child--> 
      <div class="bg-info p-3 text-center">
         <p>All rights reserved o- Designed by Ambuj 2025</p>
      </div>
</div>


  

<!--link java script-->

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>

<?php

if(isset($_POST['user_login'])){
  $user_username=$_POST['user_username'];
  $user_password=$_POST['user_password'];
  $user_ip=getIPAddress();

  $select_query="select * from `user_table` where user_name='$user_username'";
  $result=mysqli_query($con,$select_query);
  $row_count=mysqli_num_rows($result);
  $row_data=mysqli_fetch_assoc($result);

  // select cart

  $select_query_cart="select * from `cart_details` where ip_address='$user_ip' ";
  $select_cart=mysqli_query($con,$select_query_cart);
  $row_count_cart=mysqli_num_rows($select_cart);


  if($row_count>0){
    $_SESSION['username']=$user_username;
    if(password_verify($user_password, $row_data['user_password'])){
      if($row_count==1 and $row_count_cart==0){
        $_SESSION['username']=$user_username;
        echo"<script>alert('login successfull')</script>";
        echo"<script>window.open('profile.php','_self')</script>";
      }
      else{
        $_SESSION['username']=$user_username;
        echo"<script>alert('login successfull')</script>";
        echo"<script>window.open('Payment.php','_self')</script>";
      }
    }
    else{
      echo"<script>alert('invalid credentials')</script>";
    }


  }
  else{
    echo"<script>alert('invalid credential')</script>";
  }
}

?>