<?php
require_once __DIR__ . '/../utilities.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = trim($_POST['category']);
    $image_path = null;

    if (!empty($_FILES['image']['name'])) {
        $target_dir = __DIR__ . "/uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, image_path) 
                           VALUES (:name,:description,:price,:category,:image)");
    $stmt->execute([
        ':name'=>$name,
        ':description'=>$description,
        ':price'=>$price,
        ':category'=>$category,
        ':image'=>$image_path
    ]);
    header("Location: products.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Product</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
    }
    header {
      background: #0e62d0;
      color: #fff;
      padding: 20px;
      text-align: center;
      font-size: 22px;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    main {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }
    h1 {
      margin-top: 0;
      text-align: center;
      color: #0e4baf;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    label {
      display: flex;
      flex-direction: column;
      font-weight: 500;
      color: #03376a;
      font-size: 14px;
    }
    input, textarea, select {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #cfe2ff;
      font-size: 15px;
    }
    textarea {
      resize: vertical;
      min-height: 80px;
    }
    button {
      background: #0e62d0;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      font-weight: 600;
      transition: background 0.2s;
    }
    button:hover {
      background: #094a9a;
    }
  </style>
</head>
<body>
  <header>Add Product</header>
  <main>
    <h1>New Product</h1>
    <form method="post" enctype="multipart/form-data">
      <label>Name:
        <input name="name" required>
      </label>

      <label>Description:
        <textarea name="description"></textarea>
      </label>

      <label>Price:
        <input type="number" step="0.01" name="price" required>
      </label>

      <label>Category:
        <input name="category">
      </label>

      <label>Image:
        <input type="file" name="image">
      </label>

      <button type="submit">➕ Add Product</button>
    </form>
  </main>
</body>
</html>
