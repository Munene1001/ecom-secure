<?php
require_once __DIR__ . '/../utilities.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: /ecom-secure/admin/dashboard.php");
            } else {
                header("Location: /ecom-secure/public/index.php");
            }
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login - Secure E-Commerce</title>
  <link rel="stylesheet" href="/ecom-secure/public/assets/css/style.css">
  <style>
    .auth-page {
      min-height: calc(100vh - 60px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 10px;
      background: #f4f7fb;
    }
    .auth-card {
      background: linear-gradient(180deg, #e8f0ff 0%, #d6e9ff 100%);
      border: 1px solid rgba(14, 71, 155, 0.12);
      box-shadow: 0 6px 18px rgba(14,71,155,0.08);
      border-radius: 10px;
      padding: 28px;
      width: 100%;
      max-width: 420px;
    }
    .auth-card h2 {
      margin: 0 0 14px;
      color: #0e4baf;
      text-align: center;
      font-size: 22px;
    }
    .form-row { margin-bottom: 12px; }
    .form-row label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #03376a;
    }
    .form-row input[type="text"],
    .form-row input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      border-radius: 6px;
      border: 1px solid #cfe2ff;
      background: #fff;
      box-sizing: border-box;
      font-size: 15px;
    }
    .auth-actions {
      margin-top: 12px;
      display: flex;
      gap: 10px;
      align-items: center;
      justify-content: space-between;
    }
    .btn-primary {
      background: #0e62d0;
      color: white;
      border: none;
      padding: 10px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }
    .btn-primary:hover { background: #084ea6; }
    .alt-link {
      color: #064a9b;
      text-decoration: none;
      font-size: 14px;
    }
    .alt-link:hover { text-decoration: underline; }
    .error {
      color: #b02a37;
      background: #ffdede;
      padding: 8px 10px;
      border-radius: 6px;
      margin-bottom: 12px;
      border: 1px solid rgba(176,42,55,0.15);
    }
  </style>
</head>
<body>
  <main class="auth-page">
    <div class="auth-card" role="region" aria-label="Login">
      <h2>Welcome back</h2>

      <?php if(!empty($error)): ?>
        <div class="error"><?php echo e($error); ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="form-row">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" required value="<?php echo e($_POST['username'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" required>
        </div>

        <div class="auth-actions">
          <button type="submit" class="btn-primary">Login</button>
          <a href="register.php" class="alt-link">No account? Register</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
