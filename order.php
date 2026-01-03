<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="contact.css">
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
<h1 style="text-align: center; margin-bottom: 10px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">Input Alamat Pengiriman dan Pembayaran</h1>

<div class="container">
  <form>
    <label for="fname">Nama Lengkap</label>
    <input type="text" placeholder="Nama Lengkap..">

    <label for="lname">Alamat Lengkap</label>
    <input type="text" placeholder="Alamat Lengkap..">

    <label for="lname">No. Telepon</label>
    <input type="text" placeholder="No. Telepon..">

    <label>Jasa Pengiriman</label>
    <select>
      <option>JNE</option>
      <option>J&T</option>
      <option>TIKI</option>
    </select>

    <label>Metode Pembayaran</label>
    <select>
      <option>BCA - XXXXXX</option>
      <option>BNI - XXXXXX</option>
      <option>BRI - XXXXXX</option>
      <option>Mandiri - XXXXXX</option>
    </select>

    <label for="subject">Pesan</label>
    <textarea id="subject" name="subject" placeholder="Write something.." style="height:200px"></textarea>

  </form>
  <a href="end.php"><button style="background-color: black;">Submit</button></a>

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