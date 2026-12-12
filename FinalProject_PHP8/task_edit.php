<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
$pageTitle='Edit task'; $errors=array(); $categories=array(); $stmt=null;
$taskId=($_SERVER['REQUEST_METHOD']==='POST') ? filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT) : filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if (!$taskId) { header('Location: dashboard.php'); exit; }
try {
    $categories=list_categories($pdo);
    $stmt=$pdo->prepare('SELECT id, title,description,category_id,priority,status,due_date FROM tasks WHERE id=:id AND user_id=:uid');
    $stmt->execute(array('id'=>$taskId,'uid'=>(int)$_SESSION['user_id']));
    $values=$stmt->fetch();
    if (!$values) { header('Location: dashboard.php'); exit; }
} catch (PDOException $e) {
    error_log('Task edit SELECT failed: '.$e->getMessage());
    $errors[]='Could not load this task.';
    $values=array('title'=>'','description'=>'','category_id'=>null,'priority'=>'medium','status'=>'pending','due_date'=>'');
} catch (TaskException $e) {
    error_log('Edit categories failed: '.$e->getMessage());
    $errors[]='Could not load categories.';
    $values=array('title'=>'','description'=>'','category_id'=>null,'priority'=>'medium','status'=>'pending','due_date'=>'');
} finally { $stmt=null; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    list($values,$validationErrors)=normalize_task_input();
    $errors=array_merge($errors,$validationErrors);
    if (!$errors) {
        try {
            $stmt=$pdo->prepare('UPDATE tasks SET category_id=:cat,title=:title,description=:description,priority=:priority,status=:status,due_date=:due,updated_at=NOW() WHERE id=:id AND user_id=:uid');
            $stmt->execute(array('cat'=>$values['category_id'],'title'=>$values['title'],'description'=>$values['description'],'priority'=>$values['priority'],'status'=>$values['status'],'due'=>$values['due_date'],'id'=>$taskId,'uid'=>(int)$_SESSION['user_id']));
            $affected=task_stmt_rows($stmt);
            // A zero count may mean unchanged values; ownership was independently checked above.
            header('Location: dashboard.php'); exit;
        } catch (PDOException | RuntimeException $e) {
            error_log('Task edit UPDATE failed: '.$e->getMessage());
            $errors[]='Could not update task. Please try again.';
        } finally { $stmt=null; }
    }
}
$action='task_edit.php'; $submitLabel='Save changes';
require __DIR__ . '/includes/header.php';
?>
<section class="panel narrow">
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?php echo h($error); ?></p><?php endforeach; ?>
<?php require __DIR__ . '/includes/task_form_fields.php'; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
