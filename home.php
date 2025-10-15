<?php
session_start();
@include 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:first_page.html');
    exit();
}

if(isset($_POST['add_to_cart'])){

   $product_id = $_POST['product_id'];
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   if(mysqli_num_rows($check_cart_numbers) > 0){
       $message[] = 'already added to cart';
   }else{


       mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
       $message[] = 'product added to cart';
   }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link
      rel="stylesheet"
      href="https://unpkg.com/swiper@7/swiper-bundle.min.css"
    />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />

</head>
<body>
    <?php @include 'header.php'; ?>
    <section class="home" id="home">
        <div class="content">
        </br>
        <h3>the touch of <span>Elegance</span></h3>
        <p>
          Stars, hide your fears; let not light see my black and deep desires.
        </p>
        </br>
          </div>
        </div>
      </section>
      <section class="features" id="features">
        <h1 class="heading">Our <span> Features</span></h1>
  
        <div class="box-container">
          
  
          <div class="box">
            <img src="deliverytrans.png" alt="" />
            <h3>Fast Delivery</h3>
            <p>
              Fast delivery all around Egypt.
            </p>
          </div>
          <div class="box">
            <img src="mini_covertrans.png" alt="" />
            <h3>Premium Quality</h3>
            <p>We offer premium quality handmade products made with love.</p>
          </div>
          <div class="box">
            <img src="paymenttrans.png" alt="" />
            <h3>Easy Payment</h3>
            <p>
              Easy payment using either card or cash on delivery.
            </p>
          </div>
        </div>
      </section>
      <?php @include 'footer.php'; ?>
      <script src="header_jsscript.js"></script>

</body>
</html>