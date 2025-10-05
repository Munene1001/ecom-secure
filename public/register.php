<?php
require_once __DIR__ . '/../utilities.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'customer';  // Default role

    if ($username === '' || $email === '' || $password === '') {
        $error = "All fields are required (username, email, password)";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
        $stmt->execute([':e'=>$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered";
        } else {
            // Check if username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u LIMIT 1");
            $stmt->execute([':u'=>$username]);
            if ($stmt->fetch()) {
                $error = "Username already taken";
            } else {
                // Hash password & save
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password_hash, role) 
                    VALUES (:u, :e, :p, :r)
                ");
                $stmt->execute([
                    ':u'=>$username,
                    ':e'=>$email,
                    ':p'=>$hash,
                    ':r'=>$role
                ]);
                header("Location: login.php?registered=1");
                exit;
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register - Secure E-Commerce</title>
  <link rel="stylesheet" href="/ecom-secure/public/assets/css/style.css">
  <style>
    .auth-page { min-height: calc(100vh - 60px); display: flex; align-items: center; justify-content: center; padding: 30px 10px; background: #f4f7fb; }
    .auth-card { background: linear-gradient(180deg, #e8f0ff 0%, #d6e9ff 100%); border: 1px solid rgba(14, 71, 155, 0.12); box-shadow: 0 6px 18px rgba(14,71,155,0.08); border-radius: 10px; padding: 28px; width: 100%; max-width: 420px; }
    .auth-card h2 { margin: 0 0 14px; color: #0e4baf; text-align: center; font-size: 22px; }
    .form-row { margin-bottom: 12px; }
    .form-row label { display: block; font-size: 14px; margin-bottom: 6px; color: #03376a; }
    .form-row input[type="text"], .form-row input[type="email"], .form-row input[type="password"], .form-row select { width: 100%; padding: 10px 12px; border-radius: 6px; border: 1px solid #cfe2ff; background: #fff; box-sizing: border-box; font-size: 15px; }
    .auth-actions { margin-top: 12px; display: flex; gap: 10px; align-items: center; justify-content: space-between; }
    .btn-primary { background: #0e62d0; color: white; border: none; padding: 10px 14px; border-radius: 6px; cursor: pointer; font-weight: 600; }
    .btn-primary:hover { background: #084ea6; }
    .alt-link { color: #064a9b; text-decoration: none; font-size: 14px; }
    .alt-link:hover { text-decoration: underline; }
    .error { color: #b02a37; background: #ffdede; padding: 8px 10px; border-radius: 6px; margin-bottom: 12px; border: 1px solid rgba(176,42,55,0.15); }
    @media (max-width: 480px) { .auth-card { padding: 20px; } }
  </style>
</head>
<body>
  <main class="auth-page">
    <div class="auth-card" role="region" aria-label="Register">
      <h2>Create your account</h2>

      <?php if (!empty($_GET['registered'])): ?>
        <div class="error" style="background:#e6ffed;color:#145a29;border-color:rgba(20,90,41,0.12);">
          Registration successful — please <a href="login.php" class="alt-link">login</a>.
        </div>
      <?php endif; ?>

      <?php if(!empty($error)): ?>
        <div class="error"><?php echo e($error); ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="form-row">
          <label for="username">Username</label>
          <input id="username" name="username" type="text" required value="<?php echo e($_POST['username'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" required value="<?php echo e($_POST['email'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" required>
        </div>

        <div class="form-row">
          <label for="role">Role</label>
          <select id="role" name="role" required>
            <option value="customer" <?php if(($_POST['role'] ?? '')==='customer') echo 'selected'; ?>>Customer</option>
            <option value="admin" <?php if(($_POST['role'] ?? '')==='admin') echo 'selected'; ?>>Admin</option>
          </select>
        </div>

        <div class="auth-actions">
          <button type="submit" class="btn-primary">Sign up</button>
          <a href="login.php" class="alt-link">Already have an account? Login</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
