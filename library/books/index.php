<?php
require '../config.php';
require_login();
$pdo = pdo();
$books = $pdo->query('SELECT * FROM books ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><title>Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .main-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    padding: 2rem;
    margin-top: 2rem;
    margin-bottom: 2rem;
  }
  
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 3px solid #4facfe;
  }
  
  .page-title {
    color: #4facfe;
    font-weight: 700;
    font-size: 2rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .btn-add {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border: none;
    padding: 0.6rem 1.5rem;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
  }
  
  .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(79, 172, 254, 0.6);
    color: white;
  }
  
  .stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
  }
  
  .stats-card {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    padding: 1.2rem 1.5rem;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
    transition: all 0.3s ease;
  }
  
  .stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4);
  }
  
  .stats-card.purple {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  }
  
  .stats-card.orange {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    box-shadow: 0 4px 15px rgba(250, 112, 154, 0.3);
  }
  
  .stats-card.green {
    background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
    box-shadow: 0 4px 15px rgba(48, 207, 208, 0.3);
  }
  
  .stats-card h4 {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
  }
  
  .stats-card p {
    margin: 0;
    opacity: 0.95;
    font-size: 0.9rem;
    font-weight: 500;
    margin-top: 0.3rem;
  }
  
  .stats-icon {
    font-size: 2.5rem;
    opacity: 0.85;
    margin-bottom: 0.5rem;
  }
  
  .table-container {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
  }
  
  .table {
    margin: 0;
  }
  
  .table thead {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  }
  
  .table thead th {
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    padding: 1rem;
    border: none;
  }
  
  .table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
  }
  
  .table tbody tr:hover {
    background: linear-gradient(to right, #f0f9ff, #fff);
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(79, 172, 254, 0.15);
  }
  
  .table tbody td {
    padding: 1rem;
    vertical-align: middle;
    color: #333;
  }
  
  .badge-id {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
    display: inline-block;
    min-width: 50px;
    text-align: center;
  }
  
  .book-title {
    color: #333;
    font-weight: 600;
    font-size: 1rem;
  }
  
  .book-author {
    color: #666;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .isbn-code {
    background: #e3f2fd;
    color: #1976d2;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
  }
  
  .year-badge {
    background: #fff3e0;
    color: #f57c00;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-block;
  }
  
  .qty-badge {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-weight: 700;
    font-size: 1rem;
    display: inline-block;
    min-width: 45px;
    text-align: center;
  }
  
  .qty-badge.low {
    background: #ffebee;
    color: #c62828;
  }
  
  .qty-badge.medium {
    background: #fff3e0;
    color: #f57c00;
  }
  
  .action-buttons {
    display: flex;
    gap: 0.5rem;
  }
  
  .btn-edit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 0.4rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.85rem;
  }
  
  .btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    color: white;
  }
  
  .btn-delete {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
    color: white;
    padding: 0.4rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.85rem;
  }
  
  .btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
    color: white;
  }
  
  .empty-state {
    text-align: center;
    padding: 3rem;
    color: #999;
  }
  
  .empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
  }
  
  @media (max-width: 768px) {
    .page-header {
      flex-direction: column;
      gap: 1rem;
      text-align: center;
    }
    
    .table-container {
      overflow-x: auto;
    }
    
    .page-title {
      font-size: 1.5rem;
    }
    
    .action-buttons {
      flex-direction: column;
    }
  }
</style>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="container py-4">
  <div class="main-container">
    <div class="page-header">
      <h2 class="page-title">
        <i class="fas fa-book"></i>
        Daftar Buku
      </h2>
      <a class="btn btn-add" href="create.php">
        <i class="fas fa-plus-circle"></i> Tambah Buku
      </a>
    </div>
    
    <?php 
      $totalBooks = count($books);
      $totalQuantity = array_sum(array_column($books, 'quantity'));
      $totalTitles = count(array_unique(array_column($books, 'title')));
      $booksWithISBN = count(array_filter($books, function($b) { 
        return isset($b['isbn']) && !empty($b['isbn']); 
      }));
    ?>
    
    <div class="stats-container">
      <div class="stats-card">
        <div class="stats-icon">
          <i class="fas fa-book"></i>
        </div>
        <h4><?= $totalBooks ?></h4>
        <p>Total Jenis Buku</p>
      </div>
      
      <div class="stats-card purple">
        <div class="stats-icon">
          <i class="fas fa-heading"></i>
        </div>
        <h4><?= $totalTitles ?></h4>
        <p>Judul Buku Unik</p>
      </div>
      
      <div class="stats-card orange">
        <div class="stats-icon">
          <i class="fas fa-barcode"></i>
        </div>
        <h4><?= $booksWithISBN ?></h4>
        <p>Buku dengan ISBN</p>
      </div>
      
      <div class="stats-card green">
        <div class="stats-icon">
          <i class="fas fa-boxes"></i>
        </div>
        <h4><?= $totalQuantity ?></h4>
        <p>Total Stok Buku</p>
      </div>
    </div>
    
    <div class="table-container">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th><i class="fas fa-hashtag"></i> ID</th>
            <th><i class="fas fa-book-open"></i> Judul & Pengarang</th>
            <th><i class="fas fa-barcode"></i> ISBN</th>
            <th><i class="fas fa-calendar-alt"></i> Tahun</th>
            <th><i class="fas fa-box"></i> Qty</th>
            <th><i class="fas fa-cog"></i> Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if(empty($books)): ?>
          <tr>
            <td colspan="6" class="empty-state">
              <i class="fas fa-book-open"></i>
              <p class="mb-0">Belum ada data buku</p>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach($books as $b): ?>
            <tr>
              <td><span class="badge-id">#<?= $b['id'] ?></span></td>
              <td>
                <div class="book-title"><?= htmlspecialchars($b['title']) ?></div>
                <div class="book-author">
                  <i class="fas fa-pen-nib"></i>
                  <?= htmlspecialchars($b['author']) ?>
                </div>
              </td>
              <td>
                <?php if(isset($b['isbn']) && !empty($b['isbn'])): ?>
                  <span class="isbn-code"><?= htmlspecialchars($b['isbn']) ?></span>
                <?php else: ?>
                  <span style="color: #999; font-style: italic;">-</span>
                <?php endif; ?>
              </td>
              <td><span class="year-badge"><?= $b['year'] ?></span></td>
              <td>
                <?php 
                  $qtyClass = '';
                  if($b['quantity'] <= 2) $qtyClass = 'low';
                  elseif($b['quantity'] <= 5) $qtyClass = 'medium';
                ?>
                <span class="qty-badge <?= $qtyClass ?>">
                  <?= $b['quantity'] ?>
                </span>
              </td>
              <td>
                <div class="action-buttons">
                  <a class="btn-edit" href="edit.php?id=<?= $b['id'] ?>">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <a class="btn-delete" href="delete.php?id=<?= $b['id'] ?>" onclick="return confirm('Hapus buku ini?')">
                    <i class="fas fa-trash-alt"></i> Hapus
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>