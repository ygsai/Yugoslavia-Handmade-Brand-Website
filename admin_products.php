<?php
session_start();
@include 'config.php';

$admin_id = $_SESSION['admin_id'] ?? null;
if (!$admin_id) {
    header('location:first_page.html');
    exit();
}

// Always initialize $message as an array
$message = [];
$valid_categories = ['necklaces', 'bracelets', 'earrings', 'ceramics','paintings', 'decorations'];

// Add product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $price = trim($_POST['price']);
    $category = trim(strtolower(mysqli_real_escape_string($conn, $_POST['category'])));
    
    $image = $_FILES['image']['name'] ?? '';
    $image_tmp_name = $_FILES['image']['tmp_name'] ?? '';
    $image_size = $_FILES['image']['size'] ?? 0;
    $image_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png'];
    
    $image_name = basename($image); // keeps the original file name
    $image_folder = 'products/' . $image_name;

    // Server-side validation
    if (empty($name) || empty($price) || empty($category) || empty($image)) {
        $message[] = 'All fields are required!';
    }elseif (!in_array($category, $valid_categories)) {
        $message[] = 'Invalid category! Use one of: ' . implode(', ', $valid_categories);
    } elseif (!is_numeric($price) || $price <= 0) {
        $message[] = 'Enter a valid positive price!';
    } elseif (!in_array($image_ext, $allowed_exts)) {
        $message[] = 'Invalid image type! Only JPG, JPEG, PNG allowed.';
    } elseif ($image_size > 16 * 1024 * 1024) {
        $message[] = 'Image size too large. Max 5MB allowed.';
    } else {
        // Check duplicate
        $check_query = mysqli_query($conn, "SELECT * FROM `products` WHERE name = '$name' AND category = '$category'") or die('query failed');
        if (mysqli_num_rows($check_query) > 0) {
            $message[] = 'Product already exists in this category!';
        } else {
            // Move image and insert only if successful
            if (move_uploaded_file($image_tmp_name, $image_folder)) {
                $insert = mysqli_query($conn, "INSERT INTO `products` (name, price, category, image) VALUES ('$name', '$price', '$category', '$image_name')") or die('query failed');
                if ($insert) {
                    $message[] = 'Product added successfully!';
                } else {
                    $message[] = 'Failed to add product.';
                    unlink($image_folder); // remove image if DB insert fails
                }
            } else {
                $message[] = 'Failed to upload image.';
            }
        }
    }
}

// Delete product
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
   /* $select_image = mysqli_query($conn, "SELECT image FROM `products` WHERE id = '$delete_id'") or die('query failed');
    if ($fetch = mysqli_fetch_assoc($select_image)) {
        $image_path = 'products/' . $fetch['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }*/

    mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
    mysqli_query($conn, "DELETE FROM `cart` WHERE pid = '$delete_id'") or die('query failed');
    
    header('location:admin_products.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Products Management</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>
<?php @include 'admin_header.php'; ?>

<?php
// Safely display messages
if (!empty($message) && is_array($message)) {
   foreach ($message as $msg) {
      echo '<div class="message">' . htmlspecialchars($msg) . '</div>';
   }
}
?>

<section class="full-products">
<section class="add-products">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>add <span>new product</span></h3>
      <input type="text" class="box" required placeholder="enter product name" name="name">
      <input type="text" class="box" required placeholder="enter product price" name="price">
      <input type="text" class="box" required placeholder="enter product category" name="category">
      <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
      <input type="submit" class="btn" value="add product" name="add_product">
   </form>

</section>

<h1 class="heading">Available <span>Products</span></h1>
<section class="show-products">
   <div class="box-container">
      <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <div class="box">
         <img class="image" src="products/<?php echo htmlspecialchars($fetch_products['image']); ?>" alt="">
         <div class="name"><?php echo htmlspecialchars($fetch_products['name']); ?></div>
         <div class="price"><?php echo htmlspecialchars($fetch_products['price']); ?> LE</div>
         <div class="category"><?php echo htmlspecialchars($fetch_products['category']); ?></div>
         <a href="admin_update_products.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">update</a>
         <a href="admin_products.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
      </div>
      <?php
         }
      } else {
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>
   </div>
</section>

</section>

<script src="admin_script.js"></script>
</body>
</html>
