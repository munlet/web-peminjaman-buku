<?php
require '../config.php';
require_login();
$pdo = pdo();
$errors = [];
$success = false;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $member = trim($_POST['member_code'] ?? '');
    $borrow_id = intval($_POST['borrow_id'] ?? 0);

    if($member === '') $errors[] = 'ID Anggota wajib diisi.';
    if(!$borrow_id) $errors[] = 'Pilih peminjaman yang ingin dikembalikan.';

    if(!$errors){
        $pdo->beginTransaction();
        try{
            // set return_date to today
            $today = date('Y-m-d');
            $upd = $pdo->prepare('UPDATE borrows SET return_date = ? WHERE id = ? AND return_date IS NULL');
            $upd->execute([$today, $borrow_id]);

            // increase book quantity
            $binfo = $pdo->prepare('SELECT book_id FROM borrows WHERE id = ?');
            $binfo->execute([$borrow_id]);
            $row = $binfo->fetch();
            if($row){
                $u = $pdo->prepare('UPDATE books SET quantity = quantity + 1 WHERE id = ?');
                $u->execute([$row['book_id']]);
            }
            $pdo->commit();
            $success = true;
        } catch(Exception $e){
            $pdo->rollBack();
            $errors[] = 'Gagal proses pengembalian: '.$e->getMessage();
        }
    }
}

// fetch borrows by member that are not returned
$pending = [];
if(isset($_POST['member_code']) && $_POST['member_code'] !== ''){
    $stmt = $pdo->prepare('SELECT b.*, bk.title FROM borrows b JOIN books bk ON b.book_id=bk.id WHERE b.member_code = ? AND b.return_date IS NULL');
    $stmt->execute([$_POST['member_code']]);
    $pending = $stmt->fetchAll();
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Pengembalian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .main-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    padding: 2.5rem;
    margin-top: 2rem;
    margin-bottom: 2rem;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
  }
  
  .page-header {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 3px solid #a8edea;
  }
  
  .page-title {
    color: #00b4db;
    font-weight: 700;
    font-size: 2.2rem;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
  }
  
  .page-subtitle {
    color: #666;
    font-size: 0.95rem;
    margin-top: 0.5rem;
  }
  
  .alert-custom {
    border: none;
    border-radius: 12px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: slideIn 0.3s ease;
  }
  
  @keyframes slideIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  .alert-danger-custom {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
  }
  
  .alert-success-custom {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(86, 171, 47, 0.3);
  }
  
  .form-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 1.5rem;
  }
  
  .form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .form-label i {
    color: #00b4db;
  }
  
  .form-control, .form-select {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
  }
  
  .form-control:focus, .form-select:focus {
    border-color: #00b4db;
    box-shadow: 0 0 0 0.2rem rgba(0, 180, 219, 0.2);
  }
  
  .btn-search {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    width: 100%;
  }
  
  .btn-search:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
  }
  
  .btn-return {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(86, 171, 47, 0.3);
    width: 100%;
    font-size: 1.05rem;
  }
  
  .btn-return:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(86, 171, 47, 0.4);
    color: white;
  }
  
  .pending-books-header {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    padding: 1rem 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.7rem;
  }
  
  .pending-books-header h5 {
    margin: 0;
    color: #333;
    font-weight: 700;
  }
  
  .pending-books-header .badge {
    background: white;
    color: #00b4db;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-weight: 700;
  }
  
  .book-option {
    padding: 1rem;
    border-left: 4px solid #00b4db;
    margin-bottom: 0.5rem;
  }
  
  .no-pending {
    text-align: center;
    padding: 2rem;
    color: #999;
  }
  
  .no-pending i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
  }
  
  .info-box {
    background: #e3f2fd;
    border-left: 4px solid #2196f3;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
  }
  
  .info-box i {
    color: #2196f3;
    margin-right: 0.5rem;
  }
  
  .step-indicator {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2rem;
    position: relative;
  }
  
  .step-indicator::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 2px;
    background: #e0e0e0;
    z-index: 0;
  }
  
  .step {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 1;
  }
  
  .step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #999;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    font-weight: 700;
    transition: all 0.3s ease;
  }
  
  .step.active .step-circle {
    background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(0, 180, 219, 0.4);
  }
  
  .step.completed .step-circle {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
    color: white;
  }
  
  .step-label {
    font-size: 0.85rem;
    color: #666;
    font-weight: 600;
  }
  
  @media (max-width: 768px) {
    .main-container {
      padding: 1.5rem;
    }
    
    .page-title {
      font-size: 1.8rem;
    }
    
    .step-label {
      font-size: 0.75rem;
    }
  }
