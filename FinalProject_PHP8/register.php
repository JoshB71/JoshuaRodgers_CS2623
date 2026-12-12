<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$pageTitle='Create an account';
$errors=array(); $username=''; $email='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username=trim((string)filter_input(INPUT_POST,'username',FILTER_UNSAFE_RAW));
    $email=trim((string)filter_input(INPUT_POST,'email',FILTER_UNSAFE_RAW));
    $password=(string)filter_input(INPUT_POST,'password',FILTER_UNSAFE_RAW);
    if (strlen($username)<3 || strlen($username)>20 || !preg_match('/^[a-zA-Z0-9_]{3,20}$/',$username)) $errors[]='Username must be 3–20 letters, digits or underscores.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email.';
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/',$password)) $errors[]='Password must be at least 8 characters and contain a letter and number.';
    if (!$errors) {
        try {
            $stmt=$pdo->prepare('SELECT id FROM users WHERE username=:uname OR email=:email LIMIT 1');
            $stmt->execute(array('uname'=>$username,'email'=>$email));
            if ($stmt->fetch()) {
                $errors[]='Username or email already in use.';
            } else {
                $stmt=$pdo->prepare('INSERT INTO users (username,email,password_hash,created_at) VALUES (:uname,:email,:pwhash,NOW())');
                $stmt->execute(array('uname'=>$username,'email'=>$email,'pwhash'=>password_hash($password,PASSWORD_DEFAULT)));
                $userId=(int)$pdo->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['user_id']=$userId;
                $_SESSION['username']=$username;
                header('Location: dashboard.php'); exit;
            }
        } catch (PDOException $e) {
            error_log('Registration failure: '.$e->getMessage());
            $errors[]='Could not create account. Please try again.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="panel narrow">
<?php foreach ($errors as $error): ?><p class="error" role="alert"><?php echo h($error); ?></p><?php endforeach; ?>
<form method="post" action="register.php">
<input type="hidden" name="csrf" value="<?php echo h(csrf_token()); ?>">
<label for="username">Username (3–20 letters, digits or underscores)</label>
<input id="username" name="username" maxlength="20" required value="<?php echo h($username); ?>">
<label for="email">Email</label><input id="email" type="email" name="email" maxlength="150" required value="<?php echo h($email); ?>">
<label for="password">Password (8+ characters, with a letter and number)</label><input id="password" type="password" name="password" minlength="8" required>
<button type="submit">Register</button>
</form><p>Have an account? <a href="login.php">Log in</a>.</p></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
