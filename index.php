<?php
include("includes/connect.php");
include("functions/commonfunction.php");
session_start();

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
        <?php
        if(isset($_SESSION['username'])){
          echo"<li class='nav-item'>
          <a class='nav-link' href='./Userarea/profile.php'>My Acccounts</a>
        </li>";
        }
        else{
          echo "<li class='nav-item'>
          <a class='nav-link' href='./Userarea/user_Registeration.php'>Register</a>
        </li>";
        }
        ?>
        
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item();  ?></sup></a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" href="#">Total Price:<?php total_cart_price();?>/-</a>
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
 <?php
    cart();
 ?>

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

  <div class="row px-3">
    <div class="col-md-10 mb-2">
      <!--products--> 
        <div class="row">
      <!-- fetching products--> 
       <?php

       //calling function

        getproducts();
        get_unique_category();
        get_unique_brand();
        //$ip=getIPAddress();
        //echo 'User Real IP Address - '.$ip;
      
       
       ?>    
   <!--row end-->
    </div>
      <!--col end-->
    </div>

       
    <div class="col-md-2 bg-secondary p-0">
      <!--brands to be displayed-->
      <ul class="navbar-nav me-auto text-center">
        <li class="nav-item bg-info">
          <a href="#" class="nav-link text-light"><h4>Delivery Brands</h4></a>
        </li>

        <?php

        // calling function

        getbrands();
      

        
        
        ?>

       
      
      
        
      </ul> 
    
     
      <!--Categories to be displayed-->
      <ul class="navbar-nav me-auto text-center">
        <li class="nav-item bg-info">
          <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
        </li>

        <?php

        // calling function

        getcategory();
        
        /*$select_category="select * from `categories`";
        $result_category=mysqli_query($con,$select_category);

        while($row_data=mysqli_fetch_assoc($result_category)){
          $category_title=$row_data['categories_title'];
          $category_id=$row_data['categories_id'];

          echo "<li class='nav-item'>
             <a href='index.php?category=$category_id' class='nav-link   text-light'>$category_title</a>
              </li>";
        }*/
        
        ?>
        
        
      </ul> 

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