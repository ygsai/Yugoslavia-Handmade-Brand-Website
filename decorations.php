<?php
session_start();
@include 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:first_page.html');
    exit();
}



if (isset($_POST['add_to_cart'])) {
    // Basic sanitization and validation
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $product_name = trim($_POST['product_name']);
    $product_price = floatval($_POST['product_price']);
    $product_image = trim($_POST['product_image']);
    $product_quantity = isset($_POST['product_quantity']) ? (int)$_POST['product_quantity'] : 0;

    if (empty($product_name) || empty($product_image) || $product_id <= 0 || $product_price <= 0 || $product_quantity <= 0) {
        $message[] = 'Invalid product data!';
    } else {
        // Check if already in cart
        $stmt = $conn->prepare("SELECT id FROM cart WHERE name = ? AND user_id = ?");
        $stmt->bind_param("si", $product_name, $user_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message[] = 'Already added to cart';
        } else {
            $stmt->close();

            // Add to cart
            $stmt = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisdis", $user_id, $product_id, $product_name, $product_price, $product_quantity, $product_image);
            if ($stmt->execute()) {
                $message[] = 'Product added to cart';
            } else {
                $message[] = 'Failed to add to cart';
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Decorations</title>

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
    <section class="decorations_home" id="decorations_home">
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
      <section class="products">
      <h1 class="heading">Our <span>Decorations</span></h1>

<div class="box-container">
<?php
$category = 'decorations';
$select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE category = '$category'") or die('query failed');         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <form action="" method="POST" class="box">
    
        
         <img src="products/<?php echo $fetch_products['image']; ?>" alt="" class="image">
         <div class="price"><?php echo $fetch_products['price']; ?>LE</div>
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <input type="number" name="product_quantity" value="1" min="0" class="qty">
         <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
         <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
         <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
         <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
        
         <input type="submit" value="add to cart" name="add_to_cart" class="btn">
      </form>
      <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>

   

</div>

</section>
    <?php @include 'footer.php'; ?>


    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="header_jsscript.js"></script>
  </body>
</html>