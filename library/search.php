<?php
require 'config.php';
require_login();
$pdo = pdo();
$results = [];
$q = trim($_GET['q'] ?? '');
if($q !== ''){
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare('SELECT * FROM books WHERE title LIKE ? OR author LIKE ?');
    $stmt->execute([$like, $like]);
    $results = $stmt->fetchAll();
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Pencarian Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #ffecd2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .search-hero {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    padding: 3rem 2rem;
    margin-top: 2rem;
    text-align: center;
  }
  
  .search-title {
    color: #ff6b9d;
    font-weight: 700;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
  }
  
  .search-subtitle {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 2rem;
  }
  
  .search-box {
    max-width: 700px;
    margin: 0 auto;
    position: relative;
  }
  
  .search-input-wrapper {
    position: relative;
    margin-bottom: 1rem;
  }
  
  .search-input {
    width: 100%;
    padding: 1rem 3.5rem 1rem 3.5rem;
    border: 3px solid #ff9a9e;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 154, 158, 0.2);
  }
  
  .search-input:focus {
    outline: none;
    border-color: #ff6b9d;
    box-shadow: 0 6px 25px rgba(255, 107, 157, 0.4);
  }
  
  .search-icon {
    position: absolute;
    left: 1.3rem;
    top: 50%;
    transform: translateY(-50%);
    color: #ff6b9d;
    font-size: 1.3rem;
  }
  
  .clear-icon {
    position: absolute;
    right: 1.3rem;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.3s ease;
  }
  
  .clear-icon:hover {
    color: #ff6b9d;
    transform: translateY(-50%) scale(1.2);
  }
  
  .btn-search {
    background: linear-gradient(135deg, #ff6b9d 0%, #c471ed 100%);
    border: none;
    padding: 1rem 3rem;
    border-radius: 50px;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 107, 157, 0.4);
    width: 100%;
  }
  
  .btn-search:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 107, 157, 0.5);
    color: white;
  }
  
  .results-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    padding: 2rem;
    margin-top: 2rem;
    margin-bottom: 2rem;
  }
  
  .results-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 3px solid #ff9a9e;
    flex-wrap: wrap;
    gap: 1rem;
  }
  
  .results-title {
    color: #ff6b9d;
    font-weight: 700;
    font-size: 1.5rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .results-count {
    background: linear-gradient(135deg, #ff6b9d 0%, #c471ed 100%);
    color: white;
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
  }
  
  .search-query {
    color: #ff6b9d;
    font-weight: 700;
  }
  
  .book-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    border: 2px solid #f0f0f0;
    display: flex;
    gap: 1.5rem;
    align-items: start;
  }
  
  .book-card:hover {
    transform: translateX(10px);
    box-shadow: 0 8px 25px rgba(255, 107, 157, 0.2);
    border-color: #ff9a9e;
  }
  
  .book-icon {
    width: 60px;
    height: 80px;
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(255, 154, 158, 0.3);
  }
  
  .book-details {
    flex: 1;
  }
  
  .book-id {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.85rem;
    display: inline-block;
    margin-bottom: 0.5rem;
  }
  
  .book-title {
    color: #333;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
  }
  
  .book-author {
    color: #666;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.8rem;
  }
  
  .book-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
  }
  
  .meta-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
  }
  
  .meta-year {
    background: #fff3e0;
    color: #f57c00;
  }
  
  .meta-qty {
    background: #e8f5e9;
    color: #2e7d32;
  }
  
  .meta-qty.low {
    background: #ffebee;
    color: #c62828;
  }
  
  .meta-qty.medium {
    background: #fff3e0;
    color: #f57c00;
  }
  
  .no-results {
    text-align: center;
    padding: 4rem 2rem;
  }
  
  .no-results-icon {
    font-size: 5rem;
    color: #ff9a9e;
    opacity: 0.5;
    margin-bottom: 1rem;
  }
  
  .no-results-title {
    font-size: 1.5rem;
    color: #333;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .no-results-text {
    color: #999;
    font-size: 1rem;
  }
  
  .search-tips {
    background: #fff3e0;
    border-left: 4px solid #f57c00;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    margin-top: 2rem;
  }
  
  .search-tips h6 {
    color: #f57c00;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .search-tips ul {
    margin: 0;
    padding-left: 1.5rem;
    color: #666;
  }
  
  @media (max-width: 768px) {
    .search-title {
      font-size: 2rem;
    }
    
    .book-card {
      flex-direction: column;
      text-align: center;
    }
    
    .book-icon {
      margin: 0 auto;
    }
    
    .book-author, .book-meta {
      justify-content: center;
    }
    
    .results-header {
      flex-direction: column;
      text-align: center;
    }
  }
