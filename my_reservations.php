<?php
require_once 'db.php';
require_login();
$page_title = 'My Reservations';
$pdo = get_db();

$stmt = $pdo->prepare('
  SELECT rb.id, rb.reserved_at, b.isbn, b.title, b.author
  FROM reserved_books rb
  JOIN books b ON b.isbn = rb.isbn
  WHERE rb.username = ?
  ORDER BY rb.reserved_at DESC
');
$stmt->execute([$_SESSION['username']]);
$rows = $stmt->fetchAll();

include 'partials/header.php';
?>
<div class="card">
  <h2>My Reservations</h2>
  <table>
    <thead><tr><th>Reserved On</th><th>ISBN</th><th>Title</th><th>Author</th><th>Action</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="5">You have no current reservations.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['reserved_at']); ?></td>
          <td><?php echo htmlspecialchars($r['isbn']); ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td><?php echo htmlspecialchars($r['author']); ?></td>
          <td>
            <form method="post" action="cancel_reservation.php" onsubmit="return confirm('Remove this reservation?');">
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <button type="submit" class="secondary">Remove</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'partials/footer.php'; ?>
