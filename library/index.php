<?php
require 'config.php';
require_login();
$pdo = pdo();
$booksCount = $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$borrowedCount = $pdo->query('SELECT COUNT(*) FROM borrows WHERE return_date IS NULL')->fetchColumn();
$totalBorrows = $pdo->query('SELECT COUNT(*) FROM borrows')->fetchColumn();
$returnedCount = $pdo->query('SELECT COUNT(*) FROM borrows WHERE return_date IS NOT NULL')->fetchColumn();
$totalStock = $pdo->query('SELECT SUM(quantity) FROM books')->fetchColumn();

// Get recent borrows
$recentBorrows = $pdo->query('SELECT b.*, bk.title, bk.author FROM borrows b JOIN books bk ON b.book_id = bk.id ORDER BY b.borrow_date DESC LIMIT 5')->fetchAll();

// Get overdue books
$today = date('Y-m-d');
$overdueBooks = $pdo->prepare('SELECT b.*, bk.title, bk.author FROM borrows b JOIN books bk ON b.book_id = bk.id WHERE b.return_date IS NULL AND b.due_date < ? ORDER BY b.due_date ASC LIMIT 5');
$overdueBooks->execute([$today]);
$overdueList = $overdueBooks->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard - Perpustakaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .dashboard-container {
    padding: 2rem 0;
  }
  
  .welcome-section {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: slideDown 0.5s ease;
  }
  
  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .welcome-content {
    display: flex;
    align-items: center;
    gap: 1.5rem;
  }
  
  .welcome-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2.5rem;
    animation: float 3s ease-in-out infinite;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
  }
  
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
  }
  
  .welcome-text h1 {
    font-size: 2rem;
    font-weight: 800;
    color: #333;
    margin: 0 0 0.3rem 0;
  }
  
  .welcome-text p {
    color: #666;
    margin: 0;
    font-size: 1rem;
  }
  
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
  }
  
  .stat-card {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    animation: slideUp 0.5s ease;
    animation-fill-mode: both;
  }
  
  .stat-card:nth-child(1) { animation-delay: 0.1s; }
  .stat-card:nth-child(2) { animation-delay: 0.2s; }
  .stat-card:nth-child(3) { animation-delay: 0.3s; }
  .stat-card:nth-child(4) { animation-delay: 0.4s; }
  .stat-card:nth-child(5) { animation-delay: 0.5s; }
  
  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, var(--card-color-start), var(--card-color-end));
  }
  
  .stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
  }
  
  .stat-card.blue {
    --card-color-start: #4facfe;
    --card-color-end: #00f2fe;
  }
  
  .stat-card.purple {
    --card-color-start: #667eea;
    --card-color-end: #764ba2;
  }
  
  .stat-card.green {
    --card-color-start: #56ab2f;
    --card-color-end: #a8e063;
  }
  
  .stat-card.orange {
    --card-color-start: #fa709a;
    --card-color-end: #fee140;
  }
  
  .stat-card.red {
    --card-color-start: #ff6b6b;
    --card-color-end: #ee5a6f;
  }
  
  .stat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
  }
  
  .stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
  }
  
  .stat-card.blue .stat-icon {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    box-shadow: 0 5px 20px rgba(79, 172, 254, 0.4);
  }
  
  .stat-card.purple .stat-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
  }
  
  .stat-card.green .stat-icon {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
    box-shadow: 0 5px 20px rgba(86, 171, 47, 0.4);
  }
  
  .stat-card.orange .stat-icon {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    box-shadow: 0 5px 20px rgba(250, 112, 154, 0.4);
  }
  
  .stat-card.red .stat-icon {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    box-shadow: 0 5px 20px rgba(255, 107, 107, 0.4);
  }
  
  .stat-value {
    font-size: 2.5rem;
    font-weight: 800;
    color: #333;
    margin: 0;
    line-height: 1;
  }
  
  .stat-label {
    color: #666;
    font-size: 0.95rem;
    font-weight: 600;
    margin: 0.5rem 0 0 0;
  }
  
  .stat-trend {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 0.8rem;
    padding: 0.3rem 0.7rem;
    border-radius: 20px;
  }
  
  .stat-trend.up {
    background: #e8f5e9;
    color: #2e7d32;
  }
  
  .stat-trend.down {
    background: #ffebee;
    color: #c62828;
  }
  
  .content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
  }
  
  .content-card {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    animation: slideUp 0.5s ease 0.6s;
    animation-fill-mode: both;
  }
  
  .content-card:nth-child(2) {
    animation-delay: 0.7s;
  }
  
  .content-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 1.5rem;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  
  .content-title {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .content-badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
  }
  
  .content-body {
    padding: 1.5rem;
    max-height: 400px;
    overflow-y: auto;
  }
  
  .content-body::-webkit-scrollbar {
    width: 8px;
  }
  
  .content-body::-webkit-scrollbar-track {
    background: #f0f0f0;
    border-radius: 10px;
  }
  
  .content-body::-webkit-scrollbar-thumb {
    background: #667eea;
    border-radius: 10px;
  }
  
  .list-item {
    display: flex;
    align-items: start;
    gap: 1rem;
    padding: 1rem;
    background: #f8f9ff;
    border-radius: 12px;
    margin-bottom: 0.8rem;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
  }
  
  .list-item:hover {
    background: #f0f2ff;
    border-left-color: #667eea;
    transform: translateX(5px);
  }
  
  .list-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
  }
  
  .list-content {
    flex: 1;
    min-width: 0;
  }
  
  .list-title {
    font-weight: 700;
    color: #333;
    margin: 0 0 0.3rem 0;
    font-size: 0.95rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  
  .list-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    font-size: 0.85rem;
    color: #666;
  }
  
  .list-meta-item {
    display: flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .list-meta-item i {
    color: #667eea;
  }
  
  .overdue-icon {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    animation: pulse 2s infinite;
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
  }
  
  .empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #999;
  }
  
  .empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
  }
  
  .quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 2rem;
  }
  
  .quick-action-btn {
    background: rgba(255, 255, 255, 0.98);
    border: 2px solid transparent;
    border-radius: 15px;
    padding: 1.5rem;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
  }
  
  .quick-action-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    border-color: #667eea;
    color: #667eea;
  }
  
  .quick-action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
  }
  
  .quick-action-text {
    flex: 1;
  }
  
  .quick-action-text h6 {
    margin: 0 0 0.2rem 0;
    font-weight: 700;
    font-size: 1rem;
  }
  
  .quick-action-text p {
    margin: 0;
    font-size: 0.85rem;
    color: #666;
  }
  
  @media (max-width: 768px) {
    .stats-grid {
      grid-template-columns: 1fr;
    }
    
    .content-grid {
      grid-template-columns: 1fr;
    }
    
    .welcome-content {
      flex-direction: column;
      text-align: center;
    }
    
    .quick-actions {
      grid-template-columns: 1fr;
    }
  }
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container dashboard-container">
  <div class="welcome-section">
    <div class="welcome-content">
      <div class="welcome-icon">
        <i class="fas fa-tachometer-alt"></i>
      </div>
      <div class="welcome-text">
        <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['admin'] ?? 'Admin') ?>!</h1>
        <p>Berikut adalah ringkasan aktivitas perpustakaan Anda hari ini</p>
      </div>
    </div>
  </div>
  
  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="stat-header">
        <div>
          <h3 class="stat-value"><?= (int)$booksCount ?></h3>
          <p class="stat-label">Total Jenis Buku</p>
        </div>
        <div class="stat-icon">
          <i class="fas fa-book"></i>
        </div>
      </div>
    </div>
    
    <div class="stat-card purple">
      <div class="stat-header">
        <div>
          <h3 class="stat-value"><?= (int)$borrowedCount ?></h3>
          <p class="stat-label">Sedang Dipinjam</p>
        </div>
        <div class="stat-icon">
          <i class="fas fa-hand-holding-heart"></i>
        </div>
      </div>
    </div>
    
    <div class="stat-card green">
      <div class="stat-header">
        <div>
          <h3 class="stat-value"><?= (int)$returnedCount ?></h3>
          <p class="stat-label">Sudah Dikembalikan</p>
        </div>
        <div class="stat-icon">
          <i class="fas fa-check-circle"></i>
        </div>
      </div>
    </div>
    
    <div class="stat-card orange">
      <div class="stat-header">
        <div>
          <h3 class="stat-value"><?= (int)$totalStock ?></h3>
          <p class="stat-label">Total Stok Buku</p>
        </div>
        <div class="stat-icon">
          <i class="fas fa-boxes"></i>
        </div>
      </div>
    </div>
    
    <div class="stat-card red">
      <div class="stat-header">
        <div>
          <h3 class="stat-value"><?= count($overdueList) ?></h3>
          <p class="stat-label">Buku Terlambat</p>
        </div>
        <div class="stat-icon">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
      </div>
    </div>
  </div>
  
  <div class="content-grid">
    <div class="content-card">
      <div class="content-header">
        <h5 class="content-title">
          <i class="fas fa-clock"></i>
          Peminjaman Terbaru
        </h5>
        <span class="content-badge"><?= count($recentBorrows) ?></span>
      </div>
      <div class="content-body">
        <?php if(empty($recentBorrows)): ?>
          <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada peminjaman</p>
          </div>
        <?php else: ?>
          <?php foreach($recentBorrows as $borrow): ?>
            <div class="list-item">
              <div class="list-icon">
                <i class="fas fa-book-reader"></i>
              </div>
              <div class="list-content">
                <div class="list-title"><?= htmlspecialchars($borrow['title']) ?></div>
                <div class="list-meta">
                  <span class="list-meta-item">
                    <i class="fas fa-user"></i>
                    <?= htmlspecialchars($borrow['member_code']) ?>
                  </span>
                  <span class="list-meta-item">
                    <i class="fas fa-calendar"></i>
                    <?= date('d/m/Y', strtotime($borrow['borrow_date'])) ?>
                  </span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    
    <div class="content-card">
      <div class="content-header">
        <h5 class="content-title">
          <i class="fas fa-exclamation-circle"></i>
          Buku Terlambat
        </h5>
        <span class="content-badge"><?= count($overdueList) ?></span>
      </div>
      <div class="content-body">
        <?php if(empty($overdueList)): ?>
          <div class="empty-state">
            <i class="fas fa-check-circle"></i>
            <p>Tidak ada keterlambatan</p>
          </div>
        <?php else: ?>
          <?php foreach($overdueList as $overdue): ?>
            <div class="list-item">
              <div class="list-icon overdue-icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
              <div class="list-content">
                <div class="list-title"><?= htmlspecialchars($overdue['title']) ?></div>
                <div class="list-meta">
                  <span class="list-meta-item">
                    <i class="fas fa-user"></i>
                    <?= htmlspecialchars($overdue['member_code']) ?>
                  </span>
                  <span class="list-meta-item">
                    <i class="fas fa-calendar-times"></i>
                    Terlambat sejak <?= date('d/m/Y', strtotime($overdue['due_date'])) ?>
                  </span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <div class="quick-actions">
    <a href="books/create.php" class="quick-action-btn">
      <div class="quick-action-icon">
        <i class="fas fa-plus"></i>
      </div>
      <div class="quick-action-text">
        <h6>Tambah Buku</h6>
        <p>Tambahkan buku baru</p>
      </div>
    </a>
    
    <a href="borrow/create.php" class="quick-action-btn">
      <div class="quick-action-icon">
        <i class="fas fa-hand-holding-heart"></i>
      </div>
      <div class="quick-action-text">
        <h6>Pinjam Buku</h6>
        <p>Catat peminjaman baru</p>
      </div>
    </a>
    
    <a href="borrow/returns.php" class="quick-action-btn">
      <div class="quick-action-icon">
        <i class="fas fa-undo"></i>
      </div>
      <div class="quick-action-text">
        <h6>Kembalikan Buku</h6>
        <p>Proses pengembalian</p>
      </div>
    </a>
    
    <a href="reports.php" class="quick-action-btn">
      <div class="quick-action-icon">
        <i class="fas fa-chart-line"></i>
      </div>
      <div class="quick-action-text">
        <h6>Lihat Laporan</h6>
        <p>Statistik lengkap</p>
      </div>
    </a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>