<?php
require_once 'db.php';
require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$isbn = trim($_POST['isbn'] ?? '');
if ($isbn === '') {
    $_SESSION['flash'] = 'Invalid book selection.';
    header('Location: index.php');
    exit;
}

// ensure not already reserved
try {
    $pdo->beginTransaction();

    // check exists
    $stmt = $pdo->prepare('SELECT 1 FROM books WHERE isbn = ?');
    $stmt->execute([$isbn]);
    if (!$stmt->fetch()) {
        throw new Exception('Book not found.');
    }

    // insert reservation (unique constraint on isbn enforces single active res.)
    $stmt = $pdo->prepare('INSERT INTO reserved_books (username, isbn) VALUES (?, ?)');
    $stmt->execute([$_SESSION['username'], $isbn]);

    $pdo->commit();
    $_SESSION['flash'] = 'Book reserved successfully.';
} catch (PDOException $e) {
    $pdo->rollBack();
    // likely uniqueness violation (already reserved)
    $_SESSION['flash'] = 'Sorry, this book is already reserved.';
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash'] = $e->getMessage();
}

header('Location: my_reservations.php');
exit;
