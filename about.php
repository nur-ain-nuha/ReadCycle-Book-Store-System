<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>about us</h3>
   <p> <a href="home.php">home</a> / about </p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/store.png" alt="">
      </div>

      <div class="content">
         <h3>why choose us?</h3>
         <p>Welcome to our online bookstore! We are passionate about books and committed to providing the best selection for book lovers. Whether you enjoy fiction, non-fiction, educational materials, or rare finds, we have something for everyone.
         <p>Our mission is to create a seamless and enjoyable book-buying experience. With secure payments, fast delivery, and excellent customer service, we strive to be your go-to bookstore.<p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">Team Information</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/cally.jpeg" alt="">
         <p>Eiashia Caliana Binti Zurayusmady</p>
         <p>22010844</p>
         <h3>Frontend Developer</h3>
      </div>
      
      <div class="box">
         <img src="images/nurin2.jpeg" alt="">
         <p>Nurin Irdina Binti Amirrudin</p>
         <p>22011726</p>
         <h3>UI Designer</h3>
      </div>

      <div class="box">
         <img src="images/nan5.jpeg" alt="">
         <p>Che Engku Adnan Bin Che E Azri</p>
         <p>24007674</p>
         <h3>Frontend Developer</h3>
      </div>

      <div class="box">
         <img src="images/lily2.jpeg" alt="">
         <p>Nur Shalili Amira Binti Badrul Hisham</p>
         <p>22011687</p>
         <h3>Backend Developer</h3>
      </div>

      <div class="box">
         <img src="images/nuha4.jpeg" alt="">
         <p>Nur Ain Nuha Binti Hilmi</p>
         <p>22011568</p>
         <h3>Backend Developer</h3>
      </div>

   </div>

</section>


<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>