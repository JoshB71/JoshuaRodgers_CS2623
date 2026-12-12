<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
$pageTitle='Add a task'; $errors=array(); $categories=array();
$values=array('title'=>'','description'=>'','category_id'=>null,'priority'=>'medium','status'=>'pending','due_date'=>'');
try { $categories=list_categories($pdo); }
catch (TaskException $e) { error_log('Add categories: '.$e->getMessage()); $errors[]='Cannot load categories.'; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    list($values,$validationErrors)=normalize_task_input();
    $errors=array_merge($errors,$validationErrors);
    if (!$errors) {
        $stmt=null;
        try {
            $stmt=$pdo->prepare('INSERT INTO tasks (user_id,category_id,title,description,priority,status,due_date,created_at,updated_at) VALUES (:uid,:cat,:title,:description,:priority,:status,:due,NOW(),NOW())');
            $stmt->execute(array('uid'=>(int)$_SESSION['user_id'],'cat'=>$values['category_id'],'title'=>$values['title'],'description'=>$values['description'],'priority'=>$values['priority'],'status'=>$values['status'],'due'=>$values['due_date']));
            header('Location: dashboard.php'); exit;
        } catch (PDOException $e) {
            error_log('Task INSERT failed: '.$e->getMessage());
            $errors[]='Could not save task. Please try again.';
        } finally {
            $stmt=null;
        }
    }
}
$action='task_add.php'; $submitLabel='Add task';
require __DIR__ . '/includes/header.php';
?>
<section class="panel narrow"><p class="muted">Fields marked * are required.</p>
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?php echo h($error); ?></p><?php endforeach; ?>
<?php require __DIR__ . '/includes/task_form_fields.php'; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
