<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cupcakes - CremeLayers</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* General Styles */
    body {
      font-family: 'Montserrat', sans-serif;
      margin: 0;
      padding: 0;
      color: #333;
      background-color: #fff9f5;
      line-height: 1.6;
    }
  

         .header {
        position: fixed;
        top: 0;
        /* background-color: white; */
        z-index: 1000;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 8px 0;
        width: 100%;
      }
     .header-main {
  display: flex;
  align-items: center;
  justify-content: space-around;
  padding: 0 6vh;
  margin-left: 50px;
  margin-right: 50px;
  min-height: 20px;
}

.logo {
  height: 135px;
  margin-right: 1px; 
  width: 150px;
  object-fit: contain;
}

.site-title {
  margin-left: 0; 
  font-size: 1.5rem; 
  font-weight: 600; 
}
      .nav a {
        margin: 0 10px;
        text-decoration: none;
        color: #333;
        font-size: 500;
      }
      /* .nav a:hover {
        color: #e74c3c;
        transition: color 0.3s ease;
      } */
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

    /* Main Content Styles */
    main {
      /* max-width: 1200px; */
      margin: 12rem auto;
      padding: 0 1rem;
       max-width: 80%;
      /* margin-left: 40px; */
    }

    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      color: #926232;
      text-align: center;
      margin-bottom: 2rem;
      font-weight: 700;
      position: relative;
      padding-bottom: 15px;
    }

    h1:after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 3px;
      background:#926232;
    }

    h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      color: #926232;
      margin-bottom: 1.5rem;
      border-bottom: 2px solid #f0c0cb;
      padding-bottom: 0.5rem;
    }

    /* Cupcake Gallery Styles */
    .cupcake-gallery {
      display: grid;
      /* justify-content: space-around; */
      grid-template-columns: repeat(2, 1fr);
      /* grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); */
      gap: 6rem;
      margin: 4rem;
    }

    .cupcake-item {
      position: relative;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .cupcake-item:hover {
      transform: translateY(-10px);
    }

    .cupcake-item img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      display: block;
    }

    .cupcake-caption {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: #926232;
      color: white;
      padding: 15px;
      text-align: center;
      font-weight: 500;
    }

    /* Flavour Options Styles */
    .cupcake-flavours {
      background-color: #fff;
      padding: 2.5rem;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      margin-bottom: 3rem;
      max-width: 800px;
      margin-left: 160px;
    }

    .flavours-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
    }

    .flavour-item {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      background-color: #f8e8eb;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .flavour-item:hover {
      /* background-color:#926232;
      color: white; */
      transform: scale(1.05);
    }

    .flavour-item i {
      margin-right: 15px;
      font-size: 1.2rem;
    }

    /* Pricing Section */
    .pricing-section {
      background-color: #f8e8eb;
      padding: 2.5rem;
      border-radius: 10px;
      margin-bottom: 3rem;
      max-width: fit-content;
      margin-left: 160px;
    }

    .price-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1.5rem;
    }

    .price-table th, .price-table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .price-table th {
      background-color:#926232;
      color: white;
    }

    .price-table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .price-table tr:hover {
      background-color: #f0c0cb;
    }

    /* CTA Section */
    .cta-section {
      text-align: center;
      padding: 3rem 0;
    }

    .cta-button {
      display: inline-block;
      background-color: #926232;
      color: white;
      padding: 12px 30px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 500;
      font-size: 1.1rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 8px rgba(212, 93, 121, 0.3);
    }
    
    
