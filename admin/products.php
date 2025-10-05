<?php
require_once __DIR__ . '/../utilities.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Products</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 20px;
    }
    h1 {
      color: #0e62d0;
      margin-bottom: 15px;
    }
    a {
      color: #0e62d0;
      font-weight: 600;
      text-decoration: none;
      margin-right: 10px;
    }
    a:hover {
      text-decoration: underline;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }
    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #e0e0e0;
    }
    th {
      background: #0e62d0;
      color: #fff;
    }
    tr:hover {
      background: #f1f6ff;
    }
    img {
      max-width: 80px;
      border-radius: 6px;
    }
  </style>
</head>
<body>
  <h1>Products</h1>
  <a href="add_product.php">➕ Add Product</a> | 
  <a href="dashboard.php">⬅ Back to Dashboard</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Price</th>
      <th>Category</th>
      <th>Actions</th>
    </tr>
    <?php foreach($products as $p): ?>
      <tr>
        <td><?php echo e($p['id']); ?></td>
        <td>
          <?php if (!empty($p['image_path'])): ?>
            <img src="uploads/<?php echo e($p['image_path']); ?>" alt="<?php echo e($p['name']); ?>">
          <?php else: ?>
            <em>No image</em>
          <?php endif; ?>
        </td>
        <td><?php echo e($p['name']); ?></td>
        <td>$<?php echo e(number_format($p['price'], 2)); ?></td>
        <td><?php echo e($p['category']); ?></td>
        <td>
          <a href="edit_product.php?id=<?php echo $p['id']; ?>">✏ Edit</a> | 
          <a href="delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete this product?');">🗑 Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
