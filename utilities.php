<?php
// utilities.php
ini_set('session.save_path', 'C:\xampp\tmp'); // ✅ force sessions to be stored

session_start();

// Database connection
$dsn = 'mysql:host=127.0.0.1;dbname=ecom_secure;charset=utf8mb4';
$db_user = 'root';            // ✅ change if using another MySQL user
$db_pass = '';                // ✅ set your MySQL password if any

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// 🔹 Escape output (XSS protection)
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// 🔹 Check login
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

// 🔹 Check if current user is admin
function is_admin() {
    return (is_logged_in() && ($_SESSION['role'] ?? '') === 'admin');
}

// 🔹 Require login (redirect to login if not logged in)
function require_login() {
    if (!is_logged_in()) {
        header("Location: /ecom-secure/public/login.php");
        exit;
    }
}

// 🔹 Require admin role (deny access if not admin)
function require_admin() {
    if (!is_admin()) {
        die("Access denied: Admins only");
    }
}

// 🔹 CSRF tokens (optional but secure)
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check($token) {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
