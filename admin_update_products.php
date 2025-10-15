<?php
session_start();
@include 'config.php';

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:first_page.html');
    exit();
}

$message = [];
$valid_categories = ['necklaces', 'bracelets', 'earrings', 'ceramics','paintings', 'decorations'];

if (isset($_POST['update_product'])) {
    $update_p_id = $_POST['update_p_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = strtolower(mysqli_real_escape_string($conn, $_POST['category']));
    $old_image = $_POST['update_p_image'];

    // Check for duplicate product with same name & category but different ID
    $check_query = mysqli_query($conn, "SELECT * FROM `products` WHERE name = '$name' AND category = '$category' AND id != '$update_p_id'") or die('query failed');
 if (!in_array($category, $valid_categories)) {
        $message[] = 'Invalid category! Use one of: ' . implode(', ', $valid_categories);
    } else {
        $check_query = mysqli_query($conn, "SELECT * FROM `products` WHERE name = '$name' AND category = '$category' AND id != '$update_p_id'") or die('query failed');
    if (mysqli_num_rows($check_query) > 0) {
        $message[] = 'Another product with the same name and category already exists!';
    } else {
        // Proceed to update product info
        $update_query = mysqli_query($conn, "UPDATE `products` SET name = '$name', price = '$price', category = '$category' WHERE id = '$update_p_id'") or die('query failed');
        
        $message[] = 'Product details updated successfully!';

        // Handle image update if new image is uploaded
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'products/' . $image;

        if (!empty($image)) {
            if ($image_size > 50000000) {
                $message[] = 'Image file size is too large!';
            } else {
                mysqli_query($conn, "UPDATE `products` SET image = '$image' WHERE id = '$update_p_id'") or die('query failed');
                move_uploaded_file($image_tmp_name, $image_folder);
                if ($old_image && file_exists('uploaded_img/' . $old_image)) {
                    unlink('uploaded_img/' . $old_image);
                }
                $message[] = 'Image updated successfully!';
            }
        }
    }
}}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update product</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="update-products">

<?php
   $update_id = $_GET['update'];
   $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$update_id'") or die('query failed');
   if(mysqli_num_rows($select_products) > 0){
      while($fetch_products = mysqli_fetch_assoc($select_products)){
?>

<form action="" method="post" enctype="multipart/form-data">
<h3>Update <span>product</span></h3>

   <img src="products/<?php echo $fetch_products['image']; ?>" class="image"  alt="">
   <input type="hidden" value="<?php echo $fetch_products['id']; ?>" name="update_p_id">
   <input type="hidden" value="<?php echo $fetch_products['image']; ?>" name="update_p_image">
   <input type="text" class="box" value="<?php echo $fetch_products['name']; ?>" required placeholder="update product name" name="name">
   <input type="text" class="box" value="<?php echo $fetch_products['category']; ?>" required placeholder="update product category" name="category">
   <input type="number" min="0" class="box" value="<?php echo $fetch_products['price']; ?>" required placeholder="update product price" name="price">
   <input type="file" accept="image/jpg, image/jpeg, image/png" class="box" name="image">
   <input type="submit" value="update product" name="update_product" class="btn">
   <a href="admin_products.php" class="option-btn">go back</a>
</form>

<?php
      }
   }else{
      echo '<p class="empty">no update product select</p>';
   }
?>

</section>


<script src="admin_script.js"></script>
</body>
</html>