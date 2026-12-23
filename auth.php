<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/db.php";

function require_login(): void {
    if (empty($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}
function csrf_token(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}
function verify_csrf(): void {
    $sent = $_POST["csrf_token"] ?? "";
    if (!$sent || !hash_equals($_SESSION["csrf_token"] ?? "", $sent)) {
        http_response_code(403);
        exit("Invalid request token. Please go back and try again.");
    }
}
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