</style>
</head><body>
<?php include '../includes/header.php'; ?>
<div class="container py-4">
  <div class="main-container">
    <div class="page-header">
      <h2 class="page-title">
        <i class="fas fa-undo-alt"></i>
        Pengembalian Buku
      </h2>
      <p class="page-subtitle">Proses pengembalian buku yang dipinjam oleh anggota</p>
    </div>
    
    <div class="step-indicator">
      <div class="step <?= empty($pending) ? 'active' : 'completed' ?>">
        <div class="step-circle">1</div>
        <div class="step-label">Cari Anggota</div>
      </div>
      <div class="step <?= !empty($pending) ? 'active' : '' ?>">
        <div class="step-circle">2</div>
        <div class="step-label">Pilih Buku</div>
      </div>
      <div class="step <?= $success ? 'completed' : '' ?>">
        <div class="step-circle">3</div>
        <div class="step-label">Selesai</div>
      </div>
    </div>
    
    <?php if($success): ?>
      <div class="alert-custom alert-success-custom">
        <i class="fas fa-check-circle fa-2x"></i>
        <div>
          <strong>Berhasil!</strong>
          <div>Buku berhasil dikembalikan pada tanggal <?= date('d-m-Y') ?></div>
        </div>
      </div>
    <?php endif; ?>
    
    <?php if($errors): ?>
      <div class="alert-custom alert-danger-custom">
        <i class="fas fa-exclamation-circle fa-2x"></i>
        <div>
          <?php foreach($errors as $e): ?>
            <div><?= $e ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
    
    <div class="info-box">
      <i class="fas fa-info-circle"></i>
      <strong>Cara Penggunaan:</strong> Masukkan ID Anggota, lalu pilih buku yang akan dikembalikan dari daftar peminjaman aktif.
    </div>
    
    <div class="form-card">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">
            <i class="fas fa-id-card"></i>
            ID Anggota / Kode Member
          </label>
          <input name="member_code" class="form-control" value="<?= htmlspecialchars($_POST['member_code'] ?? '') ?>" placeholder="Masukkan ID Anggota" required>
        </div>
        <button class="btn-search" type="submit" formaction="/library/borrow/returns.php">
          <i class="fas fa-search"></i> Cari Buku yang Dipinjam
        </button>
      </form>
    </div>

    <?php if(isset($_POST['member_code']) && $_POST['member_code'] !== ''): ?>
      <?php if($pending): ?>
        <div class="pending-books-header">
          <i class="fas fa-book-open fa-2x"></i>
          <h5>Buku yang Dipinjam</h5>
          <span class="badge"><?= count($pending) ?> Buku</span>
        </div>
        
        <div class="form-card">
          <form method="post">
            <input type="hidden" name="member_code" value="<?= htmlspecialchars($_POST['member_code'] ?? '') ?>">
            <div class="mb-3">
              <label class="form-label">
                <i class="fas fa-hand-pointer"></i>
                Pilih Buku yang Dikembalikan
              </label>
              <select name="borrow_id" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                <?php foreach($pending as $p): ?>
                  <option value="<?= $p['id'] ?>">
                    📚 <?= htmlspecialchars($p['title']) ?> • Dipinjam: <?= date('d/m/Y', strtotime($p['borrow_date'])) ?> • Jatuh Tempo: <?= date('d/m/Y', strtotime($p['due_date'])) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <button class="btn-return">
              <i class="fas fa-check-double"></i> Proses Pengembalian (Tanggal Hari Ini: <?= date('d-m-Y') ?>)
            </button>
          </form>
        </div>
      <?php else: ?>
        <div class="form-card">
          <div class="no-pending">
            <i class="fas fa-clipboard-check"></i>
            <p class="mb-0"><strong>Tidak Ada Peminjaman Aktif</strong></p>
            <p style="color: #999; font-size: 0.9rem;">Anggota ini tidak memiliki buku yang sedang dipinjam.</p>
          </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
</body></html>