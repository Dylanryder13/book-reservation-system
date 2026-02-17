<?php if (!isset($page_title)) { $page_title = 'Library App'; } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1><a href="index.php">📚 Book Reservation</a></h1>
    <nav>
      <a href="index.php">Search</a>
      <?php if (isset($_SESSION['username'])): ?>
        <a href="my_reservations.php">My Reservations</a>
        <span class="welcome">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" class="btn-link">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php" class="btn">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php if (isset($_SESSION['flash'])): ?>
  <div class="flash"><?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
<?php endif; ?>
