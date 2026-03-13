<h3 class="text-center text-success">All Payments</h3>
<table class="table table-bordered mt-5">
  <thead class="bg-info">
    <?php
    
    $get_payment="Select * from `user_payments`";
    $result=mysqli_query($con,$get_payment);
    $row_count=mysqli_num_rows($result);

    if($row_count==0){
      echo"<h3 class='text-danger text-center'>NO_Payment</h3>";
    }
    else{
      echo"<tr>
      <th>Sl no</th>
      <th>Amount</th>
      <th>Invoice number</th>
      <th>Payment_Mode</th>
      <th>Payment Date</th>
      <th>Delete</th>
    </tr>
  </thead>
  <tbody class='bg-secondary text-light'>";

    $number=0;
    while($row_data=mysqli_fetch_assoc($result)){
      $order_id=$row_data['order_id'];
      $payment_id=$row_data['payment_id'];
      $amount_due=$row_data['amount'];
      $invoice_number=$row_data['invoice_number'];
      $payment_mode=$row_data['payment_mode'];
      $payment_date=$row_data['date'];

      $number++;

      echo"<tr>
      <td>$number</td>
      <td>$amount_due</td>
      <td>$invoice_number</td>
      <td>$payment_mode</td>
      <td>$payment_date</td>
      <td><a href='index.php?delete_payment= $order_id ' class='text-light'><i class='fa-solid fa-trash'></i></a> </td>
    </tr>";
    }
  }


?>

  </tbody>
</table>
    
