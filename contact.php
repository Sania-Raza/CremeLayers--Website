<?php
require_once 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Simple validation
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $message = trim($_POST['message'] ?? '');

  $errors = [];
  if (!$name) $errors[] = 'Name is required.';
  if (!$email) $errors[] = 'Email is required.';
  if (!$message) $errors[] = 'Message is required.';

  if (empty($errors)) {
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $name, $email, $phone, $message);
    $stmt->execute();
    $stmt->close();
    header('Location: contact.php?success=1');
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - CremeLayers</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* Contact Page Specific Styles */
    main {
      margin-top: 150px; /* Adjusted for fixed header */
      padding: 0 20px;
    }
    
    .contact-section {
      max-width: 800px;
      margin: 0 auto 50px;
      background-color: gainsboro;
      padding: 40px;
      border-radius: 10px;

      box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    }
    
    .contact-section h1 {
      font-family: 'Playfair Display', serif;
      color: #815743;
      text-align: center;
      margin-bottom: 30px;
      font-size: 2.2rem;
    }
    
    .contact-form {
      display: grid;
      gap: 20px;
      margin-right: 40px;
    }
    
    .contact-form label {
      font-weight: 500;
      color: #36322f;
      display: block;
      margin-bottom: 5px;
    }
    
    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-family: 'Poppins', sans-serif;
      font-size: 1rem;
    }
    
    .contact-form textarea {
      min-height: 150px;
      resize: vertical;
    }
    
    .contact-form button {
      background:rgb(109, 74, 34);
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 5px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      

    }
    
    .contact-form button:hover {
      background: #815743;
    }
    
    .form-error,
    .form-success {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 5px;
      text-align: center;
    }
    
    .form-error {
      background: #ffebee;
      color: #c62828;
      border: 1px solid #ef9a9a;
    }
    
    .form-success {
      background: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #a5d6a7;
    }
    
    @media (max-width: 768px) {
      main {
        margin-top: 120px;
      }
      
      .contact-section {
        padding: 30px 20px;
      }
    }
    
    @media (max-width: 480px) {
      main {
        margin-top: 100px;
      }
      
      .contact-section h1 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="header-main">
      <a href="index.html" class="logo-link">
        <img class="logo" src="cremeLayerslogo.png" alt="CremeLayers Logo">
        <span class="site-title">CremeLayers</span>
      </a>
      <nav class="nav">
        <a href="index.html">Home</a>
        <a href="cakes.php">Cakes</a>
        <a href="cupcakes.php">Cupcakes</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php" class="active">Contact</a>
        <a href="order-cake.php" class="orderbtn">Pre-Booking</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="contact-section">
      <h1>Contact Us</h1>
      <?php if(isset($errors) && $errors): ?>
        <div class="form-error"><?php echo implode('<br>', $errors); ?></div>
      <?php elseif(isset($_GET['success'])): ?>
        <div class="form-success">Thank you! We've received your message and will respond soon.</div>
      <?php endif; ?>
      <form class="contact-form" action="contact.php" method="POST">
        <div>
          <label for="name">Name</label>
          <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        
        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        
        <div>
          <label for="phone">Phone</label>
          <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>
        
        <div>
          <label for="message">Message</label>
          <textarea id="message" name="message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
        </div>
        
        <button type="submit">Send Message</button>
      </form>
    </section>
  </main>

  <footer class="footer">
    <div class="footer-main">
      <div class="footer-logo-contact">
        <img class="footer-logo" src="cremeLayerslogo.png" alt="CremeLayers Logo">
        <div>
          <span>033 123 4567</span><br>
          <span>info@cremelayers.com</span>
        </div>
      </div>
      <div class="footer-links">
        <a href="privacy-policy.html">Privacy Policy</a>
        <a href="contact.html">Contact</a>
        <a href="#" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a>
      </div>
      <div class="footer-location">
        <span>Karachi<br>Gulshan e Iqbal, Karachi</span>
      </div>
    </div>
    <div class="footer-credit">
      © CremeLayers 2025 - All Rights Reserved | Website by Sania Raza
    </div>
  </footer>
</body>
</html>