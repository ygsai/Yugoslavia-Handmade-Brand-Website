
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
      <a href="home.php">Home</a>
      <a href="categories.php">Categories</a>
      <a href="review.php">Review</a>
      <a href="orders.php">Orders</a>
    </div>

    <div class="main-icons">
    <!--<div class="fas fa-search" id="search-btn"></div>-->
         <div id="user-btn" class="fas fa-user"></div>
         <?php
            $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
            $cart_num_rows = mysqli_num_rows($select_cart_count);
        ?>
      <a href="shopping_cart.php">
        <i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_num_rows; ?>)</span>
      </a>
    </div>
    <div class="account-box">
            <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
        </div>
  </nav>
</header>
