<?php
require '../config.php';
require_login();
$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);

    if($title === '' || $author === ''){
        $errors[] = 'Judul dan Pengarang wajib diisi.';
    }
    if($quantity < 0) $errors[] = 'Jumlah tidak boleh kurang dari 0.';

    if(!$errors){
        $stmt = pdo()->prepare('INSERT INTO books (title, author, publisher, year, isbn, quantity) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$title, $author, $publisher ?: null, $year ?: null, $isbn ?: null, $quantity]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Tambah Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  
  .main-container {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 25px;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
    padding: 0;
    margin-top: 2rem;
    margin-bottom: 2rem;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
    overflow: hidden;
  }
  
  .form-header {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    padding: 2.5rem 2rem;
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
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.95;
    animation: float 3s ease-in-out infinite;
  }
  
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
  }
  
  .form-title {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }
  
  .form-subtitle {
    font-size: 1rem;
    opacity: 0.95;
    margin: 0;
  }
  
  .form-body {
    padding: 2.5rem;
  }
  
  .alert-custom {
    border: none;
    border-radius: 15px;
    padding: 1.3rem 1.5rem;
    margin-bottom: 2rem;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
    box-shadow: 0 4px 20px rgba(255, 107, 107, 0.3);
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
    gap: 0.8rem;
    margin-bottom: 0.8rem;
    font-size: 1.1rem;
    font-weight: 700;
  }
  
  .error-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.3rem;
    padding-left: 2rem;
  }
  
  .error-item:last-child {
    margin-bottom: 0;
  }
  
  .form-grid {
    display: grid;
    gap: 1.5rem;
  }
  
  .form-section {
    background: #f8f9ff;
    padding: 1.8rem;
    border-radius: 15px;
    border: 2px solid #e8e8ff;
    transition: all 0.3s ease;
  }
  
  .form-section:hover {
    border-color: #4facfe;
    box-shadow: 0 4px 20px rgba(79, 172, 254, 0.1);
  }
  
  .section-title {
    color: #4facfe;
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding-bottom: 0.8rem;
    border-bottom: 2px solid #e8e8ff;
  }
  
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
  }
  
  .form-row.single {
    grid-template-columns: 1fr;
  }
  
  .form-group {
    margin-bottom: 0;
  }
  
  .form-label {
    font-weight: 700;
    color: #333;
    margin-bottom: 0.6rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
  }
  
  .form-label i {
    color: #4facfe;
    font-size: 1rem;
  }
  
  .required-star {
    color: #ff6b6b;
    font-size: 1rem;
  }
  
  .form-control {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 0.85rem 1.2rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
  }
  
  .form-control:focus {
    border-color: #4facfe;
    box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.15);
    background: white;
    transform: translateY(-1px);
  }
  
  .input-hint {
    font-size: 0.85rem;
    color: #666;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
  }
  
  .input-hint i {
    color: #4facfe;
    font-size: 0.9rem;
  }
  
  .optional-badge {
    background: #e0e0e0;
    color: #666;
    padding: 0.2rem 0.6rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .quantity-controls {
    display: flex;
    gap: 0.5rem;
  }
  
  .quantity-btn {
    width: 40px;
    height: 40px;
    border: 2px solid #4facfe;
    background: white;
    border-radius: 10px;
    color: #4facfe;
    font-size: 1.2rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .quantity-btn:hover {
    background: #4facfe;
    color: white;
    transform: scale(1.05);
  }
  
  .quantity-btn:active {
    transform: scale(0.95);
  }
  
  .quantity-input {
    flex: 1;
    text-align: center;
    font-weight: 700;
    font-size: 1.1rem;
  }
  
  .info-box {
    background: linear-gradient(135deg, #e3f2fd 0%, #e8eaf6 100%);
    border-left: 4px solid #4facfe;
    padding: 1.2rem 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    display: flex;
    gap: 1rem;
    align-items: start;
  }
  
  .info-box i {
    color: #4facfe;
    font-size: 1.5rem;
    margin-top: 0.2rem;
  }
  
  .info-box-content {
    flex: 1;
  }
  
  .info-box-title {
    font-weight: 700;
    color: #4facfe;
    margin-bottom: 0.3rem;
  }
  
  .info-box-text {
    color: #666;
    font-size: 0.9rem;
    margin: 0;
  }
  
  .action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 2.5rem;
    padding-top: 2rem;
    border-top: 2px solid #f0f0f0;
  }
  
  .btn-save {
    flex: 2;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border: none;
    padding: 1.1rem 2rem;
    border-radius: 12px;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(79, 172, 254, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
  }
  
  .btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(79, 172, 254, 0.5);
    color: white;
  }
  
  .btn-save:active {
    transform: translateY(-1px);
  }
  
  .btn-cancel {
    flex: 1;
    background: #6c757d;
    border: none;
    padding: 1.1rem 2rem;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }
  
  .btn-cancel:hover {
    background: #5a6268;
    transform: translateY(-2px);
    color: white;
  }
  
  @media (max-width: 768px) {
    .main-container {
      margin: 1rem;
      border-radius: 20px;
    }
    
    .form-header {
      padding: 2rem 1.5rem;
    }
    
    .form-body {
      padding: 1.5rem;
    }
    
    .form-title {
      font-size: 1.8rem;
    }
    
    .form-row {
      grid-template-columns: 1fr;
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
    <div class="form-header">
      <div class="form-header-content">
        <div class="form-header-icon">
          <i class="fas fa-book-medical"></i>
        </div>
        <h2 class="form-title">Tambah Buku Baru</h2>
        <p class="form-subtitle">Lengkapi informasi buku yang akan ditambahkan ke perpustakaan</p>
      </div>
    </div>
    
    <div class="form-body">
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
          <div class="info-box-title">Informasi</div>
          <div class="info-box-text">
            Field dengan tanda <span class="required-star">*</span> wajib diisi. Data lainnya bersifat opsional.
          </div>
        </div>
      </div>
      
      <form method="post">
        <div class="form-grid">
          <!-- Informasi Dasar -->
          <div class="form-section">
            <h5 class="section-title">
              <i class="fas fa-book"></i>
              Informasi Dasar
            </h5>
            
            <div class="form-row single">
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-heading"></i>
                  Judul Buku
                  <span class="required-star">*</span>
                </label>
                <input name="title" class="form-control" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" placeholder="Masukkan judul lengkap buku" required>
                <div class="input-hint">
                  <i class="fas fa-lightbulb"></i>
                  Contoh: Harry Potter and the Philosopher's Stone
                </div>
              </div>
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-pen-nib"></i>
                  Pengarang
                  <span class="required-star">*</span>
                </label>
                <input name="author" class="form-control" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>" placeholder="Nama penulis/pengarang" required>
                <div class="input-hint">
                  <i class="fas fa-lightbulb"></i>
                  Contoh: J.K. Rowling
                </div>
              </div>
              
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-building"></i>
                  Penerbit
                  <span class="optional-badge">Opsional</span>
                </label>
                <input name="publisher" class="form-control" value="<?= htmlspecialchars($_POST['publisher'] ?? '') ?>" placeholder="Nama penerbit">
                <div class="input-hint">
                  <i class="fas fa-lightbulb"></i>
                  Contoh: Gramedia Pustaka Utama
                </div>
              </div>
            </div>
          </div>
          
          <!-- Detail Buku -->
          <div class="form-section">
            <h5 class="section-title">
              <i class="fas fa-info-circle"></i>
              Detail Buku
            </h5>
            
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-calendar-alt"></i>
                  Tahun Terbit
                  <span class="optional-badge">Opsional</span>
                </label>
                <input name="year" type="number" class="form-control" value="<?= htmlspecialchars($_POST['year'] ?? '') ?>" placeholder="<?= date('Y') ?>" min="1000" max="<?= date('Y') + 1 ?>">
                <div class="input-hint">
                  <i class="fas fa-lightbulb"></i>
                  Tahun publikasi buku
                </div>
              </div>
              
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-barcode"></i>
                  ISBN
                  <span class="optional-badge">Opsional</span>
                </label>
                <input name="isbn" class="form-control" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>" placeholder="978-XXX-XXX-XXX-X">
                <div class="input-hint">
                  <i class="fas fa-lightbulb"></i>
                  Kode ISBN 10 atau 13 digit
                </div>
              </div>
            </div>
          </div>
          
          <!-- Jumlah Stok -->
          <div class="form-section">
            <h5 class="section-title">
              <i class="fas fa-boxes"></i>
              Stok Buku
            </h5>
            
            <div class="form-group">
              <label class="form-label">
                <i class="fas fa-box"></i>
                Jumlah Buku
                <span class="required-star">*</span>
              </label>
              <div class="quantity-controls">
                <button type="button" class="quantity-btn" onclick="decreaseQty()">
                  <i class="fas fa-minus"></i>
                </button>
                <input name="quantity" id="quantityInput" type="number" class="form-control quantity-input" value="<?= htmlspecialchars($_POST['quantity'] ?? '1') ?>" min="0" required>
                <button type="button" class="quantity-btn" onclick="increaseQty()">
                  <i class="fas fa-plus"></i>
                </button>
              </div>
              <div class="input-hint">
                <i class="fas fa-lightbulb"></i>
                Jumlah eksemplar buku yang tersedia
              </div>
            </div>
          </div>
        </div>
        
        <div class="action-buttons">
          <button class="btn-save" type="submit">
            <i class="fas fa-save"></i>
            Simpan Buku
          </button>
          <a class="btn-cancel" href="index.php">
            <i class="fas fa-times"></i>
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function increaseQty() {
  const input = document.getElementById('quantityInput');
  input.value = parseInt(input.value || 0) + 1;
  input.dispatchEvent(new Event('change'));
}

function decreaseQty() {
  const input = document.getElementById('quantityInput');
  const currentValue = parseInt(input.value || 0);
  if(currentValue > 0) {
    input.value = currentValue - 1;
    input.dispatchEvent(new Event('change'));
  }
}

// Prevent negative values
document.getElementById('quantityInput').addEventListener('input', function() {
  if(this.value < 0) this.value = 0;
});
</script>
</body></html>