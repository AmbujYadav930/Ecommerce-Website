
<?php
if(isset($_GET['edit_products'])){
  $edit_id=$_GET['edit_products'];
  //echo $edit_id;
  $get_data="Select * from `products` where product_id=$edit_id";
  $result=mysqli_query($con,$get_data);
  $row=mysqli_fetch_assoc($result);
  $product_title=$row['product_title'];
  //echo $product_title;
  $product_description=$row['product_description'];
  $product_keyword=$row['product_keywords'];
  $category_id=$row['categories_id'];
  $brand_id=$row['brand_id'];
  $product_img1=$row['product_image1'];
  $product_img2=$row['product_image2'];
  $product_img3=$row['product_image3'];
  $product_price=$row['product_price'];


  //fetchiing categories
  $select_category="Select *from `categories` where categories_id=$category_id";
  $result_category=mysqli_query($con,$select_category);
  $row_category=mysqli_fetch_assoc($result_category);
  $category_title=$row_category['categories_title'];
 // echo $category_title;

  //fetchiing brands
  $select_brand="Select *from `brands` where brand_id=$brand_id";
  $result_brand=mysqli_query($con,$select_brand);
  $row_brand=mysqli_fetch_assoc($result_brand);
  $brand_title=$row_brand['brand_title'];
 // echo $brand_title;

}

?>


<div class="container mt-5">
  <h1 class="text-center">Edit Product</h1> 
  <form action="" method="post" enctype="multipart/form-data">
    <div class="form-outline w-50 m-auto mb-2">
      <label for="product_title" class="form-label">Product_Title</label>
      <input type="text" id="product_title" value="<?php echo $product_title ?>" name="product_title" class="form-control"
      required="required">
    </div>

    <div class="form-outline w-50 m-auto mb-2">
      <label for="product_description" class="form-label">Product_description</label>
      <input type="text" id="product_description" value="<?php echo $product_description?>" name="product_description" class="form-control"
      required="required">
    </div>

    <div class="form-outline w-50 m-auto mb-2">
      <label for="product_keywords" class="form-label">Product_Keywords</label>
      <input type="text" id="product_keywords" value="<?php echo $product_keyword?>" name="product_keywords" class="form-control"
      required="required">
    </div>

    <div class="form-outline w-50 m-auto mb-2">
      <label for="product_brand" class="form-label">Product_Brands</label>
     <select name="product_brand" class="form-select">
          <option value="<?php echo $brand_title?>"><?php echo $brand_title?></option>
         <?php
           $select_brand_all="Select * from `brands`";
           $result_brand_all=mysqli_query($con,$select_brand_all);
           while($row_brand_all=mysqli_fetch_assoc($result_brand_all)){
             $brand_title=$row_brand_all['brand_title'];
             $brand_id=$row_brand_all['brand_id'];
             echo"<option value='$brand_id'>$brand_title</option>";
            };
        

        
          ?>

      </select>  
    </div>

    <div class="form-outline w-50 m-auto mb-2">
      <label for="product_catergory" class="form-label">Product_Category</label>
     <select name="product_category" class="form-select">
          <option value="<?php echo $category_title?>"><?php echo $category_title?></option>
         <?php
           $select_category_all="Select * from `categories`";
           $result_category_all=mysqli_query($con,$select_category_all);
           while($row_category_all=mysqli_fetch_assoc($result_category_all)){
             $category_title=$row_category_all['categories_title'];
             $category_id=$row_category_all['categories_id'];
             echo"<option value='$category_id'>$category_title</option>";
            };
        

        
          ?>

      </select>  
    </div>

    

    <div class="form-outline w-50 m-auto mb-2">
      <label for="product_image1" class="form-label">Product_image1</label>
      <div class="d-flex">
      <input type="file" id="product_image1" name="product_image1" class="form-control w-90 m-auto"
      required="required">
      <img src="./product_images/<?php echo $product_img1 ?>" alt="" class="product_img">
    </div>
</div>

 <div class="form-outline w-50 m-auto mb-2">
      <label for="product_image2" class="form-label">Product_image2</label>
      <div class="d-flex">
      <input type="file" id="product_image2" name="product_image2" class="form-control w-90 m-auto"
      required="required">
      <img src="./product_images/<?php echo $product_img2 ?>" alt="" class="product_img">
    </div>
</div>

 <div class="form-outline w-50 m-auto mb-2">
      <label for="product_image3" class="form-label">Product_image3</label>
      <div class="d-flex">
      <input type="file" id="product_image3" name="product_image3" class="form-control w-90 m-auto"
      required="required">
      <img src="./product_images//<?php echo $product_img3 ?>" alt="" class="product_img">
    </div>
</div>

<div class="form-outline w-50 m-auto mb-2">
      <label for="product_price" class="form-label">Product_price</label>
      <input type="text" id="product_price" value="<?php echo $product_price?>"name="product_price" class="form-control"
      required="required">
    </div>

    <div class="w-50 m-auto">
      <input type="submit" name="edit_product" value="Update product" class="btn btn-info px-3 mb-3">
    </div>
    
</form>

</div>

<!---Editing products--->

<?php

if(isset($_POST['edit_product'])){
  $product_title=$_POST['product_title'];
  $product_description=$_POST['product_description'];
  $product_keyword=$_POST['product_keywords'];
  $product_category=$_POST['product_category'];
  $product_brand=$_POST['product_brand'];
  $product_price=$_POST['product_price'];
  $product_img1=$_FILES['product_image1']['name'];
  $product_img2=$_FILES['product_image2']['name'];
  $product_img3=$_FILES['product_image3']['name'];

  $temp_img1=$_FILES['product_image1']['tmp_name'];
  $temp_img2=$_FILES['product_image2']['tmp_name'];
  $temp_img3=$_FILES['product_image3']['tmp_name'];
  
 // checking  for fields empty or not

 if($product_title=='' or $product_description=='' or $product_keyword=='' or $product_category=='' or $product_brand=='' or $product_img1=='' or $product_img2=='' or $product_img3=='' or $product_price=='' ){
  echo"<script>alert('please fill all the fields and continue the process')</script>";
 }
 else{
  move_uploaded_file($temp_img1,"./product_images/$product_img1");
  move_uploaded_file($temp_img2,"./product_images/$product_img2");
  move_uploaded_file($temp_img3,"./product_images/$product_img3");
  

  // query to update products

  $update_products="update `products` set product_title='$product_title', product_description='$product_description',product_keywords='$product_keyword',categories_id='$product_category',brand_id='$product_brand',product_image1='$product_img1',product_image2='$product_img2',product_image3='$product_img3',
  product_price='$product_price', date=NOW() where  product_id=$edit_id ";
  $result_update=mysqli_query($con,$update_products);
  if($result_update){
  echo"<script>alert('Product updated successfully')</script>";
  echo"<script>window.open('./insert_product.php','_self')</script>";
}
 }
  

}

?>