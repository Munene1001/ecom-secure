<?php
require_once __DIR__ . '/../utilities.php';

require_admin(); // only admins allowed
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/ecom-secure/public/assets/css/style.css">
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
      color: #222;
    }
    header {
      background: #0e62d0;
      color: #fff;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    header h1 {
      margin: 0;
      font-size: 26px;
    }
    main {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }
    .welcome {
      font-size: 18px;
      margin-bottom: 20px;
      color: #444;
    }
    nav {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 10px;
    }
    nav a {
      text-decoration: none;
      background: #0e62d0;
      color: #fff;
      padding: 10px 16px;
      border-radius: 6px;
      font-weight: 600;
      transition: background 0.2s;
    }
    nav a:hover {
      background: #094a9a;
    }
    footer {
      text-align: center;
      padding: 15px;
      font-size: 14px;
      color: #555;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
  </header>

  <main>
    <p class="welcome">
      Hello, <strong><?php echo e($_SESSION['username']); ?></strong> 
      (<?php echo e($_SESSION['role']); ?>)
    </p>

    <nav>
      <a href="add_product.php">➕ Add Product</a>
      <a href="edit_product.php">✏️ Edit Product</a>
      <a href="delete_product.php">🗑️ Delete Product</a>
      <a href="/ecom-secure/public/logout.php">🚪 Logout</a>
    </nav>
  </main>

  <footer>
    &copy; <?php echo date('Y'); ?> Secure E-Commerce — Admin Panel
  </footer>
</body>
</html>
