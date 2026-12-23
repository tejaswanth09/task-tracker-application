<?php
require_once "auth.php";
require_login();
$message = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    if ($title === "") {
        $error = "Task title is required.";
    } elseif (mb_strlen($title) > 150) {
        $error = "Task title must be 150 characters or fewer.";
    } else {
        $stmt = $conn->prepare("INSERT INTO tasks (user_id,title,description,status) VALUES (?,?,?,'Pending')");
        $stmt->execute([$_SESSION["user_id"], $title, $description]);
        header("Location: index.php?added=1"); exit;
    }
}
if (isset($_GET["added"])) $message = "Task added successfully.";
if (isset($_GET["updated"])) $message = "Task updated successfully.";
if (isset($_GET["deleted"])) $message = "Task deleted successfully.";

$q = trim($_GET["q"] ?? "");
$status = $_GET["status"] ?? "";
$sql = "SELECT id,title,description,status,created_at FROM tasks WHERE user_id = ?";
$params = [$_SESSION["user_id"]];
if ($q !== "") { $sql .= " AND title LIKE ?"; $params[] = "%".$q."%"; }
$allowed = ["Pending","In Progress","Completed"];
if (in_array($status, $allowed, true)) { $sql .= " AND status = ?"; $params[] = $status; }
$sql .= " ORDER BY created_at DESC, id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Task Tracker</title><link rel="stylesheet" href="style.css"></head><body>
<header class="top"><div><strong>My Task Tracker</strong><span>Welcome, <?=e($_SESSION["user_name"] ?? "User")?></span></div><form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="secondary">Logout</button></form></header>
<main class="container">
<?php if($message): ?><p class="success"><?=e($message)?></p><?php endif; ?><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?>
<section class="card"><h2>Add a task</h2><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Task title</label><input name="title" maxlength="150" required><label>Description</label><textarea name="description" rows="3"></textarea><button>Add Task</button></form></section>
<section class="card"><h2>My Tasks</h2><form class="filters" method="get"><input name="q" placeholder="Search by title" value="<?=e($q)?>"><select name="status"><option value="">All statuses</option><?php foreach($allowed as $s): ?><option value="<?=e($s)?>" <?=$status===$s?"selected":""?>><?=e($s)?></option><?php endforeach; ?></select><button>Search / Filter</button><a class="button secondary" href="index.php">Clear</a></form>
<?php if(!$tasks): ?><p>No tasks found.</p><?php endif; ?>
<?php foreach($tasks as $task): ?><article class="task"><div class="task-main"><h3><?=e($task["title"])?></h3><p><?=nl2br(e($task["description"]))?></p><span class="pill"><?=e($task["status"])?></span><small>Created: <?=e($task["created_at"])?></small></div><div class="actions"><a href="edit.php?id=<?=(int)$task["id"]?>">Edit</a><form method="post" action="delete.php" onsubmit="return confirm('Are you sure you want to delete this task?');"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$task["id"]?>"><button class="danger">Delete</button></form></div></article><?php endforeach; ?>
</section></main></body></html>
