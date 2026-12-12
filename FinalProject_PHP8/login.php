<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$pageTitle='Log in'; $error=''; $username='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    $username=trim((string)filter_input(INPUT_POST,'username',FILTER_UNSAFE_RAW));
    $password=(string)filter_input(INPUT_POST,'password',FILTER_UNSAFE_RAW);
    try {
        $stmt=$pdo->prepare('SELECT id,username,password_hash FROM users WHERE username=:uname LIMIT 1');
        $stmt->execute(array('uname'=>$username));
        $row=$stmt->fetch();
        if ($row && password_verify($password,$row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']=(int)$row['id'];
            $_SESSION['username']=$row['username'];
            header('Location: dashboard.php'); exit;
        }
        $error='Invalid credentials';
    } catch (PDOException $e) {
        error_log('Login lookup failed: '.$e->getMessage());
        $error='Unable to log in right now.';
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="panel narrow">
<?php if ($error): ?><p class="error" role="alert"><?php echo h($error); ?></p><?php endif; ?>
<form action="login.php" method="post">
<input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>">
<label for="username">Username</label><input id="username" name="username" value="<?php echo h($username); ?>" required>
<label for="password">Password</label><input id="password" name="password" type="password" required>
<button type="submit">Log in</button>
</form><p>New here? <a href="register.php">Create an account</a>.</p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
