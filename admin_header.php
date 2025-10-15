<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
<header class="main-header">
  <nav class="main-nav">
    <div class="main-logo">
      <a href="#"><img src="yugoslavia.png" alt="Main Logo" height="100" width="100"></a>
    </div>

    <div class="main-menu">
    <a href="admin_home.php">Home</a>
         <a href="admin_products.php">Products</a>
         <a href="admin_orders.php">Orders</a>
         <a href="admin_users.php">Users</a>
         <a href="admin_reviews.php">Review</a>
    </div>

    <div class="main-icons">
         <div id="user-btn" class="fas fa-user"></div>
    </div>
    <div class="account-box">
            <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
        </div>
  </nav>
</header>