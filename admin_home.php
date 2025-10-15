<?php
session_start();
@include 'config.php';

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:first_page.html');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home Dashboard</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="dashboard">
   <h1 class="heading">Admin <span>Dashboard</span></h1>

   <div class="box-container">

      <div class="box">
         <?php
            $total_pendings = 0;
            $select_pendings = mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status = 'pending'") or die('query failed');
            while($fetch_pendings = mysqli_fetch_assoc($select_pendings)){
               $total_pendings += $fetch_pendings['total_price'];
            };
         ?>
         <h3><?php echo $total_pendings; ?> LE</h3>
         <p>Pending payments</p>
      </div>

      <div class="box">
         <?php
            $total_completes = 0;
            $select_completes = mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status = 'completed'") or die('query failed');
            while($fetch_completes = mysqli_fetch_assoc($select_completes)){
               $total_completes += $fetch_completes['total_price'];
            };
         ?>
         <h3><?php echo $total_completes; ?> LE</h3>
         <p>Complete Payments</p>
      </div>

      <div class="box">
         <?php
            $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
            $number_of_orders = mysqli_num_rows($select_orders);
         ?>
         <h3><?php echo $number_of_orders; ?></h3>
         <p>Orders Placed</p>
      </div>

      <div class="box">
         <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
            $number_of_products = mysqli_num_rows($select_products);
         ?>
         <h3><?php echo $number_of_products; ?></h3>
         <p>Total Products</p>
      </div>

      <div class="box">
         <?php
            $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'user'") or die('query failed');
            $number_of_users = mysqli_num_rows($select_users);
         ?>
         <h3><?php echo $number_of_users; ?></h3>
         <p>Customers</p>
      </div>

      <div class="box">
         <?php
            $select_admin = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'admin'") or die('query failed');
            $number_of_admin = mysqli_num_rows($select_admin);
         ?>
         <h3><?php echo $number_of_admin; ?></h3>
         <p>Admin Users</p>
      </div>

      <div class="box">
         <?php
            $select_account = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
            $number_of_account = mysqli_num_rows($select_account);
         ?>
         <h3><?php echo $number_of_account; ?></h3>
         <p>Total Accounts</p>
      </div>

      <div class="box">
         <?php
            $select_messages = mysqli_query($conn, "SELECT * FROM `reviews`") or die('query failed');
            $number_of_messages = mysqli_num_rows($select_messages);
         ?>
         <h3><?php echo $number_of_messages; ?></h3>
         <p>Reviews</p>
      </div>

      <div class="box">
         <?php
            $necklaces = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'necklaces'") or die('query failed');
            $necklace_count = mysqli_num_rows($necklaces);
         ?>
         <h3><?php echo $necklace_count; ?></h3>
         <p>Necklaces</p>
      </div>

      <div class="box">
         <?php
            $bracelets = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'bracelets'") or die('query failed');
            $bracelet_count = mysqli_num_rows($bracelets);
         ?>
         <h3><?php echo $bracelet_count; ?></h3>
         <p>Bracelets</p>
      </div>

      <div class="box">
         <?php
            $earrings = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'earrings'") or die('query failed');
            $earring_count = mysqli_num_rows($earrings);
         ?>
         <h3><?php echo $earring_count; ?></h3>
         <p>Earrings</p>
      </div>

      <div class="box">
         <?php
            $paintings = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'paintings'") or die('query failed');
            $painting_count = mysqli_num_rows($paintings);
         ?>
         <h3><?php echo $painting_count; ?></h3>
         <p>Paintings</p>
      </div>

      <div class="box">
         <?php
            $ceramics = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'ceramics'") or die('query failed');
            $ceramic_count = mysqli_num_rows($ceramics);
         ?>
         <h3><?php echo $ceramic_count; ?></h3>
         <p>Ceramics</p>
      </div>

      <div class="box">
         <?php
            $decorations = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'decorations'") or die('query failed');
            $decoration_count = mysqli_num_rows($decorations);
         ?>
         <h3><?php echo $decoration_count; ?></h3>
         <p>Decorations</p>
      </div>


   </div>
</section>

<script src="admin_script.js"></script>

</body>
</html>
