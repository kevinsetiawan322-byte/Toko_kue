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
    <a href="home.php" class="active"><i class="fa-solid fa-list-ul" style="margin-right: 5px;"></i>Cake & Specials</a>
    <a href="birthday_cake.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Birthday Cakes</a>
    <a href="whole_cake.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Whole Cakes</a>
    <a href="cup_cakes.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Cup Cakes</a>
    <a href="ice_cakes.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Ice Cakes</a>
    <a href="macarons.php"><i class="fa-solid fa-arrow-right-long" style="margin-right: 5px;"></i>Macarons</a>
    </div>
  </div>
  <div class="item2">
    <div class="card">
    <img src="whole/1.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>NASTAR CHEDDAR CAKE</h1>
    <p class="price">Rp. 375.000</p>
    <p>Dome shape cake filled with cheddar cheese cream, with layers of lapis Surabaya, pineapple jam and crunchy nastar cookie base</p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item3">
    <div class="card">
    <img src="whole/2.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>MIRACLE RAMADAN CAKE</h1>
    <p class="price">Rp. 375.000</p>
    <p>Chocolate Cake with dark chocolate mousse,ganache and brownie sponge on the bottom covered with dark glaze</p>
    <br>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>  
  <div class="item4">
    <div class="card">
    <img src="whole/3.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>STRAWBERRY CHOCO BY BCL</h1>
    <p class="price">Rp. 470.000</p>
    <p>Approved by BCL! A splendid taste of premium chocolate and the freshness of strawberry make your Val's Day more intimate</p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item5">
    <div class="card">
    <img src="whole/4.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>LESS SUGAR BROWNIE CAKE BCL SERIES</h1>
    <p class="price">Rp. 470.000</p>
    <p>A Layers of guilt-free fudgy brownies with rich chocolate mousse. Perfect indulgence to celebrate your active lifestle at home</p>
    <br>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item6">
    <div class="card">
    <img src="whole/5.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>GLUTEN FREE VIENNESE CHOCOLATE BCL SERIES</h1>
    <p class="price">Rp. 470.000</p>
    <p>Stay in shape with our gluten free sponge chocolate cake. Layered with chocolate mousse and strawberry as topping</p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item7">
    <div class="card">
    <img src="whole/6.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>BLUEBERRY COCONUT LEMON CAKE BCL SERIES</h1>
    <p class="price">Rp. 470.000</p>
    <p>Sponge cake with blueberry jam between layers topped with lemon cream flavor and coconut with crispy texture as a base.</p>
    <br>
    <br>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item8">
    <div class="card">
    <img src="whole/7.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>MANGO CHEESECAKE BCL SERIES</h1>
    <p class="price">Rp. 470.000</p>
    <p>Fresh just like BCL vibes, our cheesecake with sensation of tropical mango covered with fine biscuit crumbles will lighten up your day!</p>
    <br>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>  
  <div class="item9">
    <div class="card">
    <img src="whole/8.jpeg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>CHOCO TANGERINE BY CADBURY</h1>
    <p class="price">Rp. 370.000</p>
    <p>Orange flavor sponge cake layered with mascarpone cream, oreo fizzy orange crumb, sweet orange jam, and milky chocolate mousse. Coated with Cadbury chocolate ganache on top. </p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item10">
    <div class="card">
    <img src="whole/9.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>Chocilate Hazelnut Granola</h1>
    <p class="price">Rp. 370.000</p>
    <p>A luxurious chocolate flavor cake garnished with crunchy granola and glazed with chocolate ganache. Suitable for you who loved a delicious cake yet conscious about health.</p>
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