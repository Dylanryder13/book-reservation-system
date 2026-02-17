<?php
require_once 'db.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my_reservations.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM reserved_books WHERE id = ? AND username = ?');
$stmt->execute([$id, $_SESSION['username']]);

if ($stmt->rowCount() > 0) {
    $_SESSION['flash'] = 'Reservation removed.';
} else {
    $_SESSION['flash'] = 'Reservation not found.';
}
header('Location: my_reservations.php');
exit;
