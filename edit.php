<?php
require_once "auth.php";
require_login();
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit("Invalid task ID."); }
$stmt = $conn->prepare("SELECT id,title,description,status FROM tasks WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION["user_id"]]);
$task = $stmt->fetch();
if (!$task) { http_response_code(404); exit("Task not found."); }
$statuses = ["Pending","In Progress","Completed"];
$error = $_SESSION["edit_error"] ?? ""; unset($_SESSION["edit_error"]);
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Task</title><link rel="stylesheet" href="style.css"></head><body><main class="auth card"><h1>Edit Task</h1><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post" action="update.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$task["id"]?>"><label>Task title</label><input name="title" maxlength="150" required value="<?=e($task["title"])?>"><label>Description</label><textarea name="description" rows="4"><?=e($task["description"])?></textarea><label>Status</label><select name="status"><?php foreach($statuses as $s): ?><option value="<?=e($s)?>" <?=$task["status"]===$s?"selected":""?>><?=e($s)?></option><?php endforeach; ?></select><button>Save Changes</button><a class="button secondary" href="index.php">Cancel</a></form></main></body></html>
