<?php
require_once 'db.php';
$page_title = 'Search Books';
$pdo = get_db();

// fetch categories for dropdown
$cats = $pdo->query('SELECT id, code, description FROM categories ORDER BY description')->fetchAll();

// build search query
$q = trim($_GET['q'] ?? '');
$author = trim($_GET['author'] ?? '');
$category = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = PAGE_SIZE;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];
if ($q !== '') {
    $where[] = 'b.title LIKE ?';
    $params[] = '%' . $q . '%';
}
if ($author !== '') {
    $where[] = 'b.author LIKE ?';
    $params[] = '%' . $author . '%';
}
if ($category !== '') {
    $where[] = 'b.category_id = ?';
    $params[] = $category;
}
$where_sql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// count total
$stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM books b $where_sql");
$stmt->execute($params);
$total = (int)$stmt->fetch()['cnt'];
$pages = max(1, (int)ceil($total / $limit));

// fetch page
$stmt = $pdo->prepare("
SELECT b.isbn, b.title, b.author, c.description AS category,
  CASE WHEN rb.isbn IS NULL THEN 'Available' ELSE 'Reserved' END AS status
FROM books b
JOIN categories c ON c.id = b.category_id
LEFT JOIN reserved_books rb ON rb.isbn = b.isbn
$where_sql
ORDER BY b.title
LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$rows = $stmt->fetchAll();

include 'partials/header.php';
?>
<div class="card">
  <h2>Find a book</h2>
  <form method="get">
    <div class="form-row">
      <div>
        <label for="q">Title (partial allowed)</label>
        <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($q); ?>">
      </div>
      <div>
        <label for="author">Author (partial allowed)</label>
        <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($author); ?>">
      </div>
    </div>
    <div class="form-row">
      <div>
        <label for="category">Category</label>
        <select id="category" name="category">
          <option value="">-- Any --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>" <?php echo ($category == $c['id'] ? 'selected' : ''); ?>>
              <?php echo htmlspecialchars($c['description']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <button type="submit">Search</button>
  </form>
</div>

<div class="card">
  <h3>Results (<?php echo $total; ?>)</h3>
  <table>
    <thead>
      <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="6">No books found.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['isbn']); ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td><?php echo htmlspecialchars($r['author']); ?></td>
          <td><?php echo htmlspecialchars($r['category']); ?></td>
          <td>
            <?php if ($r['status'] === 'Available'): ?>
              <span class="status ok">Available</span>
            <?php else: ?>
              <span class="status busy">Reserved</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($r['status'] === 'Available' && is_logged_in()): ?>
              <form method="post" action="reserve.php" style="display:inline">
                <input type="hidden" name="isbn" value="<?php echo htmlspecialchars($r['isbn']); ?>">
                <button type="submit">Reserve</button>
              </form>
            <?php elseif (!is_logged_in()): ?>
              <a href="login.php?next=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">Login to reserve</a>
            <?php else: ?>
              <span>Not available</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php for ($p = 1; $p <= $pages; $p++): 
        $qs = $_GET; $qs['page'] = $p; $url = '?' . http_build_query($qs);
      ?>
        <?php if ($p == $page): ?>
          <span class="active"><?php echo $p; ?></span>
        <?php else: ?>
          <a href="<?php echo $url; ?>"><?php echo $p; ?></a>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
<?php include 'partials/footer.php'; ?>
