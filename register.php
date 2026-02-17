<?php
require_once 'db.php';
require_once 'validation.php';
$page_title = 'Register';
$pdo = get_db();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate_registration($pdo, $_POST);
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO users (username, full_name, phone, password_hash) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            trim($_POST['username']),
            trim($_POST['full_name']),
            trim($_POST['phone']),
            password_hash($_POST['password'], PASSWORD_DEFAULT)
        ]);
        $_SESSION['flash'] = 'Registration successful. You can now log in.';
        header('Location: login.php');
        exit;
    }
}
include 'partials/header.php';
?>
<div class="card">
  <h2>Create an account</h2>
  <?php if ($errors): ?>
    <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
  <?php endif; ?>
  <form method="post" novalidate>
    <div class="form-row">
      <div>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      </div>
      <div>
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
      </div>
    </div>
    <div class="form-row">
      <div>
        <label for="phone">Phone (10 digits)</label>
        <input type="text" id="phone" name="phone" maxlength="10" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
      </div>
      <div>
        <label for="password">Password (min 8 chars, letters + numbers allowed)</label>
        <input type="password" id="password" name="password" minlength="8" required>
      </div>
    </div>
    <div class="form-row">
      <div>
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
      </div>
    </div>
    <button type="submit">Register</button>
  </form>
</div>
<?php include 'partials/footer.php'; ?>
