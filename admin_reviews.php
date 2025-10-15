<?php
session_start();
@include 'config.php';

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:first_page.html');
    exit();
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `reviews` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_reviews.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Reviews Management</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>


<section class="messages">
<h1 class="heading">Customer's <span>Reviews</span> </h1>

   <div class="box-container">

      <?php
       $select_message = mysqli_query($conn, "SELECT * FROM `reviews`") or die('query failed');
       if(mysqli_num_rows($select_message) > 0){
          while($fetch_message = mysqli_fetch_assoc($select_message)){
      ?>
      <div class="box">
         <p>User id : <span><?php echo $fetch_message['user_id']; ?></span> </p>
         <p>Name : <span><?php echo $fetch_message['name']; ?></span> </p>
         <p>Number : <span><?php echo $fetch_message['number']; ?></span> </p>
         <p>Email : <span><?php echo $fetch_message['email']; ?></span> </p>
         <p>Message : <span><?php echo $fetch_message['message']; ?></span> </p>
         <a href="admin_reviews.php?delete=<?php echo $fetch_message['id']; ?>" onclick="return confirm('delete this review?');" class="delete-btn">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">you have no reviews!</p>';
      }
      ?>
   </div>

</section>

<script src="admin_script.js"></script>

</body>
</html>