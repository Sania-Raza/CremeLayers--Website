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
        .orderbtn {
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
            background: #926232;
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
            justify-content: space-around;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 5rem;
            margin: 5rem;
        }

        .cupcake-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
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

        .price-table th,
        .price-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .price-table th {
            background-color: #926232;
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
             border: none;
        }
        .cta-section::before,
.cta-section::after {
    display: none !important;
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

        .pricing-section {
            background-color: #fff9f5;
            padding: 60px 0;
            font-family: 'Poppins', sans-serif;
        }

        .pricing-section .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .pricing-section h2 {
            text-align: center;
            color: #815743;
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            margin-bottom: 20px;
        }

        .pricing-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 40px;
            color: #666;
            line-height: 1.6;
        }

        .pricing-tiers {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .pricing-tier {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .pricing-tier:hover {
            transform: translateY(-5px);
        }

        .pricing-tier h3 {
            color: #815743;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .price-list {
            list-style: none;
            padding: 0;
        }

        .price-list li {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #eee;
            display: flex;
            flex-direction: column;
        }

        .size {
            font-weight: 500;
            color: #333;
        }

        .price {
            font-weight: 700;
            color: #ad875d;
            font-size: 1.2rem;
            margin: 5px 0;
        }

        .note {
            font-size: 0.85rem;
            color: #888;
            font-style: italic;
        }

        .pricing-notes {
            background: #f5efe9;
            padding: 25px;
            border-radius: 10px;
            max-width: 800px;
            margin: 0 auto;
        }

        .pricing-notes p {
            font-weight: 600;
            color: #815743;
            margin-bottom: 10px;
        }

        .pricing-notes ul {
            padding-left: 20px;
            color: #666;
        }

        .pricing-notes li {
            margin-bottom: 8px;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .pricing-tiers {
                grid-template-columns: 1fr;
            }

            .pricing-section h2 {
                font-size: 1.8rem;
            }
        }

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

            .cupcake-flavours,
            .pricing-section {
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
                <a href="cakes.php" class="active">Cakes</a>
                <a href="cupcakes.php">Cupcakes</a>
                <a href="gallery.php">Gallery</a>
                <a href="contact.php">Contact</a>
                <a href="order-cake.php" class="orderbtn">Pre-Booking</a>
            </nav>

        </div>
    </header>
    <br><br><br><br>
    <section class="cupcakes">
        <h1>Our Signature Cakes</h1>

        <div class="cupcake-gallery">
            <div class="cupcake-item">
                <img src="raspberry.jpg" alt="Raspberry Swirl Cupcake">
                <div class="cupcake-caption">Raspberry Swirl</div>
            </div>
            <div class="cupcake-item">
                <img src="cakechoco.jfif" alt="Chocolate Rose Cupcake">
                <div class="cupcake-caption">Chocolate Rose</div>
            </div>
            <div class="cupcake-item">
                <img src="floral.jpg" alt="Floral Cupcake">
                <div class="cupcake-caption">Floral Delight</div>
            </div>
            <div class="cupcake-item">
                <img src="assorted.jpg" >
                <div class="cupcake-caption">Assorted Collection</div>
            </div>
             <div class="cupcake-item">
                <img src="caraamal.jpg" >
                <div class="cupcake-caption">Caramel Crunch</div>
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


        <section class="pricing-section">
            <div class="container">
                <h2><i class="fas fa-tags"></i> Pricing</h2>
                <p>Our cupcakes are made fresh daily with premium ingredients. Custom orders available for special occasions.</p>

                <div class="pricing-tiers">
                    <div class="pricing-tier">
                        <h3>1 Tier Cakes</h3>
                        <ul class="price-list">
                            <li>
                                <span class="size">6" (serves 10-12)</span>
                                <span class="price">Rs 3000-3400</span>
                            </li>
                            <li>
                                <span class="size">8" (serves 20-25)</span>
                                <span class="price">Rs 3500-4500</span>
                            </li>
                            <li>
                                <span class="size">10" (serves 30-40)</span>
                                <span class="price">$4000-6000</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pricing-tier">
                        <h3>2 Tier Cakes</h3>
                        <ul class="price-list">
                            <li>
                                <span class="size">6"+8" (serves 45)</span>
                                <span class="price">Rs 10000</span>
                                <span class="note">+Rs 300 for two chocolate decorations</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pricing-tier">
                        <h3>3 Tier Cakes</h3>
                        <ul class="price-list">
                            <li>
                                <span class="size">6"+8"+10" (serves 70)</span>
                                <span class="price">Rs 12000</span>
                                <span class="note">+Rs 400 for two chocolate decorations</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pricing-tier">
                        <h3>Specialty Cakes</h3>
                        <ul class="price-list">
                            <li>
                                <span class="size">4" (serves 8-10)</span>
                                <span class="price">Rs 15000-17500</span>
                                <span class="note">Premium three-layer cakes with special fillings</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="pricing-notes">
                    <p><strong>Please note:</strong></p>
                    <ul>
                        <li>All prices are starting prices and may vary based on design complexity</li>
                        <li>48 hours notice required for all orders</li>
                        <li>Delivery available for an additional fee</li>
                    </ul>
                </div>
            </div>
        </section>


        <div class="cta-section">
            <h2>Ready to Order?</h2>
            <p>Place your cupcake order today for pickup or delivery!</p>
            <a href="order-cake.php" class="cta-button">Order Now</a>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-main">
            <div class="footer-logo-contact">
                <img
                    class="footer-logo"
                    src="cremeLayerslogo.png"
                    alt="CremeLayers Logo" />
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

                <a href="">
                    <i class="fa-brands fa-instagram icon"></i>
                </a>

                <a href="">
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