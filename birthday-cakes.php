
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
 <style>
  .orderbtn{
   padding: 0.8rem 2rem;
    color: white;
  /* border: none; */
   color: #fff;
  border-radius: 28px;
  font-weight: 500;
  text-decoration: none;
 
  font-size: 1.03rem;
  background-color: #F7CDCF;
 
}
  .orderbtn:hover{
    background-color: #F7CDCF;
    color: #fff;
  }
  .active{
    color: #F7CDCF;
  }
  
 </style> 
</head>
<body>
<header class="header">
      <div class="header-main">
        <a href="index.html" class="logo-link">
          <img
            class="logo"
            style="margin-right: 8px"
            src="cremeLayerslogo.png"
            alt="CremeLayers Logo"
          />
          <span class="site-title">CremeLayers</span>
        </a>
        <nav class="nav">
          <a href="index.html">Home</a>
          <a href="cakes.php">Cakes</a>
          <a href="cupcakes.php">Cupcakes</a>
          <a href="gallery.php" class="active">Gallery</a>
          <a href="contact.php">Contact</a>
          <a href="order-cake.php" class="orderbtn" >Pre-Booking</a>
        </nav>
         
      </div>
    </header>

  <main>
  <section class="gallery-main">
    <h1>Birthday Cakes</h1>
    <div class="gallery-grid">
      <img src="bday4.avif" alt="Pastel Birthday Cake" />
      <img src= "bday5.jpg" alt="Pastel Birthday Cake" />
      <img src="bdy.jpg" alt="Pastel Birthday Cake" />
      <img src="https://ext.same-assets.com/2011478092/1916508848.jpeg" alt="Pink Birthday Cake" />
      <img src="https://ext.same-assets.com/2011478092/3536138192.jpeg" alt="Gold Drip Cake" />
      <img src="bdy.jpg" alt="Pastel Birthday Cake" />
      <img src="https://ext.same-assets.com/2011478092/2493828476.jpeg" alt="Berry Birthday Cake" />

    </div>
  </section>
</main>

<footer class="footer">
      <div class="footer-main">
        <div class="footer-logo-contact">
          <img
            class="footer-logo"
            src="cremeLayerslogo.png"
            alt="CremeLayers Logo"
          />
          <div>
            <span>033 123 4567</span><br />
            <span>info@cremelayers.com</span>
          </div>
        </div>
        <div class="footer-links">
          <a href="privacy-policy.html">Privacy Policy</a>
          <a href="contact.html">Contact</a>
          <a href="" target="_blank">
            <i class="fa-brands fa-facebook"></i>
          </a>

          <a href="" target="_blank">
            <i class="fa-brands fa-square-instagram"></i>
          </a>

          <a href="" target="_blank">
            <i class="fa-brands fa-square-whatsapp"></i>
          </a>
        </div>
        <div class="footer-location">
       
          <span>Gulshan e Iqbal,Karachi</span>
        </div>
      </div>
      <div class="footer-credit">
        © CremeLayers 2025 - All Rights Reserved | Website by Sania Raza
      </div>
    </footer>
</body>
</html>