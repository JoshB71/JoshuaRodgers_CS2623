<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';
$pageTitle='My tasks'; $errors=array(); $tasks=array();
$status=(string)filter_input(INPUT_GET,'status',FILTER_UNSAFE_RAW);
$priority=(string)filter_input(INPUT_GET,'priority',FILTER_UNSAFE_RAW);
$keyword=trim((string)filter_input(INPUT_GET,'keyword',FILTER_UNSAFE_RAW));
if (!in_array($status,array('','pending','in_progress','done'),true)) $status='';
if (!in_array($priority,array('','low','medium','high'),true)) $priority='';
if (strlen($keyword)>100 || ($keyword!=='' && !preg_match('/^[a-zA-Z0-9 _-]+$/',$keyword))) { $errors[]='Search must use up to 100 letters, numbers, spaces, underscores, or hyphens.'; $keyword=''; }
// Escape SQL LIKE wildcards only if the search contains them; PHP8 uses str_contains().
$like='%'.$keyword.'%';
if (task_contains($keyword, '_') || task_contains($keyword, '%')) {
    $like='%'.addcslashes($keyword,'\\%_').'%';
}
try {
    $stmt=$pdo->prepare("SELECT t.id,t.title,t.description,t.priority,t.status,t.due_date,t.created_at,c.name AS category_name
    FROM tasks t LEFT JOIN categories c ON c.id=t.category_id
    WHERE t.user_id=:uid
    AND (:status_empty='' OR t.status=:status_value)
    AND (:priority_empty='' OR t.priority=:priority_value)
    AND (:keyword_empty='' OR t.title LIKE :keyword_like)
    ORDER BY t.created_at DESC, t.id DESC");
    $stmt->execute(array('uid'=>(int)$_SESSION['user_id'], 'status_empty'=>$status,'status_value'=>$status, 'priority_empty'=>$priority,'priority_value'=>$priority,'keyword_empty'=>$keyword,'keyword_like'=>$like));
    $tasks=$stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Dashboard query failed: '.$e->getMessage());
    $errors[]='Unable to load tasks right now.';
}
$tz=new DateTimeZone('America/Chicago');
$today=new DateTime('today',$tz);
require __DIR__ . '/includes/header.php';
?>
<p class="welcome">Welcome, <?php echo h($_SESSION['username']); ?>! You have <strong><?php echo (int)count($tasks); ?></strong> matching task(s).</p>
<p><a class="button" href="task_add.php">+ Add new task</a></p>
<?php foreach ($errors as $err): ?><p class="error" role="alert"><?php echo h($err); ?></p><?php endforeach; ?>
<section class="panel"><h2>Filter tasks</h2>
<form class="filters" action="dashboard.php" method="get">
<div><label for="status">Status</label><select name="status" id="status"><option value="">All statuses</option>
<?php foreach (array('pending'=>'Pending','in_progress'=>'In progress','done'=>'Done') as $v=>$label): ?><option value="<?php echo h($v); ?>" <?php if($status===$v) echo 'selected'; ?>><?php echo h($label); ?></option><?php endforeach; ?></select></div>
<div><label for="priority">Priority</label><select id="priority" name="priority"><option value="">All priorities</option>
<?php foreach (array('low'=>'Low','medium'=>'Medium','high'=>'High') as $v=>$label): ?><option value="<?php echo h($v); ?>" <?php if($priority===$v) echo 'selected'; ?>><?php echo h($label); ?></option><?php endforeach; ?></select></div>
<div><label for="keyword">Search title</label><input id="keyword" name="keyword" maxlength="100" value="<?php echo h($keyword); ?>" placeholder="Task keyword"></div>
<div class="filter-actions"><button type="submit">Apply</button><a href="dashboard.php">Reset</a></div></form></section>
<section class="panel"><h2>Task list</h2>
<?php if (!$tasks): ?><p>No tasks found. Add a task or change the filters.</p><?php else: ?>
<div class="table-scroll"><table><thead><tr><th>Task</th><th>Category</th><th>Priority</th><th>Status</th><th>Due date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($tasks as $row): ?>
<?php
$overdue=false; $dueLabel='—';
if (!empty($row['due_date'])) {
    $dueDate=new DateTime($row['due_date'],$tz);
    $distance=date_diff($today, $dueDate);
    $overdue=($distance->invert===1 && $row['status']!=='done');
    $dueLabel=$dueDate->format('M j, Y');
}
?>
<tr class="<?php echo $overdue ? 'overdue' : ''; ?>">
<td><strong><?php echo h($row['title']); ?></strong><small class="muted"> #<?php echo h(str_pad((string)(int)$row['id'],5,'0',STR_PAD_LEFT)); ?></small><?php if($row['description']!==''): ?><p class="muted"><?php echo nl2br(h($row['description'])); ?></p><?php endif; ?></td>
<td><?php echo h($row['category_name'] ? $row['category_name'] : 'Uncategorized'); ?></td>
<td><span class="pill <?php echo h(task_priority_class($row['priority'])); ?>"><?php echo h(strtoupper($row['priority'])); ?></span></td>
<td><?php echo h(str_replace('_',' ',ucfirst($row['status']))); ?></td>
<td><?php echo h($dueLabel); ?><?php if($overdue): ?> <span class="alert">Overdue</span><?php endif; ?></td>
<td><a href="task_edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a> <a href="task_delete.php?id=<?php echo (int)$row['id']; ?>">Delete</a></td>
</tr>
<?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
