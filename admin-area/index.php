
<?php
include("../includes/connect.php");
include("../functions/commonfunction.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin dashboard</title>
  <link rel="stylesheet" href="../style.css" >

  <style>
  .admin_image{
       width: 50px;
       object-fit:contain;
   }
   .logo{
    height:30px;
    width:30px;
   }

   .footer{
     height:50px;
      position:absolute;
      bottom:0;
    }
    
    body{
      overflow-x:hidden;

    }
    .navbar{
      height:60px;
    }

    .product_img{
      width:100px;
      object-fit:contain;
    }
    



  </style>

   <!--link bootstrap--> 

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

<!--font Awesome--> 

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


</head>
<body>

<!--navbar--> 
<div class="containar-fluid">
  <!--first-child-->
  <nav class="navbar navbar-expand-lg navbar-light bg-info">
    <div class="container-fluid">
      <img src="../images/toy-shopping.jpg" alt="" class="logo"/>
      <nav class="navbar navbar-expand-lg">
        <ul class="navbar-nav">
          
        <?php
               if(!isset($_SESSION['username'])){
                echo"<li class='nav-item'>
                 <a href='#' class='nav-link'>Welcome Guest</a>
                 </li>";
          }
          else{
                echo"<li class='nav-item'>
                 <a href='#' class='nav-link'>Welcome ".$_SESSION['username']."</a>
                 </li>";
          }
        
        ?>
          
        </ul>
      </nav>
    </div>
  </nav>
  <!-- second child--> 
   <div class="bg-light">
    <h5 class="text-center p-1">Manage Details</h5>
   </div>

   <!--Third-child--> 
   <div class="row">
    <div class="col-md-12 bg-secondary p-1 d-flex align-items-center">
      <div class="p-2">
        <a href="#"><img src="../images/pineapple.png" alt="" class="admin_image"></a>
        
        <?php
        if(!isset($_SESSION['username'])){
          echo"<p class='text-light text-center'>Admin Name</p>";
        }
        else{
          echo"<p class='text-light text-center'>Admin ".$_SESSION['username']."</p>";

        }
        
        ?>
        
      </div>
                  <!--- button 10*n--->
      
      <div class="button text-center">
        <button class="my-2"><a href="insert_product.php" class="nav-link text-light bg-info my-1">Insert Products</a></button>
        <button><a href="index.php?view_products" class="nav-link text-light bg-info my-1">View Products</a></button>
        <button><a href="index.php?Insert_Categories" class="nav-link text-light bg-info my-1">Insert Categories</a></button>
        <button><a href="index.php?view_categories" class="nav-link text-light bg-info my-1">View Categories</a></button>
        <button><a href="index.php?insert_brand" class="nav-link text-light bg-info my-1">Insert Brands</a></button>
        <button><a href="index.php?view_brands" class="nav-link text-light bg-info my-1">View Brands</a></button>
        <button><a href="index.php?list_orders" class="nav-link text-light bg-info my-1">All Orders</a></button>
        <button><a href="index.php?list_payments" class="nav-link text-light bg-info my-1">All Payments</a></button>
        <button><a href="index.php?list_users" class="nav-link text-light bg-info my-1">List Users</a></button>
        <button><a href="index.php?logout_user" class="nav-link text-light bg-info my-1">Logout</a></button>
      
      </div>
    </div>
   </div>

   <!--fourth-chid-->
   <div class="container my-2">
    <?php 
    if(isset($_GET['Insert_Categories'])){
      include('Insert_Categories.php');
    }
    if(isset($_GET['insert_brand'])){
     include('insert_brands.php');
    }
    if(isset($_GET['view_products'])){
     include('view_products.php');
    }
     if(isset($_GET['edit_products'])){
     include('edit_products.php');
    }

    if(isset($_GET['delete_products'])){
      include('delete_product.php');
    }

    if(isset($_GET['view_categories'])){
      include('view_categories.php');
    }
    if(isset($_GET['view_brands'])){
      include('view_brand.php');
    }

     if(isset($_GET['edit_category'])){
      include('edit_category.php');
    }

     if(isset($_GET['edit_brand'])){
      include('edit_brand.php');
    }


    if(isset($_GET['delete_category'])){
      include('delete_category.php');
    }

    if(isset($_GET['delete_brand'])){
      include('delete_brands.php');
    }

    if(isset($_GET['list_orders'])){
      include('list_orders.php');
    }

    if(isset($_GET['delete_orders'])){
      include('delete_orders.php');
    }

    if(isset($_GET['list_payments'])){
      include('list_payments.php');
    }

     if(isset($_GET['delete_payment'])){
      include('delete_payment.php');
    }

    if(isset($_GET['list_users'])){
      include('list_users.php');
    }
    if(isset($_GET['delete_user'])){
      include('delete_user.php');
    }
    if(isset($_GET['logout_user'])){
      include('logout.php');
    }



    ?>
   </div>


   <!--last child-->
     <?php
   
   include('../includes/footer.php');

   ?>

</div>


  


<!--link java script-->

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>