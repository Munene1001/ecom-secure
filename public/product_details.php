<?php
require_once __DIR__ . '/../utilities.php';

$id = (int)($_GET['id'] ?? 0);

// fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found");
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo e($product['name']); ?> - Details</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }
    .product-box {
      display: flex;
      gap: 30px;
      align-items: flex-start;
    }
    .product-box img {
      width: 350px;
      height: 280px;
      object-fit: cover;
      border-radius: 8px;
    }
    .details {
      flex: 1;
    }
    .details h1 {
      margin: 0 0 10px;
      color: #0e4baf;
    }
    .details p {
      color: #555;
      line-height: 1.6;
    }
    .price {
      margin: 20px 0;
      font-size: 20px;
      font-weight: bold;
      color: #0056b3;
    }
    form {
      margin-top: 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    input[type="text"], input[type="number"] {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }
    button {
      background: #0e62d0;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
    }
    button:hover {
      background: #084ea6;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="product-box">
      <?php if ($product['image_path']): ?>
        <img src="/ecom-secure/admin/uploads/<?php echo e($product['image_path']); ?>" alt="<?php echo e($product['name']); ?>">
      <?php else: ?>
        <img src="/ecom-secure/public/assets/img/no-image.png" alt="No image">
      <?php endif; ?>

      <div class="details">
        <h1><?php echo e($product['name']); ?></h1>
        <p><?php echo e($product['description']); ?></p>
        <div class="price">KES <?php echo e(number_format($product['price'],2)); ?></div>

        <form method="post" action="process_payment.php">
          <input type="hidden" name="product_id" value="<?php echo e($product['id']); ?>">
          <input type="hidden" name="amount" value="<?php echo e($product['price']); ?>">

          <input type="text" name="customer_name" placeholder="Your Name" required>
          <input type="text" name="customer_email" placeholder="Your Email" required>
          <input type="number" name="quantity" value="1" min="1" required>

          <button type="submit">Pay Now</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
