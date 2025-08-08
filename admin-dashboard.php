<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit();
}

include 'includes/db.php';

$section = $_GET['section'] ?? 'orders';
$section = in_array($section, ['orders', 'contacts']) ? $section : 'orders';

if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM orders WHERE id = $delete_id");
    header("Location: admin-dashboard.php?section=orders");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard - CremeLayers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="dashboard.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<body>
    <!-- Header -->
    <header class="header">
      <div class="header-main">
        <a href="index.html" class="logo-link">
          <img class="logo" src="cremeLayerslogo.png" alt="CremeLayers Logo" />
          <span class="site-title">CremeLayers</span>
        </a>
        
      </div>
    </header>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin-dashboard.php?section=orders" class="<?= $section === 'orders' ? 'active' : '' ?>">Orders</a>
        <a href="admin-dashboard.php?section=contacts" class="<?= $section === 'contacts' ? 'active' : '' ?>">Contacts</a>
        <a href="admin-logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <main class="main">
        <h1>Welcome, Admin</h1>

        <?php if ($section === 'orders'): ?>
            <h2>Manage Orders</h2>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
            if ($result && mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                    <tr>
                        <th>ID</th><th>Deliver Date</th><th>Name</th><th>Phone</th><th>cake_description</th><th>Flavour</th><th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['cake_description']) ?></td>
                            <td><?= htmlspecialchars($row['flavour']) ?></td>
                            <td class="actions">
                                <a href="?section=orders&view_id=<?= $row['id'] ?>">View</a>
                                <a href="?section=orders&delete_id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this order?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No orders found.</p>
            <?php endif; ?>

            <?php if (isset($_GET['view_id'])):
                $view_id = (int)$_GET['view_id'];
                $view_result = mysqli_query($conn, "SELECT * FROM orders WHERE id = $view_id");
                if ($view_result && mysqli_num_rows($view_result) === 1):
                    $order = mysqli_fetch_assoc($view_result); ?>
                    <section class="order-details">
                        <h3>Order Details</h3>
                        <p><strong>Name:</strong> <?= htmlspecialchars($order['name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                        <p><strong>Cake Description:</strong> <?= htmlspecialchars($order['cake_description']) ?></p>
                        <p><strong>Tier:</strong> <?= htmlspecialchars($order['tier']) ?></p>
                        <p><strong>Flavour:</strong> <?= htmlspecialchars($order['flavour']) ?></p>
                        
                    </section>
            <?php endif; endif; ?>

        <?php elseif ($section === 'contacts'): ?>
            <h2>Contact Messages</h2>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created_at DESC");
            if ($result && mysqli_num_rows($result) > 0): ?>
                <table>
                    <thead>
                    <tr>
                        <th>ID</th><th>Date</th><th>Name</th><th>Email</th><th>Phone</th><th>Message</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['message']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No contact messages found.</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
      <div class="footer-main">
        <div class="footer-logo-contact">
          <img class="footer-logo" src="cremeLayerslogo.png" alt="CremeLayers Logo" />
        <div class="footer-credit">
        © CremeLayers 2025 - All Rights Reserved | Website by Sania Raza
       </div>
        </div>
       
       
      </div>
      
    </footer>
</body>
</html>
