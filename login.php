<?php
require_once 'db.php';
$page_title = 'Login';
$pdo = get_db();
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT username, password_hash FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['username'] = $user['username'];
        $dest = $_GET['next'] ?? 'index.php';
        header('Location: ' . $dest);
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
include 'partials/header.php';
?>
<div class="card">
  <h2>Login</h2>
  <?php if ($error): ?><div class="flash"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post">
    <div class="form-row">
      <div>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
    </div>
    <button type="submit">Login</button>
  </form>
</div>
<?php include 'partials/footer.php'; ?>
