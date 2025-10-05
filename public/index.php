<?php
require_once __DIR__ . '/../utilities.php';

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT id, name, description, price, category, image_path 
        FROM products WHERE 1";

if ($q !== '') {
    $sql .= " AND (name LIKE :q OR description LIKE :q)";
    $params[':q'] = "%$q%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Products</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 1100px;
      margin: 40px auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .page-title {
      text-align: center;
      color: #0056b3;
      margin-bottom: 20px;
      font-size: 28px;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      flex-wrap: wrap;
      gap: 10px;
    }
    .search-form input {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
    }
    .search-form button {
      padding: 8px 14px;
      margin-left: 6px;
      border: none;
      background: #0056b3;
      color: white;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
    }
    .search-form button:hover {
      background: #003d80;
    }
    .auth-links {
      font-size: 14px;
    }
    .auth-links span {
      margin-right: 12px;
      color: #444;
    }
    .auth-links a {
      margin-left: 12px;
      color: #0056b3;
      text-decoration: none;
      font-weight: bold;
    }
    .auth-links a:hover {
      text-decoration: underline;
    }
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }
    .product-card {
      background: #fafafa;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 15px;
      text-align: center;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }
    .product-card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    .product-card h3 {
      color: #333;
      margin: 10px 0 6px;
      font-size: 18px;
    }
    .product-card p {
      color: #666;
      font-size: 14px;
      margin: 0;
    }
    .product-card .price {
      color: #0056b3;
      font-weight: bold;
      margin-top: 10px;
      font-size: 16px;
    }
    .view-btn {
      display: inline-block;
      margin-top: 12px;
      padding: 8px 14px;
      background: #0e62d0;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      transition: background 0.2s ease;
    }
    .view-btn:hover {
      background: #084ea6;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="page-title">Our Products</h1>

    <div class="top-bar">
      <form method="get" class="search-form">
        <input name="q" placeholder="Search products..." value="<?php echo e($q); ?>">
        <button type="submit">Search</button>
      </form>

      <div class="auth-links">
        <?php if(is_logged_in()): ?>
          <span>Hello, <?php echo e($_SESSION['username']); ?></span>
          <a href="/ecom-secure/public/logout.php">Logout</a>
        <?php else: ?>
          <a href="/ecom-secure/public/login.php">Login</a>
          <a href="/ecom-secure/public/register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="product-grid">
      <?php if (count($products) > 0): ?>
        <?php foreach($products as $p): ?>
          <div class="product-card">
            <?php if($p['image_path']): ?>
              <img src="/ecom-secure/admin/uploads/<?php echo e($p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
            <?php else: ?>
              <img src="/ecom-secure/public/assets/img/no-image.png" alt="No image">
            <?php endif; ?>
            <h3><?php echo e($p['name']); ?></h3>
            <p><?php echo e(substr($p['description'],0,80)); ?>...</p>
            <p class="price">KES <?php echo e(number_format($p['price'],2)); ?></p>
            <a href="product_details.php?id=<?php echo $p['id']; ?>" class="view-btn">View Details</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="text-align:center; color:#777;">No products found.</p>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
