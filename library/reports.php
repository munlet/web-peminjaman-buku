<?php
require 'config.php';
require_login();
$pdo = pdo();

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$where = [];
$params = [];
$sql = 'SELECT b.title, br.member_code, br.borrow_date, br.due_date, br.return_date FROM borrows br JOIN books b ON br.book_id = b.id';

if($from){
    $where[] = 'br.borrow_date >= ?';
    $params[] = $from;
}
if($to){
    $where[] = 'br.borrow_date <= ?';
    $params[] = $to;
}
if($where) $sql .= ' WHERE ' . implode(' AND ', $where);

$sql .= ' ORDER BY br.borrow_date DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Calculate statistics
$totalBorrows = count($rows);
$returned = count(array_filter($rows, fn($r) => $r['return_date'] !== null));
$pending = $totalBorrows - $returned;
$overdue = 0;
$today = date('Y-m-d');
foreach($rows as $r) {
    if(!$r['return_date'] && $r['due_date'] < $today) {
        $overdue++;
    }
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Laporan Peminjaman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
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
    padding-bottom: 1.5rem;
    border-bottom: 3px solid #00b4db;
    flex-wrap: wrap;
    gap: 1rem;
  }
  
  .page-title {
    color: #00b4db;
    font-weight: 700;
    font-size: 2rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.7rem;
  }
  
  .export-buttons {
    display: flex;
    gap: 0.5rem;
  }
  
  .btn-export {
    background: white;
    border: 2px solid #00b4db;
    color: #00b4db;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
  }
  
  .btn-export:hover {
    background: #00b4db;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 180, 219, 0.3);
  }
  
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
  }
  
  .stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border-left: 4px solid;
  }
  
  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
  }
  
  .stat-card.blue {
    border-left-color: #00b4db;
  }
  
  .stat-card.green {
    border-left-color: #2e7d32;
  }
  
  .stat-card.orange {
    border-left-color: #f57c00;
  }
  
  .stat-card.red {
    border-left-color: #c62828;
  }
  
  .stat-header {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 0.8rem;
  }
  
  .stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
  }
  
  .stat-card.blue .stat-icon {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #00b4db;
  }
  
  .stat-card.green .stat-icon {
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    color: #2e7d32;
  }
  
  .stat-card.orange .stat-icon {
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    color: #f57c00;
  }
  
  .stat-card.red .stat-icon {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
    color: #c62828;
  }
  
  .stat-value {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
  }
  
  .stat-card.blue .stat-value {
    color: #00b4db;
  }
  
  .stat-card.green .stat-value {
    color: #2e7d32;
  }
  
  .stat-card.orange .stat-value {
    color: #f57c00;
  }
  
  .stat-card.red .stat-value {
    color: #c62828;
  }
  
  .stat-label {
    color: #666;
    font-size: 0.9rem;
    font-weight: 600;
    margin: 0;
  }
  
  .filter-card {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    margin-bottom: 2rem;
  }
  
  .filter-title {
    color: #333;
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .filter-title i {
    color: #00b4db;
  }
  
  .form-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
  }
  
  .form-control {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 0.7rem 1rem;
    transition: all 0.3s ease;
  }
  
  .form-control:focus {
    border-color: #00b4db;
    box-shadow: 0 0 0 0.2rem rgba(0, 180, 219, 0.15);
  }
  
  .btn-filter {
    background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
    border: none;
    color: white;
    padding: 0.7rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 180, 219, 0.3);
    width: 100%;
  }
  
  .btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 180, 219, 0.4);
    color: white;
  }
  
  .btn-reset {
    background: white;
    border: 2px solid #e0e0e0;
    color: #666;
    padding: 0.7rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    text-decoration: none;
    display: inline-block;
    text-align: center;
  }
  
  .btn-reset:hover {
    border-color: #00b4db;
    color: #00b4db;
    background: #f8f9fa;
  }
  
  .table-container {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  }
  
  .table-header {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-bottom: 2px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .table-header-title {
    font-weight: 700;
    color: #333;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .record-count {
    background: #00b4db;
    color: white;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
  }
  
  .table {
    margin: 0;
  }
  
  .table thead {
    background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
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
    background: linear-gradient(to right, #e3f2fd, #fff);
    transform: scale(1.01);
  }
  
  .table tbody td {
    padding: 1rem;
    vertical-align: middle;
    color: #333;
  }
  
  .book-title {
    font-weight: 600;
    color: #333;
  }
  
  .member-badge {
    background: #e3f2fd;
    color: #00b4db;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.9rem;
  }
  
  .date-badge {
    background: #f5f5f5;
    color: #666;
    padding: 0.3rem 0.8rem;
    border-radius: 8px;
    font-weight: 500;
    display: inline-block;
    font-size: 0.85rem;
  }
  
  .status-returned {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .status-pending {
    background: #fff3e0;
    color: #f57c00;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .status-overdue {
    background: #ffebee;
    color: #c62828;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    animation: pulse 2s infinite;
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
  }
  
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
  }
  
  .empty-state i {
    font-size: 5rem;
    color: #00b4db;
    opacity: 0.3;
    margin-bottom: 1rem;
  }
  
  .empty-state-title {
    font-size: 1.3rem;
    color: #333;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }
  
  .empty-state-text {
    color: #999;
  }
  
  @media (max-width: 768px) {
    .page-header {
      flex-direction: column;
      text-align: center;
    }
    
    .page-title {
      font-size: 1.5rem;
    }
    
    .table-container {
      overflow-x: auto;
    }
    
    .export-buttons {
      width: 100%;
      flex-direction: column;
    }
    
    .btn-export {
      width: 100%;
      justify-content: center;
    }
  }
  
  @media print {
    body {
      background: white;
    }
    
    .filter-card,
    .export-buttons,
    .stats-grid {
      display: none;
    }
    
    .main-container {
      box-shadow: none;
    }
  }
</style>
</head><body>
<?php include 'includes/header.php'; ?>
<div class="container py-4">
  <div class="main-container">
    <div class="page-header">
      <h2 class="page-title">
        <i class="fas fa-chart-line"></i>
        Laporan Peminjaman Buku
      </h2>
      <div class="export-buttons">
        <button class="btn-export" onclick="window.print()">
          <i class="fas fa-print"></i> Cetak
        </button>
        <button class="btn-export" onclick="exportToCSV()">
          <i class="fas fa-file-csv"></i> Export CSV
        </button>
      </div>
    </div>
    
    <div class="stats-grid">
      <div class="stat-card blue">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-book-open"></i>
          </div>
          <div>
            <h3 class="stat-value"><?= $totalBorrows ?></h3>
            <p class="stat-label">Total Peminjaman</p>
          </div>
        </div>
      </div>
      
      <div class="stat-card green">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <div>
            <h3 class="stat-value"><?= $returned ?></h3>
            <p class="stat-label">Sudah Dikembalikan</p>
          </div>
        </div>
      </div>
      
      <div class="stat-card orange">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-clock"></i>
          </div>
          <div>
            <h3 class="stat-value"><?= $pending ?></h3>
            <p class="stat-label">Belum Dikembalikan</p>
          </div>
        </div>
      </div>
      
      <div class="stat-card red">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div>
            <h3 class="stat-value"><?= $overdue ?></h3>
            <p class="stat-label">Terlambat</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="filter-card">
      <h5 class="filter-title">
        <i class="fas fa-filter"></i>
        Filter Laporan
      </h5>
      <form class="row g-3" method="get">
        <div class="col-md-5">
          <label class="form-label">Tanggal Mulai</label>
          <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from) ?>">
        </div>
        <div class="col-md-5">
          <label class="form-label">Tanggal Akhir</label>
          <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to) ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <button class="btn-filter" type="submit">
            <i class="fas fa-search"></i> Filter
          </button>
        </div>
        <?php if($from || $to): ?>
          <div class="col-12">
            <a href="?" class="btn-reset">
              <i class="fas fa-redo"></i> Reset Filter
            </a>
          </div>
        <?php endif; ?>
      </form>
    </div>
    
    <div class="table-container">
      <div class="table-header">
        <h5 class="table-header-title">
          <i class="fas fa-table"></i>
          Data Peminjaman
        </h5>
        <span class="record-count"><?= count($rows) ?> Data</span>
      </div>
      
      <?php if(empty($rows)): ?>
        <div class="empty-state">
          <i class="fas fa-inbox"></i>
          <div class="empty-state-title">Tidak Ada Data</div>
          <div class="empty-state-text">
            Belum ada data peminjaman<?= ($from || $to) ? ' untuk periode yang dipilih' : '' ?>.
          </div>
        </div>
      <?php else: ?>
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th><i class="fas fa-book"></i> Judul Buku</th>
              <th><i class="fas fa-user"></i> ID Anggota</th>
              <th><i class="fas fa-calendar-plus"></i> Tgl Pinjam</th>
              <th><i class="fas fa-calendar-times"></i> Jatuh Tempo</th>
              <th><i class="fas fa-undo"></i> Pengembalian</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach($rows as $r): ?>
            <?php
              $isOverdue = !$r['return_date'] && $r['due_date'] < $today;
            ?>
            <tr>
              <td><span class="book-title"><?= htmlspecialchars($r['title']) ?></span></td>
              <td>
                <span class="member-badge">
                  <i class="fas fa-id-card"></i>
                  <?= htmlspecialchars($r['member_code']) ?>
                </span>
              </td>
              <td><span class="date-badge"><?= date('d/m/Y', strtotime($r['borrow_date'])) ?></span></td>
              <td><span class="date-badge"><?= date('d/m/Y', strtotime($r['due_date'])) ?></span></td>
              <td>
                <?php if($r['return_date']): ?>
                  <span class="status-returned">
                    <i class="fas fa-check-circle"></i>
                    <?= date('d/m/Y', strtotime($r['return_date'])) ?>
                  </span>
                <?php elseif($isOverdue): ?>
                  <span class="status-overdue">
                    <i class="fas fa-exclamation-circle"></i>
                    Terlambat
                  </span>
                <?php else: ?>
                  <span class="status-pending">
                    <i class="fas fa-clock"></i>
                    Belum Dikembalikan
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function exportToCSV() {
  const rows = <?= json_encode($rows) ?>;
  
  if(rows.length === 0) {
    alert('Tidak ada data untuk di-export');
    return;
  }
  
  let csv = 'Judul Buku,ID Anggota,Tanggal Pinjam,Jatuh Tempo,Pengembalian\n';
  
  rows.forEach(row => {
    const returnDate = row.return_date || 'Belum Dikembalikan';
    csv += `"${row.title}","${row.member_code}","${row.borrow_date}","${row.due_date}","${returnDate}"\n`;
  });
  
  const blob = new Blob([csv], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `laporan_peminjaman_${new Date().toISOString().split('T')[0]}.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  window.URL.revokeObjectURL(url);
}
</script>
</body></html>