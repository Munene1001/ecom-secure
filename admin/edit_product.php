<?php
require_once __DIR__ . '/../utilities.php';
require_admin();

// fetch product
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found");
}

// handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    $image_path = $product['image_path']; // keep old image by default

    // check if new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $target_dir = __DIR__ . "/uploads/";

        // create uploads directory if missing
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // delete old image if it exists
            if ($product['image_path'] && file_exists($target_dir . $product['image_path'])) {
                unlink($target_dir . $product['image_path']);
            }
            $image_path = $filename;
        }
    }

    $stmt = $pdo->prepare("UPDATE products 
                           SET name=:name, description=:description, price=:price, category=:category, image_path=:image 
                           WHERE id=:id");
    $stmt->execute([
        ':name'=>$name,
        ':description'=>$description,
        ':price'=>$price,
        ':category'=>$category,
        ':image'=>$image_path,
        ':id'=>$id
    ]);
    header("Location: products.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Product</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
    }
    .card {
      background: #fff;
      padding: 30px;
      margin-top: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
    }
    h1 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #0e4baf;
      text-align: center;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
    }
    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group input[type="file"],
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #cfe2ff;
      font-size: 15px;
      box-sizing: border-box;
    }
    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }
    .current-image {
      margin-top: 8px;
    }
    .current-image img {
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .btn-primary {
      background: #0e62d0;
      color: white;
      border: none;
      padding: 12px 18px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      width: 100%;
    }
    .btn-primary:hover {
      background: #084ea6;
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Edit Product</h1>
    <form method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label for="name">Name</label>
        <input id="name" name="name" value="<?php echo e($product['name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?php echo e($product['description']); ?></textarea>
      </div>

      <div class="form-group">
        <label for="price">Price</label>
        <input id="price" type="number" step="0.01" name="price" value="<?php echo e($product['price']); ?>" required>
      </div>

      <div class="form-group">
        <label for="category">Category</label>
        <input id="category" name="category" value="<?php echo e($product['category']); ?>">
      </div>

      <div class="form-group">
        <label for="image">Image</label>
        <input id="image" type="file" name="image" accept="image/*">
        <?php if($product['image_path']): ?>
          <div class="current-image">
            <p>Current:</p>
            <img src="uploads/<?php echo e($product['image_path']); ?>" width="120">
          </div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn-primary">Update Product</button>
    </form>
  </div>
</body>
</html>
