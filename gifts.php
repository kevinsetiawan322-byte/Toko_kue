<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <title>Document</title>
</head>
<body>
<div class="topnav">
  <h1>The Cake</h1>
  <a href="home_page.php"><i class="fa-solid fa-house-chimney" style="margin-right: 5px;"></i>Home</a>
  <a href="contact.php"><i class="fa-solid fa-phone" style="margin-right: 5px;"></i>Contact</a>
  <a href="about.php"><i class="fa-solid fa-address-card" style="margin-right: 5px;"></i>About</a>
  <button onclick="document.getElementById('id01').style.display='block'" style="width:auto; float:right; margin-right: 20px;"><i class="fa-solid fa-right-to-bracket" style="margin-right: 5px;"></i>Logout</button>
</div>

<div id="id01" class="modal">
  
<form class="modal-content animate" action="/cake/home.php" method="post">
    <div class="container">
      <p style="text-align: center;"><b>Apakah Anda Ingin Logout?</b></p>
        <br>
        <a href="home.php"><button>Logout</button></a>
    </div>

    <div class="container" style="background-color:#f1f1f1">
      <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Cancel</button>
    </div>
  </form>
</div>

<div class="grid-containering">
  <div class="itemm1">
    <div class="vertical-menu">
    <a href="home.php" class="active"><i class="fa-solid fa-list-ul" style="margin-right: 5px;"></i>Gifts & Hampers</a>
    <a href="gifts.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Gifts</a>
    <a href="hampers.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Hampers</a>
    <a href="cookies.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Cookies</a>
    </div>
  </div>
  <div class="item2">
    <div class="card">
    <img src="gift/1.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>SPECTACULAR GOLD BOX</h1>
    <p class="price">Rp. 370.000</p>
    <p>As an exclusive gift includes Gold Opera Cake 20x20, Macarons, Gold Chocolate Bar and Gold Chocolate Dates </p>
    <br>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item3">
    <div class="card">
    <img src="gift/2.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>GOLD CHOCOLATE DATES</h1>
    <p class="price">Rp. 370.000</p>
    <p>Available with 5 toppings, Almond, Spicy Chocolate, Pistachio and Coffee</p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>  
  <div class="item4">
    <div class="card">
    <img src="gift/3.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>GOLD CHOCOLATE BAR</h1>
    <p class="price">Rp. 360.000</p>
    <p>The first and only gold chocolate bar in Indonesia with premium gold chocolate</p>
    <br>
    <br>
    <p><a href="order.php"><button>Order Now</button></a></p>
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
</body>
</html>