</style>
</head><body>
<?php include 'includes/header.php'; ?>
<div class="container py-4">
  <div class="search-hero">
    <h2 class="search-title">
      <i class="fas fa-search"></i>
      Pencarian Buku
    </h2>
    <p class="search-subtitle">Temukan buku favorit Anda dengan mudah</p>
    
    <div class="search-box">
      <form method="get">
        <div class="search-input-wrapper">
          <i class="fas fa-search search-icon"></i>
          <input name="q" class="search-input" placeholder="Cari berdasarkan judul atau pengarang..." value="<?= htmlspecialchars($q) ?>" autocomplete="off">
          <?php if($q !== ''): ?>
            <i class="fas fa-times-circle clear-icon" onclick="document.querySelector('.search-input').value=''; this.closest('form').submit();"></i>
          <?php endif; ?>
        </div>
        <button class="btn-search" type="submit">
          <i class="fas fa-search"></i> Cari Sekarang
        </button>
      </form>
      
      <?php if($q === ''): ?>
        <div class="search-tips">
          <h6><i class="fas fa-lightbulb"></i> Tips Pencarian:</h6>
          <ul>
            <li>Ketik judul buku atau nama pengarang</li>
            <li>Gunakan kata kunci yang spesifik untuk hasil lebih akurat</li>
            <li>Pencarian tidak case-sensitive</li>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if($q !== ''): ?>
    <div class="results-container">
      <div class="results-header">
        <h4 class="results-title">
          <i class="fas fa-list-ul"></i>
          Hasil Pencarian: <span class="search-query">"<?=htmlspecialchars($q)?>"</span>
        </h4>
        <span class="results-count">
          <i class="fas fa-book"></i> <?= count($results) ?> Buku Ditemukan
        </span>
      </div>
      
      <?php if(empty($results)): ?>
        <div class="no-results">
          <div class="no-results-icon">
            <i class="fas fa-book-open"></i>
          </div>
          <div class="no-results-title">Tidak Ada Hasil Ditemukan</div>
          <div class="no-results-text">
            Maaf, tidak ada buku yang cocok dengan pencarian Anda.<br>
            Coba gunakan kata kunci yang berbeda.
          </div>
        </div>
      <?php else: ?>
        <?php foreach($results as $r): ?>
          <div class="book-card">
            <div class="book-icon">
              <i class="fas fa-book"></i>
            </div>
            <div class="book-details">
              <div class="book-id">#<?= $r['id'] ?></div>
              <div class="book-title"><?= htmlspecialchars($r['title']) ?></div>
              <div class="book-author">
                <i class="fas fa-pen-nib"></i>
                <?= htmlspecialchars($r['author']) ?>
              </div>
              <div class="book-meta">
                <span class="meta-badge meta-year">
                  <i class="fas fa-calendar-alt"></i>
                  <?= $r['year'] ?>
                </span>
                <?php 
                  $qtyClass = '';
                  if($r['quantity'] <= 2) $qtyClass = 'low';
                  elseif($r['quantity'] <= 5) $qtyClass = 'medium';
                ?>
                <span class="meta-badge meta-qty <?= $qtyClass ?>">
                  <i class="fas fa-box"></i>
                  Stok: <?= $r['quantity'] ?>
                </span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
</body></html>