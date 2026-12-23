<?php
require_once "auth.php";
require_login();
if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); exit("Method not allowed."); }
verify_csrf();
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit("Invalid task ID."); }
$stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
$stmt->execute([$id,$_SESSION["user_id"]]);
if ($stmt->rowCount() === 0) { http_response_code(404); exit("Task not found or you do not have permission."); }
header("Location: index.php?deleted=1"); exit;