/* footer .icon :hover {
  border: 2px solid #926232;
  padding: 5px;
  border-radius: 50%;

} */

    .cta-button:hover {
      background-color: #926232;
      transform: translateY(-3px);
      box-shadow: 0 6px 12px #926232;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
      .cupcake-gallery {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      }
      
      h1 {
        font-size: 2.2rem;
      }
      
      h2 {
        font-size: 1.6rem;
      }
    }

    @media (max-width: 480px) {
      .cupcake-gallery {
        grid-template-columns: 1fr;
      }
      
      .flavours-grid {
        grid-template-columns: 1fr;
      }

      .cupcake-flavours, .pricing-section {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>

<header class="header">
     
  
      <div class="header-main">
        <a href="index.html" class="logo-link">
  <img class="logo" src="cremeLayerslogo.png" alt="CremeLayers Logo" />
  <span class="site-title">CremeLayers</span>
</a>
        <nav class="nav">
          <a href="index.html">Home</a>
          <a href="cakes.php">Cakes</a>
          <a href="cupcakes.php" class="active">Cupcakes</a>
          <a href="gallery.php">Gallery</a>
          <a href="contact.php">Contact</a>
          <a href="order-cake.php" class="orderbtn" >Pre-Booking</a>
        </nav>
         
      </div>
    </header>
  <br><br><br><br>
    <section class="cupcakes">
      <h1>Our Signature Cupcakes</h1>
      
      <div class="cupcake-gallery">
        <div class="cupcake-item">
          <img src="Cupcakes-1.jpg" alt="Raspberry Swirl Cupcake">
          <div class="cupcake-caption">Raspberry Swirl</div>
        </div>
        <div class="cupcake-item">
          <img src="chococupcake.jfif" alt="Chocolate Rose Cupcake">
          <div class="cupcake-caption">Chocolate Rose</div>
        </div>
        <div class="cupcake-item">
          <img src="floral2.jpg" alt="Floral Cupcake">
          <div class="cupcake-caption">Floral Delight</div>
        </div>
        <div class="cupcake-item">
          <img src="assrt.avif" alt="Assorted Cupcakes">
          <div class="cupcake-caption">Assorted Collection</div>
        </div>
      </div>

      <div class="cupcake-flavours">
        <h2><i class="fas fa-ice-cream"></i> Flavour Options</h2>
        <div class="flavours-grid">
          <div class="flavour-item">
            <i class="fas fa-seedling"></i>
            <span>Vanilla Bean</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-candy-cane"></i>
            <span>Chocolate Fudge</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-lemon"></i>
            <span>Lemon Zest</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-heart"></i>
            <span>Red Velvet</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-cookie"></i>
            <span>Salted Caramel</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-apple-alt"></i>
            <span>Cinnamon Apple</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-berry"></i>
            <span>Mixed Berry</span>
          </div>
          <div class="flavour-item">
            <i class="fas fa-mug-hot"></i>
            <span>Mocha Latte</span>
          </div>
        </div>
      </div>

      <div class="pricing-section">
        <h2><i class="fas fa-tags"></i> Pricing</h2>
        <p>Our cupcakes are made fresh daily with premium ingredients. Custom orders available for special occasions.</p>
        
        <table class="price-table">
          <thead>
            <tr>
              <th>Quantity</th>
              <th>Standard Cupcakes</th>
              <th>Premium Cupcakes</th>
              <th>Custom Designs</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>6 cupcakes</td>
              <td>Rs 1800</td>
              <td>Rs 2400</td>
              <td>Rs 3000+</td>
            </tr>
            <tr>
              <td>12 cupcakes</td>
              <td>Rs 3200</td>
              <td>Rs 4200</td>
              <td>Rs 5000+</td>
            </tr>
            <tr>
              <td>24 cupcakes</td>
              <td>Rs 6000</td>
              <td>Rs 8000</td>
              <td>Rs 9000+</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="cta-section">
        <h2>Ready to Order?</h2>
        <p>Place your cupcake order today for pickup or delivery!</p>
        <a href="/order-cake.php" class="cta-button">Order Now</a>
      </div>
    </section>
  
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
          <i class="fa-brands fa-facebook-f icon"></i>
          </a>

          <a href="" >
           <i class="fa-brands fa-instagram icon"></i>
          </a>

          <a href="" >
            <i class="fa-brands fa-whatsapp icon"></i>
          </a>
        </div>
        <div class="footer-location">
          <!-- <span>Karachi</span> -->
          <br>
          <span>Gulshan e Iqbal,Karachi</span>
        </div>
      </div>
      <div class="footer-credit">
        © CremeLayers 2025 - All Rights Reserved | Website by Sania Raza
      </div>

    </footer>
</body>
</html>