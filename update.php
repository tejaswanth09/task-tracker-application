<?php
require_once "auth.php";
require_login();
if ($_SERVER["REQUEST_METHOD"] !== "POST") { http_response_code(405); exit("Method not allowed."); }
verify_csrf();
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$status = $_POST["status"] ?? "Pending";
$allowed = ["Pending","In Progress","Completed"];
if (!$id || $title === "" || mb_strlen($title) > 150 || !in_array($status, $allowed, true)) {
    $_SESSION["edit_error"] = "Please enter a valid title and status.";
    header("Location: edit.php?id=".(int)$id); exit;
}
$stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, status=? WHERE id=? AND user_id=?");
$stmt->execute([$title,$description,$status,$id,$_SESSION["user_id"]]);
if ($stmt->rowCount() === 0) {
    $check = $conn->prepare("SELECT id FROM tasks WHERE id=? AND user_id=?");
    $check->execute([$id,$_SESSION["user_id"]]);
    if (!$check->fetch()) { http_response_code(404); exit("Task not found."); }
}
header("Location: index.php?updated=1"); exit;
