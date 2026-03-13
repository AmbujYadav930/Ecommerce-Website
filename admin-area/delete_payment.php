<?php

if(isset($_GET['delete_payment'])){
  $delete_payment=$_GET['delete_payment'];
  //echo $delete_payment;
  $delete_query="delete from `user_payments` where order_id=$delete_payment";
  $result=mysqli_query($con,$delete_query);
  if($result){
    echo "<script>alert('payment items can be deleted successfully')</script>";
    echo"<script>window.open('./index.php?list_payments','_self')</script>";
  }
}

?>