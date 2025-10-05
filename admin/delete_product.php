<?php
require_once __DIR__ . '/../utilities.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm'])) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
    header("Location: products.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Delete Product</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
      max-width: 400px;
      text-align: center;
    }
    h1 {
      font-size: 22px;
      margin-bottom: 15px;
      color: #b02a37;
    }
    p {
      color: #444;
      margin-bottom: 20px;
    }
    .actions {
      display: flex;
      justify-content: center;
      gap: 10px;
    }
    .btn {
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
      font-weight: 600;
    }
    .btn-danger {
      background: #b02a37;
      color: white;
    }
    .btn-danger:hover {
      background: #8b1f2a;
    }
    .btn-secondary {
      background: #ccc;
      color: #222;
    }
    .btn-secondary:hover {
      background: #aaa;
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Delete Product?</h1>
    <p>Are you sure you want to delete this product? This action cannot be undone.</p>
    <form method="post">
      <div class="actions">
        <button type="submit" name="confirm" value="1" class="btn btn-danger">Yes, Delete</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>
