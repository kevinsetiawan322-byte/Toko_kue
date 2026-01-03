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
    <img src="cookies/1.jpeg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>TRADITIONAL BUTTER COOKIES</h1>
    <p class="price">Rp. 125.000</p>
    <p>Also known as ‘Lidah Kucing’, cookies with a crisp texture and mild flavor that goes perfectly with coffee, tea, or milk. </p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>
  <div class="item3">
    <div class="card">
    <img src="cookies/2.jpeg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>SNOW CASHEWS COOKIES</h1>
    <p class="price">Rp. 126.200</p>
    <p>Soft and sweet cookies with a hint of nutty flavor, making it an excellent pair for your afternoon tea time.</p>
    <p><a href="order.php"><button>Order Now</button></a></p>
    </div>
  </div>  
  <div class="item4">
    <div class="card">
    <img src="cookies/3.jpeg" alt="Denim Jeans" style="width:100%; height: 200px;">
    <h1>NASTAR</h1>
    <p class="price">Rp. 126.200</p>
    <p>Nanas tarts with consistent size and comforting taste that inspires festivity and togetherness </p>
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