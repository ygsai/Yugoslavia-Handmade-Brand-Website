<?php
session_start();
@include 'config.php';

$message = [];

if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
    // Already logged in, redirect accordingly
    if (isset($_SESSION['admin_id'])) {
        header('Location: admin_home.php');
    } else {
        header('Location: home.php');
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    $email_input = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password_input = $_POST['pass'];

    if (!$email_input) {
        $message[] = 'Invalid email format!';
    } elseif (empty($password_input)) {
        $message[] = 'Password cannot be empty!';
    } else {
        $email = mysqli_real_escape_string($conn, $email_input);

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, name, email, password, user_type FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $hashed_password = $row['password'];

            if (password_verify($password_input, $hashed_password)) {
                // Set user session variables
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];

                if ($row['user_type'] === 'admin') {
                    $_SESSION['admin_name'] = $row['name'];
                    $_SESSION['admin_email'] = $row['email'];
                    $_SESSION['admin_id'] = $row['id'];
                    header('Location: admin_home.php');
                    exit();
                } elseif ($row['user_type'] === 'user') {
                    header('Location: home.php');
                    exit();
                } else {
                    $message[] = 'Invalid user type!';
                }
            } else {
                $message[] = 'Incorrect email or password!';
            }
        } else {
            $message[] = 'User not found!';
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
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
   <h3>login now</h3>
   <input type="email" name="email" class="box" placeholder="enter your email" required>
   <input type="password" name="pass" class="box" placeholder="enter your password" required>
   <input type="submit" class="btn" name="submit" value="login">
   <p>don't have an account? <a href="register.php">Register now</a></p>
</form>

</section>

</body>
</html>