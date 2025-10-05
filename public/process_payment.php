<?php
require_once __DIR__ . '/../utilities.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $fullname   = $_POST['fullname'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $ref        = $_POST['payment_ref'];
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Payment Confirmation</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 700px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
    h1 {
      color: #0e62d0;
      margin-bottom: 15px;
    }
    p {
      font-size: 16px;
      color: #444;
      line-height: 1.6;
    }
    .highlight {
      font-weight: bold;
      color: #0e4baf;
    }
    .success-icon {
      font-size: 60px;
      color: #28a745;
      margin-bottom: 15px;
    }
    .btn-back {
      display: inline-block;
      margin-top: 25px;
      padding: 12px 22px;
      background: #0e62d0;
      color: #fff;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s;
    }
    .btn-back:hover {
      background: #084ea6;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="success-icon">✔</div>
    <h1>Payment Successful</h1>
    <p>Thank you, <span class="highlight"><?php echo e($fullname); ?></span>.</p>
    <p>Your order for product <span class="highlight">#<?php echo e($product_id); ?></span> has been received.</p>
    <p>A confirmation has been sent to <span class="highlight"><?php echo e($email); ?></span>.</p>
    <p>We will contact you at <span class="highlight"><?php echo e($phone); ?></span> if needed.</p>
    <p>Reference Code: <span class="highlight"><?php echo e($ref); ?></span></p>
    
    <a href="index.php" class="btn-back">← Continue Shopping</a>
  </div>
</body>
</html>
