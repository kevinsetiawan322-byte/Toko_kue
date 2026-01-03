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
    <div class="card" >
    <img src="birthday/1.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>SPECIAL SIGNATURE CAKE</h1>
    <p class="price">Rp. 370.000</p>
    <p>MUST TRY! An amused feeling comes from the scrumptious taste of Tiramisu, Black Forest, Red Velvet, Vanilla Fruit, and Choco De Ville</p>
    <br>
        <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item3">
    <div class="card">
    <img src="birthday/2.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>Chocilate Hazelnut Granola</h1>
    <p class="price">Rp. 370.000</p>
    <p>A luxurious chocolate flavor cake garnished with crunchy granola and glazed with chocolate ganache. Suitable for you who loved a delicious cake yet conscious about health.</p>
        <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>  
  <div class="item4">
    <div class="card">
    <img src="birthday/3.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>CLASSIC OPERA</h1>
    <p class="price">Rp. 205.000</p>
    <p>A heavenly mix of dark chocolate and coffee flavours. Take a bite of this extra delectable opera classic cake to make your birthday extra special.</p>
    <br>
    <br>
    <br>
        <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item5">
    <div class="card">
    <img src="birthday/4.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>VANILLA FRUITS</h1>
    <p class="price">Rp. 315.000</p>
    <p>A lusciously rich vanilla fruits cake, embellished with freshly sliced tropical fruits on the top and crunchy nuts by the sides. Indulge yourself in this exquisite delicacy and make your birthday memorable.</p>
    <br>
    <br>      
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item6">
    <div class="card">
    <img src="birthday/6.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>CHOCOMALTINE CHEESECAKE</h1>
    <p class="price">Rp. 205.000</p>
    <p>This succulent, sweet and delicious chocomaltine cheesecake will uplift your mood with each slice. Taste this tempting cheesy cream with an overloaded of chocolate to satisfy your sweet tooth today.</p>
        <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item7">
    <div class="card">
    <img src="birthday/5.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>OPERA MATCHA</h1>
    <p class="price">Rp. 205.000</p>
    <p>This six-layered traditional opera matcha delight can make any celebration happening! Take a bite of this lusciously delicious Opera, layered with matcha, buttercream, and chocolate to rejuvenate your taste buds</p>
    <br>
    <br>    
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item8">
    <div class="card">
    <img src="birthday/7.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>BLACK FOREST</h1>
    <p class="price">Rp. 315.000</p>
    <p>This delicious black forest cake is baked with a richness of cocoa and freshly whipped vanilla cream, garnished with soft chocolate shavings and fresh cherries on the top. Taste this soft & mushy cake and be prepared for an impeccably delicious treat on your birthday</p>
        <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>  
  <div class="item9">
    <div class="card">
    <img src="birthday/8.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>RED VELVET</h1>
    <p class="price">Rp. 355.000</p>
    <p>This delicious cake with layers of soft sponge and cream is extremely popular among our regulars and can be the perfect cake for your and your loved ones birthday.</p>
    <br>
    <br>    
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item10">
    <div class="card">
    <img src="birthday/9.jpg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>STRAWBERRY CHEESECAKE</h1>
    <p class="price">Rp. 375.000</p>
    <p>This vanilla flavored baked cheesecake with freshly picked strawberries will leave you wanting for more. This party special will be perfect for your birthdays.</p>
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