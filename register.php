<?php
@include 'config.php';

if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
  // Already logged in, redirect accordingly
  if (isset($_SESSION['admin_id'])) {
      header('Location: admin_home.php');
  } else {
      header('Location: home.php');
  }
  exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    // Basic sanitization
    $name = mysqli_real_escape_string($conn, filter_var($_POST['name'], FILTER_SANITIZE_STRING));
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $cemail = mysqli_real_escape_string($conn, $_POST['cemail']);
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    // Input validations
    $email_pattern = '/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i';
    
    if (empty($name) || empty($email) || empty($pass) || empty($cpass)) {
        $message[] = 'All fields are required!';
    } elseif (!preg_match($email_pattern, $email)) {
        $message[] = 'Invalid email format! Please use a valid email address.';
      } elseif ($email !== $cemail) {
        $message[] = 'Confirm email does not match!';
      } elseif (strlen($pass) < 6) {
        $message[] = 'Password must be at least 6 characters!';
    } elseif ($pass !== $cpass) {
        $message[] = 'Confirm password does not match!';
    } else {
        // Check for existing user
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message[] = 'User already exists!';
        } else {
            // Insert new user
            $passwordHash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $passwordHash);

            if ($stmt->execute()) {
                $message[] = 'Registered successfully!';
                header('Location: login.php');
                exit();
            } else {
                $message[] = 'Registration failed. Try again.';
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="style.css">
   <style type="text/css">
        * {
          padding: 0;
          margin: 0;
          box-sizing: border-box;
        }
        header {
          width: 100%;
          background:#e5daca;
          background-size: cover;
          font-family: sans-serif;
          position: absolute;

        }
        /*.background-image {
        background: url('background.jpg') no-repeat center center;
  background-size: cover;
  height: 100vh;
    width: 100%;
  position: relative;
  z-index: 1;
}*/
        nav {
          width: 100%;
          height: 130px;
          color: #68031e;
          display: flex;
          justify-content:space-between;
          align-items: center;
          padding: 15px 100px;

        }
        .menu a {
        text-decoration: none;
        color: #68031e;
        padding: 10px 20px;
        font-size: 1.7rem;
        position: relative;
      }
      .menu a:before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 100%;
        border-bottom: 2px solid #b48e5ae4;
        transition: 0.4s linear;
      }
      .menu a:hover:before {
        width: 90%;
      }
    </style>
</head>
<body>
<header>
        <nav>
            <div <a href="#" class="logo"> <img src="yugoslavia.png" alt="logo header" height="100" width="100" />
            </div>
            <div class="menu">
                <a href="index.html" target="'_blank">Home</a>
              </div>
        </nav>
        </header>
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
<section class="form-container">

   <form action="" method="post">
      <h3>register now</h3>
      <input type="text" name="name" class="box" placeholder="enter your username" required>
      <input type="email" name="email" class="box" placeholder="enter your email" required>
      <input type="email" name="cemail" class="box" placeholder="confirm your email" required>
      <input type="password" name="pass" class="box" placeholder="enter your password" required>
      <input type="password" name="cpass" class="box" placeholder="confirm your password" required>
      <input type="submit" class="btn" name="submit" value="register">
      <p>already have an account? <a href="login.php">Login now</a></p>
   </form>

</section>
</body>
</html>