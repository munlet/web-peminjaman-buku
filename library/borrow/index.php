<?php
require '../config.php';
require_login();
$pdo = pdo();
$rows = $pdo->query('SELECT b.*, bk.title FROM borrows b JOIN books bk ON b.book_id = bk.id ORDER BY b.id DESC')->fetchAll();
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Peminjaman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    border-bottom: 3px solid #667eea;
  }
  
  .page-title {
    color: #667eea;
    font-weight: 700;
    font-size: 2rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .btn-add {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 0.6rem 1.5rem;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
  }
  
  .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    color: white;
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    background: linear-gradient(to right, #f8f9ff, #fff);
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15);
  }
  
  .table tbody td {
    padding: 1rem;
    vertical-align: middle;
    color: #333;
  }
  
  .badge-id {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
    display: inline-block;
    min-width: 50px;
    text-align: center;
  }
  
  .member-code {
    color: #667eea;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .book-title {
    color: #333;
    font-weight: 500;
  }
  
  .date-badge {
    background: #e3f2fd;
    color: #1976d2;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    display: inline-block;
  }
  
  .date-due {
    background: #fff3e0;
    color: #f57c00;
  }
  
  .status-returned {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-block;
  }
  
  .status-pending {
    background: #fff3e0;
    color: #f57c00;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-block;
    animation: pulse 2s infinite;
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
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
  }
</style>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="container py-4">
  <div class="main-container">
    <div class="page-header">
      <h2 class="page-title">
        <i class="fas fa-book-reader"></i>
        Peminjaman Buku
      </h2>
      <a class="btn btn-add" href="create.php">
        <i class="fas fa-plus-circle"></i> Tambah Peminjaman
      </a>
    </div>
    
    <div class="table-container">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th><i class="fas fa-hashtag"></i> ID</th>
            <th><i class="fas fa-user"></i> Member</th>
            <th><i class="fas fa-book"></i> Buku</th>
            <th><i class="fas fa-calendar-check"></i> Pinjam</th>
            <th><i class="fas fa-clock"></i> Jatuh Tempo</th>
            <th><i class="fas fa-undo"></i> Pengembalian</th>
          </tr>
        </thead>
        <tbody>
        <?php if(empty($rows)): ?>
          <tr>
            <td colspan="6" class="empty-state">
              <i class="fas fa-inbox"></i>
              <p class="mb-0">Belum ada data peminjaman</p>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><span class="badge-id">#<?= $r['id'] ?></span></td>
              <td>
                <span class="member-code">
                  <i class="fas fa-id-card"></i>
                  <?= htmlspecialchars($r['member_code']) ?>
                </span>
              </td>
              <td><span class="book-title"><?= htmlspecialchars($r['title']) ?></span></td>
              <td><span class="date-badge"><?= $r['borrow_date'] ?></span></td>
              <td><span class="date-badge date-due"><?= $r['due_date'] ?></span></td>
              <td>
                <?php if($r['return_date']): ?>
                  <span class="status-returned">
                    <i class="fas fa-check-circle"></i> <?= $r['return_date'] ?>
                  </span>
                <?php else: ?>
                  <span class="status-pending">
                    <i class="fas fa-exclamation-circle"></i> Belum Dikembalikan
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>