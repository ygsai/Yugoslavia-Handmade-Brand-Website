<?php 
session_start();
@include 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:first_page.html');
    exit();
}

if(isset($_POST['order'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $address = mysqli_real_escape_string($conn, 'flat no. '. $_POST['flat'].', '. $_POST['street']);
    $placed_on = date('d-M-Y');

    // Initialize card data as NULL
    $card_number = NULL;
    $expiry_date = NULL;
    $cvv = NULL;

    // Validation flags
    $valid = true;
    $message = [];

    // Phone number validation (10-15 digits)
    if (!preg_match('/^[0-9]{10,15}$/', $number)) {
        $valid = false;
        $message[] = 'Invalid phone number format (10-15 digits only)!';
    }

    // Email validation
    $email_pattern = '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i';
    if (!preg_match($email_pattern, $email)) {
        $valid = false;
        $message[] = 'Invalid email format!';
    }

    if ($method === 'pay with card') {
        $card_number = str_replace(' ', '', $_POST['card_number'] ?? ''); // Remove spaces
        $expiry_date = $_POST['expiry_date'] ?? '';
        $cvv = $_POST['cvv'] ?? '';

        // Card number validation (16 digits)
        if (!preg_match('/^[0-9]{16}$/', $card_number)) {
            $valid = false;
            $message[] = 'Invalid card number (16 digits required)!';
        }

        // Expiry date validation
        if (preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $expiry_date, $matches)) {
            $month = $matches[1];
            $year = '20' . $matches[2]; // Assuming 21st century
            $expiry = DateTime::createFromFormat('Y-m', "$year-$month");
            $now = new DateTime();
            $now->modify('first day of this month');
            
            if ($expiry < $now) {
                $valid = false;
                $message[] = 'Card has expired!';
            }
        } else {
            $valid = false;
            $message[] = 'Invalid expiry date format (MM/YY)!';
        }

        // CVV validation (3-4 digits)
        if (!preg_match('/^[0-9]{3,4}$/', $cvv)) {
            $valid = false;
            $message[] = 'Invalid CVV (3-4 digits required)!';
        }

        // Escape card details after validation
        $card_number = mysqli_real_escape_string($conn, $card_number);
        $expiry_date = mysqli_real_escape_string($conn, $expiry_date);
        $cvv = mysqli_real_escape_string($conn, $cvv);
    } else {
        // Explicitly set to NULL for cash payments
        $card_number = NULL;
        $expiry_date = NULL;
        $cvv = NULL;
    }

    $cart_total = 0;
    $cart_products = [];

    $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    if(mysqli_num_rows($cart_query) > 0){
        while($cart_item = mysqli_fetch_assoc($cart_query)){
            $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total += $sub_total;
        }
    }

    $total_products = implode(', ', $cart_products);

    if($cart_total == 0){
        $valid = false;
        $message[] = 'Your cart is empty!';
    }

    if ($valid) {
        $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('query failed');

        if(mysqli_num_rows($order_query) > 0){
            $message[] = 'Order placed already!';
        } else {
            // Use prepared statement to properly handle NULL values
            $stmt = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, card_number, expiry_date, cvv, address, total_products, total_price, placed_on)
                                    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssssssds", $user_id, $name, $number, $email, $method, $card_number, $expiry_date, $cvv, $address, $total_products, $cart_total, $placed_on);
            
            if ($stmt->execute()) {
                mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                $message[] = 'Order placed successfully!';
            } else {
                $message[] = 'Registration failed. Try again.';
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="style.css">
   <style>
       .error-message {
           color: red;
           font-size: 14px;
           margin-top: 5px;
       }
       .card-details {
           margin-top: 15px;
           padding: 15px;
           background: #f9f9f9;
           border-radius: 5px;
       }
   </style>
</head>
<body>

<?php @include 'header.php'; ?>

<section class="total_checkout">
<h1 class="checkout_heading">Checkout <span>Order</span></h1>

<?php
if(isset($message) && is_array($message) && count($message) > 0){   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<section class="display-order">
    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
                $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
                $grand_total += $total_price;
    ?>    
    <p><?php echo $fetch_cart['name'] ?> <span>(<?php echo $fetch_cart['price'] . ' LE x ' . $fetch_cart['quantity']; ?>)</span></p>
    <?php
            }
        } else {
            echo '<p class="empty">your cart is empty</p>';
        }
    ?>
    <div class="grand-total">Grand Total : <span><?php echo $grand_total; ?> LE</span></div>
</section>

<section class="checkout">
    <form action="" method="POST" id="checkoutForm">
        <h3>Place your order</h3>
        <div class="flex">
            <div class="inputBox">
                <span>Your name :</span>
                <input type="text" name="name" required placeholder="enter your name">
            </div>
            <div class="inputBox">
                <span>Your number :</span>
                <input type="text" name="number" required placeholder="enter your number" pattern="[0-9]{10,15}" title="10-15 digits only">
                <div class="error-message" id="numberError"></div>
            </div>
            <div class="inputBox">
                <span>Your email :</span>
                <input type="email" name="email" required placeholder="enter your email">
                <div class="error-message" id="emailError"></div>
            </div>
            <div class="inputBox">
                <span>Payment method :</span>
                <select name="method" id="paymentMethod" required>
                    <option value="cash on delivery">Cash on delivery</option>
                    <option value="pay with card">Pay with Card</option>
                </select>

                <div class="card-details" id="cardDetails" style="display: none;">
                    <div class="inputBox">
                        <span>Card Number :</span>
                        <input type="text" name="card_number" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                        <div class="error-message" id="cardNumberError"></div>
                    </div>
                    <div class="inputBox">
                        <span>Expiry Date :</span>
                        <input type="text" name="expiry_date" id="expiryDate" placeholder="MM/YY" maxlength="5">
                        <div class="error-message" id="expiryDateError"></div>
                    </div>
                    <div class="inputBox">
                        <span>CVV :</span>
                        <input type="text" name="cvv" id="cvv" placeholder="CVV" maxlength="4">
                        <div class="error-message" id="cvvError"></div>
                    </div>
                </div>
            </div>
            <div class="inputBox">
                <span>Address :</span>
                <input type="text" name="flat" required placeholder="enter your address">
            </div>
            <div class="inputBox">
                <span>City :</span>
                <input type="text" name="street" required placeholder="enter your city name">
            </div>
        </div>
        <div class="btn-wrapper">
            <input type="submit" name="order" value="order now" class="btn">
        </div>
    </form>
</section>
</section>

<?php @include 'footer.php'; ?>

<script src="header_jsscript.js"></script>
<script src="checkout_jsscript.js"></script>


</body>
</html>