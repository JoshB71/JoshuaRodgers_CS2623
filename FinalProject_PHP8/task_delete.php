<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
$pageTitle='Delete task'; $errors=array();
$taskId=($_SERVER['REQUEST_METHOD']==='POST') ? filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT) : filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if (!$taskId) { header('Location: dashboard.php'); exit; }
$task=null;
try {
    $stmt=$pdo->prepare('SELECT id,title FROM tasks WHERE id=:id AND user_id=:uid');
    $stmt->execute(array('id'=>$taskId,'uid'=>(int)$_SESSION['user_id']));
    $task=$stmt->fetch();
    if (!$task) { header('Location: dashboard.php'); exit; }
} catch (PDOException $e) {
    error_log('Delete lookup failed: '.$e->getMessage());
    $errors[]='Could not load task.';
}
if ($_SERVER['REQUEST_METHOD']==='POST' && $task) {
    check_csrf();
    try {
        $stmt=$pdo->prepare('DELETE FROM tasks WHERE id=:id AND user_id=:uid');
        $stmt->execute(array('id'=>$taskId,'uid'=>(int)$_SESSION['user_id']));
        if ($stmt->rowCount()===0) error_log('Unauthorized or missing delete by user_id '.(int)$_SESSION['user_id']);
        header('Location: dashboard.php'); exit;
    } catch (PDOException $e) {
        error_log('Delete failed: '.$e->getMessage());
        $errors[]='Could not delete task.';
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="panel narrow">
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?php echo h($error); ?></p><?php endforeach; ?>
<?php if ($task): ?>
<p>Are you sure you want to delete <strong><?php echo h($task['title']); ?></strong>? This cannot be undone.</p>
<form action="task_delete.php" method="post"><input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>"><input type="hidden" name="id" value="<?php echo (int)$taskId; ?>"><button class="danger" type="submit">Yes, delete task</button> <a href="dashboard.php">Cancel</a></form>
<?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
