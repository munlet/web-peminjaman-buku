<?php
require '../config.php';
require_login();
$id = intval($_GET['id'] ?? 0);
$pdo = pdo();
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if(!$book){ header('Location: index.php'); exit; }

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);

    if($title === '' || $author === '') $errors[] = 'Judul dan Pengarang wajib diisi.';
    if($quantity < 0) $errors[] = 'Jumlah tidak boleh negatif.';

    if(!$errors){
        $upd = $pdo->prepare('UPDATE books SET title=?, author=?, publisher=?, year=?, isbn=?, quantity=? WHERE id=?');
        $upd->execute([$title, $author, $publisher ?: null, $year ?: null, $isbn ?: null, $quantity, $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Edit Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<?php include '../includes/header.php'; ?>
<div class="container py-4">
  <h2>Edit Buku</h2>
  <?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Judul Buku *</label><input name="title" class="form-control" value="<?= htmlspecialchars($_POST['title'] ?? $book['title']) ?>" required></div>
    <div class="mb-3"><label>Pengarang *</label><input name="author" class="form-control" value="<?= htmlspecialchars($_POST['author'] ?? $book['author']) ?>" required></div>
    <div class="mb-3"><label>Penerbit</label><input name="publisher" class="form-control" value="<?= htmlspecialchars($_POST['publisher'] ?? $book['publisher']) ?>"></div>
    <div class="mb-3"><label>Tahun Terbit</label><input name="year" type="number" class="form-control" value="<?= htmlspecialchars($_POST['year'] ?? $book['year']) ?>"></div>
    <div class="mb-3"><label>ISBN</label><input name="isbn" class="form-control" value="<?= htmlspecialchars($_POST['isbn'] ?? $book['isbn']) ?>"></div>
    <div class="mb-3"><label>Jumlah Buku</label><input name="quantity" type="number" class="form-control" value="<?= htmlspecialchars($_POST['quantity'] ?? $book['quantity']) ?>"></div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="index.php">Batal</a>
  </form>
</div>
</body></html>
