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

  <style>
    .cart-images{
        width:50px;
        height:50px;
        object-fit:contain;
    }

  </style>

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
        <li class="nav-item">
          <a class="nav-link" href="Userarea/user_Registeration.php">Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item();  ?></sup></a>
        </li>
          
      </ul>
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

   <!-- Fourth-child--> 
    
    <div class="container">
      <div class="row">
        <form  action="" method="post">
        <table class="table table-bordered text-center">
         


          <tbody>

          <!-- php code to display  dynamic data--> 

          <?php
              
  
  $get_ip_add=getIPAddress();
  $total_price=0;
  $cart_query="Select * from `cart_details` where ip_address='$get_ip_add'";
  $result=mysqli_query($con,$cart_query);
  $result_count=mysqli_num_rows($result);
  if($result_count>0){
    echo "  <thead>
            <tr>
              <th>Product Title</th>
              <th>Product Image</th>
              <th>Quantity</th>
              <th>Total Price</th>
              <th>Remove</th>
              <th colspan=`2`>Operation</th>
            </tr>
          </thead>";
 
  
  while($row=mysqli_fetch_array($result)){
    $product_id=$row['product_id'];
    $select_products="Select * from `products` where product_id='$product_id'";
    $result_products=mysqli_query($con,$select_products);
    while($row_product_price=mysqli_fetch_array($result_products)){
      $product_price=array($row_product_price['product_price']);
      $price_table=$row_product_price['product_price'];
      $product_title=$row_product_price['product_title'];
      $product_image1=$row_product_price['product_image1'];
      $product_values=array_sum($product_price);
      $total_price+=$product_values;
  
   
    ?>     
          
            <tr>
              <td><?php echo $product_title?></td>
              <td><img src="./admin-area/product_images/<?php echo $product_image1 ?>" alt="" class="cart-images"></td>
              <td><input type="text" name="qty" id="" class="form-input w-50"></td>

              <?php
                  $get_ip_add=getIPAddress();
                  if(isset($_POST['update_cart'])){
                    $quantities=(int)$_POST['qty'];
                    $update_cart=" update `cart_details` set quantity='$quantities' where ip_address='$get_ip_add' ";
                    $result_products_quantity=mysqli_query($con,$update_cart);
                    $total_price=$total_price*$quantities;
                  }
              
              ?>


              <td><?php echo $price_table?>/-</td>
              <td><input type="checkbox" name="removeitem[]" value="<?php echo $product_id ?>"></td>
              <td>
                <input type="submit" value="Update Cart" class="bg-info px-3 py-2 mx-2 border-2" name="update_cart">
                <input type="submit" value="Remove Cart" class="bg-info px-3 py-2 mx-2 border-2" name="remove_cart">
              </td>
            </tr>
          <?php
    }
    }
    }   
    else{
      echo "<h2 class='text-center text-danger'>Cart is Empty</h2>";
    };
    
    ?>
         
           </tbody>
        </table>
       

        <!-- subtotal --> 
         <div class="d-flex mb-5">

         <?php
         
          $get_ip_add=getIPAddress();
          $cart_query="Select * from `cart_details` where ip_address='$get_ip_add'";
          $result=mysqli_query($con,$cart_query);
          $result_count=mysqli_num_rows($result);
          if($result_count>0){
            echo "  <h4 class='px-3'>SubTotal:<strong class='text-info'>$total_price/-</strong></h4>
            <input type='submit' value='Continue Shopping' class='bg-info px-3 py-2 mx-3 border-2' name='Continue_shopping'>
          <button class='bg-secondary px-3 py-2 border-0 text-light'><a href='./Userarea/Checkout.php' class='text-light text-decoration-none'>CheckOut</a></button> ";

          }else{
            echo"    <input type='submit' value='Continue Shopping' class='bg-info px-3 py-2 mx-3 border-2' name='Continue_shopping'> ";
          }

          if(isset($_POST['Continue_shopping'])){
            echo"<script>window.open('index.php ','_self')</script>";
          }
         
         ?>
         

         </div>
      </div>
    </div>
    </form>

    <!-- function to remove items--> 
    <?php 
    function remove_cart_Item(){
      global $con;
      if(isset($_POST['remove_cart'])){
        foreach($_POST['removeitem'] as $remove_id){
          //echo $remove_id;
          $delete_query="Delete   from  `cart_details` where product_id=$remove_id";
          $run_delete=mysqli_query($con,$delete_query);
          if($run_delete){
            echo "<script>window.open('cart.php ',' _self')</script>";
          }
        }
      }

    }

    echo $remove_item=remove_cart_Item();

  ?>   
   
    <!--last child--> 
    <?php
    include("./includes/footer.php")
    
    ?>

</div>

  

<!--link java script-->

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>