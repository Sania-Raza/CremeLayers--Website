<?php
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name              = $_POST["name"] ?? '';
    $email             = $_POST["email"] ?? '';
    $phone             = $_POST["phone"] ?? '';
    $address           = $_POST["address"] ?? '';
    $event_date        = $_POST["event_date"] ?? '';
    $occasion          = $_POST["occasion"] ?? '';
    $tier              = $_POST["tier"] ?? '';
    $flavour           = $_POST["flavour"] ?? '';
    $cake_description  = $_POST["cake_description"] ?? '';

    $imageName = "";
    if (isset($_FILES["reference_image"]) && $_FILES["reference_image"]["error"] == 0) {
        $imageName = basename($_FILES["reference_image"]["name"]);
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        move_uploaded_file($_FILES["reference_image"]["tmp_name"], $targetDir . $imageName);
    }

    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($phone)) $errors[] = 'Phone is required';
    if (empty($address)) $errors[] = 'Address is required';
    if (empty($event_date)) $errors[] = 'Event date is required';
    if (empty($occasion)) $errors[] = 'Occasion type is required';
    if (empty($tier)) $errors[] = 'Cake tier is required';
    if (empty($flavour)) $errors[] = 'Flavour is required';
    if (empty($cake_description)) $errors[] = 'Cake description is required';

    if (empty($errors)) {
        
        $sql = "
            INSERT INTO orders 
            (name, email, phone, address, event_date, occasion, tier, flavour, cake_description, reference_image)
            VALUES ('$name','$email','$phone','$address','$event_date','$occasion','$tier','$flavour','$cake_description','$imageName'
            )
        ";

        if (mysqli_query($conn, $sql)) {
            header("Location: order-cake.php?success=1");
            exit();
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Cake - CremeLayers</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="ordercake.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>

    /* Order Cake Specific Styles */
main {
    margin-top: 150px;
    padding: 0 20px;
}

.order_section {
    max-width: 900px;
    margin: 0 auto 50px;
     background-color: gainsboro;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
}

.order_section h1 {
    font-family: 'Playfair Display', serif;
    color: #815743;
    text-align: center;
    margin-bottom: 30px;
    font-size: 2.2rem;
    border-bottom: 2px solid #d6bf9e;
    padding-bottom: 15px;
}

.order_section h2 {
    font-family: 'Playfair Display', serif;
    color: #815743;
    margin: 30px 0 15px 0;
    font-size: 1.5rem;
}

.order-form {
    display: grid;
    gap: 20px; 
      

}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: 500;
    color: #36322f;
    margin-bottom: 8px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 60%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.radio-group, .checkbox-group {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.radio-option, .checkbox-option {
    display: flex;
    align-items: center;
}

.radio-option input, .checkbox-option input {
    width: auto;
    margin-right: 8px;
}

.file-upload {
    border: 1px dashed #ddd;
    padding: 20px;
    text-align: center;
    border-radius: 5px;
    background: #f9f9f9;
}

.file-upload input {
    display: none;
}

.file-upload label {
    display: inline-block;
    padding: 8px 15px;
    background: #815743;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

.file-upload label:hover {
    background: #6a4535;
}

.file-name {
    margin-top: 10px;
    font-size: 0.9rem;
    color: #666;
}

.submit-btn {
    background: #ad875d;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 5px;
    font-size: 1.1rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s;
    margin-top: 20px;
    width: 100%;
}

.submit-btn:hover {
    background: #815743;
}

.form-note {
    font-size: 0.9rem;
    color: #666;
    margin-top: 5px;
    font-style: italic;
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
    
    .order_section {
        padding: 30px 20px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
    }
}

@media (max-width: 480px) {
    main {
        margin-top: 100px;
    }
    
    .order_section h1 {
        font-size: 1.8rem;
    }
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
          <a href="gallery.php">Gallery</a>
          <a href="contact.php">Contact</a>
          <a href="order-cake.php" class="orderbtn active" >Pre-Booking</a>
        </nav>
      </div>
    </header>
    <main>
        <section class="order_section">
            <h1>Order Cake</h1>
            <p style="text-align: center; margin-bottom: 30px;">Choose your cake configuration</p>
            
            <?php if(isset($errors) && !empty($errors)): ?>
                <div class="form-error"><?php echo implode('<br>', $errors); ?></div>
            <?php elseif(isset($_GET['success'])): ?>
                <div class="form-success">Thank you! Your order has been submitted. We'll contact you soon to confirm details.</div>
            <?php endif; ?>
            
            <form class="order-form" action="order-cake.php" method="POST" enctype="multipart/form-data">
                <h2>Your Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Your Name*</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email*</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Your Phone*</label>
                        <input type="text" id="phone" name="phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="address">Address*</label>
                        <input type="text" id="address" name="address" required value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                    </div>
                </div>
                
                <h2>Event Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date">Event Date*</label>
                        <input type="date" id="event_date" name="event_date" required value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>">
                        <p class="form-note">TAKING ORDERS 2 WEEKS IN ADVANCE - Last minute orders by exception only</p>
                    </div>
                    <div class="form-group">
                        <label for="occasion">Type of Occasion*</label>
                        <select id="occasion" name="occasion" required>
                            <option value="">-- Please choose an option --</option>
                            <option value="Birthday" <?php echo (isset($_POST['occasion']) && $_POST['occasion'] === 'Birthday') ? 'selected' : ''; ?>>Birthday</option>
                            <option value="Wedding" <?php echo (isset($_POST['occasion']) && $_POST['occasion'] === 'Wedding') ? 'selected' : ''; ?>>Wedding</option>
                            <option value="Anniversary" <?php echo (isset($_POST['occasion']) && $_POST['occasion'] === 'Anniversary') ? 'selected' : ''; ?>>Anniversary</option>
                            <option value="Baby Shower" <?php echo (isset($_POST['occasion']) && $_POST['occasion'] === 'Baby Shower') ? 'selected' : ''; ?>>Baby Shower</option>
                            <option value="Graduation" <?php echo (isset($_POST['occasion']) && $_POST['occasion'] === 'Graduation') ? 'selected' : ''; ?>>Graduation</option>
                            <option value="Other" <?php echo (isset($_POST['occasion']) && $_POST['occasion'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <h2>Cake Details</h2>
                <div class="form-group">
                    <label>Cake Tier*</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="tier" value="1-tier" required <?php echo (isset($_POST['tier']) && $_POST['tier'] === '1-tier') ? 'checked' : ''; ?>>
                            1-tier
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="tier" value="2-tier" <?php echo (isset($_POST['tier']) && $_POST['tier'] === '2-tier') ? 'checked' : ''; ?>>
                            2-tier
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="tier" value="3-tier" <?php echo (isset($_POST['tier']) && $_POST['tier'] === '3-tier') ? 'checked' : ''; ?>>
                            3-tier
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="flavour">Flavour*</label>
                    <select id="flavour" name="flavour" required>
                        <option value="">-- Please choose a flavour --</option>
                        <option value="Soft Vanilla Sponge" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Soft Vanilla Sponge') ? 'selected' : ''; ?>>Soft Vanilla Sponge</option>
                        <option value="Lemon Drizzle" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Lemon Drizzle') ? 'selected' : ''; ?>>Lemon Drizzle</option>
                        <option value="Rich Chocolate" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Rich Chocolate') ? 'selected' : ''; ?>>Rich Chocolate</option>
                        <option value="Chocolate Biscuit" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Chocolate Biscuit') ? 'selected' : ''; ?>>Chocolate Biscuit</option>
                        <option value="Vanilla Raspberry" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Vanilla Raspberry') ? 'selected' : ''; ?>>Vanilla Raspberry</option>
                        <option value="Chocolate Raspberry" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Chocolate Raspberry') ? 'selected' : ''; ?>>Chocolate Raspberry</option>
                        <option value="Carrot & Pecan" <?php echo (isset($_POST['flavour']) && $_POST['flavour'] === 'Carrot & Pecan') ? 'selected' : ''; ?>>Carrot & Pecan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="cake_description">Cake Description*</label>
                    <textarea id="cake_description" name="cake_description" required><?php echo htmlspecialchars($_POST['cake_description'] ?? ''); ?></textarea>
                    <p class="form-note">Please describe your desired cake design, colors, decorations, etc.</p>
                </div>
                
                <div class="form-group">
                    <label>Upload Reference Image (optional)</label>
                    <div class="file-upload">
                        <input type="file" id="reference_image" name="reference_image" accept="image/*">
                        <label for="reference_image">Choose File</label>
                        <div class="file-name" id="file-name">No file chosen</div>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">ORDER CAKE</button>
            </form>
        </section>
    </main>

    <script>
        // Display selected file name
        document.getElementById('reference_image').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'No file chosen';
            document.getElementById('file-name').textContent = fileName;
        });
    </script>
    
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
         <a href="" >
           <i class="fa-brands fa-instagram icon"></i>
          </a>

          <a href="" >
            <i class="fa-brands fa-whatsapp icon"></i>
          </a>
        </div>
        <div class="footer-location">
          <!-- <span>Karachi</span><br /> -->
          <br>
          <span>Gulshan e Iqbal, Karachi</span>
        </div>
      </div>
      <div class="footer-credit">
        © CremeLayers 2025 - All Rights Reserved | Website by Sania Raza
      </div>
    </footer>
</body>
</html>