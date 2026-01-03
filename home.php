<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <title>Document</title>
</head>
<body>
<!-- navbar/header -->
<div class="topnav">
  <h1>The Cake</h1>
  <a href="home.php"><i class="fa-solid fa-house-chimney" style="margin-right: 5px;"></i>Home</a>
  <a href="contact.php"><i class="fa-solid fa-phone" style="margin-right: 5px;"></i>Contact</a>
  <a href="about.php"><i class="fa-solid fa-address-card" style="margin-right: 5px;"></i>About</a>
  <button onclick="document.getElementById('id01').style.display='block'" style="width:auto; float:right; margin-right: 20px;"><i class="fa-solid fa-right-to-bracket" style="margin-right: 5px;" href=""></i>Login</button>
</div>

<div class="slideshow-container">

<div class="mySlides fade">
  <img src="image/c1.jpg" style="width:100%">
  <div class="text">Selamat Datang di<br>The Cakes</div>
</div>

<div class="mySlides fade">
  <img src="image/c2.jpg" style="width:100%">
</div>

<div class="mySlides fade">
  <img src="image/c3.jpg" style="width:100%">
</div>

<a class="prev" onclick="plusSlides(-1)">❮</a>
<a class="next" onclick="plusSlides(1)">❯</a>

</div>

<h1 style="text-align: center; margin-bottom: 10px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">Our Categories</h1>
<div class="row">
  <div class="column" style="background-image:url(image/1.jpg);">
  <a href="birthday_cake.php"><h2>Cake & Specials</h2></a>
    
  </div>
  <div class="column" style="background-image:url(image/2.jpg);">
    <a href="gifts.php"><h2>Gifts & Hampers</h2></a>
  </div>
  <div class="column" style="background-image:url(image/3.jpg);">
    <a href="chocolate.php"><h2>Chocolates</h2></a>
  </div>
</div>

<h1 style="text-align: center; margin-bottom: 10px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin-top: 10px">Featured Product</h1>

<div class="grid-container">
  <div>
    <div class="card">
    <img src="image/p1.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>Chocilate Hazelnut Granola</h1>
    <p class="price">Rp. 370.000</p>
    <p>A luxurious chocolate flavor cake garnished with crunchy granola and glazed with chocolate ganache. Suitable for you who loved a delicious cake yet conscious about health.</p>
    <button onclick="document.getElementById('id01').style.display='block'">Order Now</button>
    </div>
  </div>
  <div>
    <div class="card">
    <img src="image/p2.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>Manggo Cheescake</h1>
    <p class="price">Rp. 470.000</p>
    <p>Fresh just like BCL vibes, our cheesecake with sensation of tropical mango covered with fine biscuit crumbles will lighten up your day!</p><br><br><br>
    <button onclick="document.getElementById('id01').style.display='block'">Order Now</button>
    </div>
  </div>
  <div>
    <div class="card">
    <img src="image/p3.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>Blueberry Coconut Lemon Cake</h1>
    <p class="price">Rp. 470.000</p>
    <p>Sponge cake with blueberry jam between layers topped with lemon cream flavor and coconut with crispy texture as a base</p><br><br>
    <button onclick="document.getElementById('id01').style.display='block'">Order Now</button>
    </div>
  </div>
</div>

<div class="roww">
  <div class="columnnn">
    <p>
    <i class="fa-brands fa-facebook" style="margin-right: 5px;"></i>
    <i class="fa-brands fa-twitter" style="margin-right: 5px;"></i>
    <i class="fa-brands fa-google" style="margin-right: 5px;"></i>
    <i class="fa-brands fa-instagram"></i>
  </p>
  </div>
  <div class="columnn">
    <p>© 2020 Copyright: TheCakes.com</p>
  </div>
</div>

<div id="id01" class="modal">
  
  <form class="modal-content animate" action="home_page.php">
    <div class="container">
      <label for="uname"><b>Username</b></label>
      <input type="text" placeholder="Enter Username" name="uname" required>

      <label for="psw"><b>Password</b></label>
      <input type="password" placeholder="Enter Password" name="psw" required>
        
      <button>Login</button>
      <label>
        <input type="checkbox" checked="checked" name="remember"> Remember me
      </label>
    </div>

    <div class="container" style="background-color:#f1f1f1">
      <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Cancel</button>
      <span class="psw">Forgot <a href="#">password?</a></span>
    </div>
  </form>
</div>
<!-- Login js -->
<script>
// Get the modal
var modal = document.getElementById('id01');

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

<!-- slideshow js -->
<script>
let slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
}
</script>
</body>
</html>