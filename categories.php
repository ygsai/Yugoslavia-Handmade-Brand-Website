<?php
session_start();
@include 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:first_page.html');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Category</title>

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
    <section class="home" id="home">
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
  <section class="categories" id="categories">
      <h1 class="heading">Our <span>categories</span></h1>

      <div class="box-container">
        <div class="box">
          <img src="category1.jpg" alt="" />
          <h3>Necklaces</h3>
          <a href="Necklaces.php" class="btn">shop now</a>
        </div>

        <div class="box">
          <img src="category2.jpg" alt="" />
          <h3>Bracelets</h3>
          <a href="Bracelets.php" class="btn">shop now</a>
        </div>

        <div class="box">
          <img src="category3.png" alt="" />
          <h3>Earrings</h3>
          <a href="Earrings.php" class="btn">shop now</a>
        </div>

        <div class="box">
          <img src="category4.jpg" alt="" />
          <h3>Paintings</h3>
          <a href="Paintings.php" class="btn">shop now</a>
        </div>

        <div class="box">
          <img src="category5.jpg" alt="" />
          <h3>Ceramics</h3>
          <a href="Ceramics.php" class="btn">shop now</a>
        </div>

        <div class="box">
          <img src="category6.jpg" alt="" />
          <h3>Decorations</h3>
          <a href="decorations.php" class="btn">shop now</a>
        </div>

      </div>
    </section>
    <?php @include 'footer.php'; ?>


    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <!--js file link-->
    <script src="header_jsscript.js"></script>
    <script src="jsscript.js"></script>
  </body>
</html>