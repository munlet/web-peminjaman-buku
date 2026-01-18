<?php
require '../config.php';
require_login();
$pdo = pdo();
$errors = [];
$books = $pdo->query('SELECT * FROM books WHERE quantity > 0')->fetchAll();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $member_code = trim($_POST['member_code'] ?? '');
    $book_id = intval($_POST['book_id'] ?? 0);
    $borrow_date = date('Y-m-d');
    $due_date = $_POST['due_date'] ?? '';

    if($member_code === '') $errors[] = 'ID Anggota wajib diisi.';
    if(!$book_id) $errors[] = 'Pilih buku.';
    if(!$due_date) $errors[] = 'Tanggal pengembalian wajib diisi.';

    // ensure due_date at least 7 days later
    if($due_date){
        $min = date('Y-m-d', strtotime($borrow_date . ' +7 days'));
        if($due_date < $min) $errors[] = 'Tanggal pengembalian minimal 7 hari dari tanggal peminjaman.';
    }

    if(!$errors){
        // decrease book quantity and insert borrow
        $pdo->beginTransaction();
        try{
            $s = $pdo->prepare('INSERT INTO borrows (member_code, book_id, borrow_date, due_date) VALUES (?, ?, ?, ?)');
            $s->execute([$member_code, $book_id, $borrow_date, $due_date]);
            $u = $pdo->prepare('UPDATE books SET quantity = quantity - 1 WHERE id = ? AND quantity > 0');
            $u->execute([$book_id]);
            $pdo->commit();
            header('Location: index.php');
            exit;
        } catch(Exception $e){
            $pdo->rollBack();
            $errors[] = 'Gagal menyimpan peminjaman: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Tambah Peminjaman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 1rem;
  }
  
  .main-container {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 30px;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
    padding: 0;
    margin: 2rem auto;
    max-width: 850px;
    overflow: hidden;
    animation: slideUp 0.5s ease;
  }
  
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
  
  .form-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 3rem 2rem;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  
  .form-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
  }
  
  @keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }
  
  .form-header-content {
    position: relative;
    z-index: 1;
  }
  
  .form-header-icon {
    font-size: 4.5rem;
    margin-bottom: 1.2rem;
    animation: float 3s ease-in-out infinite;
    filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
  }
  
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
  }
  
  .form-title {
    font-size: 2.3rem;
    font-weight: 800;
    margin: 0 0 0.7rem 0;
    text-shadow: 0 3px 15px rgba(0, 0, 0, 0.2);
    letter-spacing: 0.5px;
  }
  
  .form-subtitle {
    font-size: 1.05rem;
    opacity: 0.95;
    margin: 0;
    font-weight: 400;
  }
  
  .form-body {
    padding: 3rem 2.5rem;
  }
  
  .step-progress {
    display: flex;
    justify-content: space-between;
    margin-bottom: 3rem;
    position: relative;
  }
  
  .step-progress::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 3px;
    background: #e0e0e0;
    z-index: 0;
  }
  
  .step-item {
    flex: 1;
    text-align: center;
    position: relative;
    z-index: 1;
  }
  
  .step-circle {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #999;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.8rem;
    font-weight: 800;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  }
  
  .step-item.active .step-circle {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: scale(1.15);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.5);
  }
  
  .step-label {
    font-size: 0.85rem;
    color: #666;
    font-weight: 600;
  }
  
  .step-item.active .step-label {
    color: #667eea;
    font-weight: 700;
  }
  
  .alert-custom {
    border: none;
    border-radius: 15px;
    padding: 1.5rem 1.8rem;
    margin-bottom: 2.5rem;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
    box-shadow: 0 6px 25px rgba(255, 107, 107, 0.4);
    animation: shake 0.5s;
  }
  
  @keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
  }
  
  .alert-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 1.15rem;
    font-weight: 700;
  }
  
  .alert-custom .error-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 0.4rem;
    padding-left: 2.5rem;
  }
  
  .alert-custom .error-item:last-child {
    margin-bottom: 0;
  }
  
  .form-section {
    margin-bottom: 2rem;
    padding: 2rem;
    background: linear-gradient(135deg, #f8f9ff 0%, #fafbff 100%);
    border-radius: 18px;
    border: 2px solid #e8e8ff;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .form-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  
  .form-section:hover {
    border-color: #667eea;
    box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
  }
  
  .form-section:hover::before {
    opacity: 1;
  }
  
  .form-label {
    font-weight: 700;
    color: #333;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 1.05rem;
  }
  
  .form-label i {
    color: #667eea;
    font-size: 1.2rem;
  }
  
  .form-label .required {
    color: #ff6b6b;
    font-size: 1rem;
    margin-left: 0.2rem;
  }
  
  .form-control, .form-select {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 1rem 1.3rem;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    background: white;
  }
  
  .form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.15);
    background: white;
    transform: translateY(-1px);
  }
  
  .form-select {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23667eea' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 16px 12px;
  }
  
  .input-hint {
    font-size: 0.9rem;
    color: #777;
    margin-top: 0.7rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    padding-left: 0.2rem;
  }
  
  .input-hint i {
    color: #667eea;
  }
  
  .info-box {
    background: linear-gradient(135deg, #e3f2fd 0%, #e8eaf6 100%);
    border-left: 5px solid #667eea;
    padding: 1.3rem 1.6rem;
    border-radius: 12px;
    margin-bottom: 2.5rem;
    display: flex;
    gap: 1.2rem;
    align-items: start;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
  }
  
  .info-box i {
    color: #667eea;
    font-size: 1.8rem;
    margin-top: 0.2rem;
  }
  
  .info-box-content {
    flex: 1;
  }
  
  .info-box-title {
    font-weight: 700;
    color: #667eea;
    margin-bottom: 0.5rem;
    font-size: 1.05rem;
  }
  
  .info-box-text {
    color: #666;
    font-size: 0.95rem;
    margin: 0;
    line-height: 1.6;
  }
  
  .date-preview {
    background: white;
    border: 2px solid #e8e8ff;
    padding: 1.5rem;
    border-radius: 15px;
    margin-top: 1.2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
  }
  
  .date-preview:hover {
    border-color: #667eea;
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.15);
  }
  
  .date-item {
    text-align: center;
    flex: 1;
  }
  
  .date-label {
    font-size: 0.8rem;
    color: #999;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
  }
  
  .date-value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #667eea;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }
  
  .date-arrow {
    color: #667eea;
    font-size: 1.8rem;
    animation: bounce 2s infinite;
  }
  
  @keyframes bounce {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(5px); }
  }
  
  .action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 3rem;
    padding-top: 2.5rem;
    border-top: 2px solid #f0f0f0;
  }
  
  .btn-save {
    flex: 2;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 1.2rem 2.5rem;
    border-radius: 15px;
    color: white;
    font-weight: 700;
    font-size: 1.15rem;
    transition: all 0.3s ease;
    box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
    position: relative;
    overflow: hidden;
  }
  
  .btn-save::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    transform: translate(-50%, -50%);
    transition: width 0.5s, height 0.5s;
  }
  
  .btn-save:hover::before {
    width: 300px;
    height: 300px;
  }
  
  .btn-save:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 35px rgba(102, 126, 234, 0.6);
    color: white;
  }
  
  .btn-save:active {
    transform: translateY(-2px);
  }
  
  .btn-cancel {
    flex: 1;
    background: #6c757d;
    border: none;
    padding: 1.2rem 2rem;
    border-radius: 15px;
    color: white;
    font-weight: 600;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
  }
  
  .btn-cancel:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    color: white;
  }
  
  @media (max-width: 768px) {
    body {
      padding: 0.5rem;
    }
    
    .main-container {
      margin: 1rem auto;
      border-radius: 20px;
    }
    
    .form-header {
      padding: 2.5rem 1.5rem;
    }
    
    .form-body {
      padding: 2rem 1.5rem;
    }
    
    .form-title {
      font-size: 1.8rem;
    }
    
    .form-section {
      padding: 1.5rem;
    }
    
    .action-buttons {
      flex-direction: column;
    }
    
    .date-preview {
      flex-direction: column;
      gap: 1.5rem;
    }
    
    .date-arrow {
      transform: rotate(90deg);
    }
    
    .step-progress {
      margin-bottom: 2rem;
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
    <div class="form-header">
      <div class="form-header-content">
        <div class="form-header-icon">
          <i class="fas fa-hand-holding-heart"></i>
        </div>
        <h2 class="form-title">Tambah Peminjaman Buku</h2>
        <p class="form-subtitle">Lengkapi formulir peminjaman untuk mencatat transaksi buku</p>
      </div>
    </div>
    
    <div class="form-body">
      <div class="step-progress">
        <div class="step-item active">
          <div class="step-circle">1</div>
          <div class="step-label">Data Anggota</div>
        </div>
        <div class="step-item active">
          <div class="step-circle">2</div>
          <div class="step-label">Pilih Buku</div>
        </div>
        <div class="step-item active">
          <div class="step-circle">3</div>
          <div class="step-label">Jadwal</div>
        </div>
      </div>
      
      <?php if($errors): ?>
        <div class="alert-custom">
          <div class="alert-header">
            <i class="fas fa-exclamation-triangle fa-2x"></i>
            Terjadi Kesalahan!
          </div>
          <?php foreach($errors as $e): ?>
            <div class="error-item">
              <i class="fas fa-times-circle"></i>
              <?= $e ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      
      <div class="info-box">
        <i class="fas fa-info-circle"></i>
        <div class="info-box-content">
          <div class="info-box-title">Panduan Peminjaman</div>
          <div class="info-box-text">
            Pastikan ID anggota terdaftar dan buku yang dipilih masih tersedia. Masa peminjaman minimal 7 hari dari hari ini untuk memberikan waktu membaca yang cukup.
          </div>
        </div>
      </div>
      
      <form method="post">
        <div class="form-section">
          <label class="form-label">
            <i class="fas fa-id-card-alt"></i>
            ID Anggota / Kode Member
            <span class="required">*</span>
          </label>
          <input name="member_code" class="form-control" value="<?= htmlspecialchars($_POST['member_code'] ?? '') ?>" placeholder="Contoh: MBR001, ANGGOTA-123" required autofocus>
          <div class="input-hint">
            <i class="fas fa-lightbulb"></i>
            Masukkan kode identitas anggota yang terdaftar di perpustakaan
          </div>
        </div>
        
        <div class="form-section">
          <label class="form-label">
            <i class="fas fa-book"></i>
            Pilih Buku yang Akan Dipinjam
            <span class="required">*</span>
          </label>
          <select name="book_id" class="form-select" required>
            <option value="">-- Pilih Buku yang Tersedia --</option>
            <?php foreach($books as $b): ?>
              <option value="<?= $b['id'] ?>" <?= (isset($_POST['book_id']) && $_POST['book_id']==$b['id']) ? 'selected' : '' ?>>
                📚 <?= htmlspecialchars($b['title']) ?> • Stok: <?= $b['quantity'] ?> tersedia
              </option>
            <?php endforeach; ?>
          </select>
          <div class="input-hint">
            <i class="fas fa-box"></i>
            Hanya menampilkan buku dengan stok tersedia untuk dipinjam
          </div>
        </div>
        
        <div class="form-section">
          <label class="form-label">
            <i class="fas fa-calendar-alt"></i>
            Tanggal Jatuh Tempo Pengembalian
            <span class="required">*</span>
          </label>
          <input name="due_date" type="date" class="form-control" value="<?= htmlspecialchars($_POST['due_date'] ?? date('Y-m-d', strtotime('+7 days'))) ?>" min="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
          <div class="input-hint">
            <i class="fas fa-clock"></i>
            Tentukan kapan buku harus dikembalikan (minimal 7 hari dari sekarang)
          </div>
          
          <div class="date-preview">
            <div class="date-item">
              <div class="date-label">Dipinjam</div>
              <div class="date-value">
                <i class="fas fa-calendar-check"></i>
                <?= date('d M Y') ?>
              </div>
            </div>
            <div class="date-arrow">
              <i class="fas fa-arrow-right"></i>
            </div>
            <div class="date-item">
              <div class="date-label">Harus Kembali</div>
              <div class="date-value">
                <i class="fas fa-calendar-times"></i>
                <span id="dueDateDisplay"><?= date('d M Y', strtotime('+7 days')) ?></span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="action-buttons">
          <button class="btn-save" type="submit">
            <i class="fas fa-check-circle"></i>
            Simpan Peminjaman
          </button>
          <a class="btn-cancel" href="index.php">
            <i class="fas fa-times-circle"></i>
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Update date preview when user changes due date
document.querySelector('input[name="due_date"]').addEventListener('change', function() {
  const date = new Date(this.value);
  const options = { day: '2-digit', month: 'short', year: 'numeric' };
  const formatted = date.toLocaleDateString('id-ID', options);
  document.getElementById('dueDateDisplay').innerHTML = '<i class="fas fa-calendar-times"></i> ' + formatted;
});
</script>
</body></html>