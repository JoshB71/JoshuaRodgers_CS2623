<?php
declare(strict_types=1);
?>
<form method="post" action="<?php echo h($action); ?>">
<input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>">
<?php if (isset($taskId)): ?><input type="hidden" name="id" value="<?php echo (int)$taskId; ?>"><?php endif; ?>
<label for="title">Task title *</label><input id="title" name="title" required maxlength="200" value="<?php echo h($values['title']); ?>">
<label for="description">Description</label><textarea id="description" name="description" rows="4"><?php echo h($values['description']); ?></textarea>
<p class="muted">Available categories: <?php echo h(implode(", ",task_category_names($categories))); ?></p>
<label for="category">Category</label><select id="category" name="category_id"><option value="">Uncategorized</option>
<?php foreach ($categories as $cat): ?><option value="<?php echo (int)$cat['id']; ?>" <?php if((int)$values['category_id']===(int)$cat['id']) echo 'selected'; ?>><?php echo h($cat['name']); ?></option><?php endforeach; ?></select>
<label for="priority">Priority</label><select id="priority" name="priority">
<?php foreach (array('low'=>'Low','medium'=>'Medium','high'=>'High') as $key=>$label): ?><option value="<?php echo h($key); ?>" <?php if($values['priority']===$key) echo 'selected'; ?>><?php echo h($label); ?></option><?php endforeach; ?></select>
<label for="status">Status</label><select id="status" name="status">
<?php foreach (array('pending'=>'Pending','in_progress'=>'In progress','done'=>'Done') as $key=>$label): ?><option value="<?php echo h($key); ?>" <?php if($values['status']===$key) echo 'selected'; ?>><?php echo h($label); ?></option><?php endforeach; ?></select>
<label for="due_date">Due date</label><input id="due_date" type="date" name="due_date" value="<?php echo h($values['due_date']); ?>">
<div class="actions"><button type="submit"><?php echo h($submitLabel); ?></button><a href="dashboard.php">Cancel</a></div>
</form>
