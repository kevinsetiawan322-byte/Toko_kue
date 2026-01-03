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
<div class="topnav">
  <h1>The Cake</h1>
  <a href="home_page.php"><i class="fa-solid fa-house-chimney" style="margin-right: 5px;"></i>Home</a>
  <a href="contact.php"><i class="fa-solid fa-phone" style="margin-right: 5px;"></i>Contact</a>
  <a href="about.php"><i class="fa-solid fa-address-card" style="margin-right: 5px;"></i>About</a>
  <button onclick="document.getElementById('id01').style.display='block'" style="width:auto; float:right; margin-right: 20px;"><i class="fa-solid fa-right-to-bracket" style="margin-right: 5px;"></i>Logout</button>
</div>

<h1 style="text-align: center; margin-bottom: 10px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">About Us</h1><br>
<p style="text-align: center;">Created with love and passion for French patisserie, The Harvest is today's largest European-style bakery & pastry shop chain in Indonesia</p><br><br>
<p style="text-align: center;">Established in 2004, The Harvest is the pioneer in European style pastry <br> shop chain in Indonesia. With more than 45 stores and growing in both <br> major and small cities of Indonesia, The Harvest steadily delivers promise <br> of good quality and service to its stakeholders at large.</p><br>
<p style="text-align: center;">The Harvest delivers the steady promise of superior product quality,<br> Sensational product presentations<br>
with inventive packaging and exceptional service standards. <br>The Harvest’s innovative approach drives the brand to continuously research <br> and develop products, adding artful collaboration in each and every <br> creation, making it a market leader in the business.
</p>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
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