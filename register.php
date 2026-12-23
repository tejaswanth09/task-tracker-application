<?php
require_once "auth.php";
if (!empty($_SESSION["user_id"])) { header("Location: index.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = "Enter your name, a valid email, and a password of at least 8 characters.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header("Location: login.php?registered=1"); exit;
        } catch (PDOException $ex) {
            $error = "That email may already be registered.";
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Register</title><link rel="stylesheet" href="style.css"></head><body><main class="auth card"><h1>Create account</h1><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Name</label><input name="name" required maxlength="100"><label>Email</label><input type="email" name="email" required><label>Password (min. 8 characters)</label><input type="password" name="password" minlength="8" required><button>Create account</button></form><p>Already registered? <a href="login.php">Login</a></p></main></body></html>
