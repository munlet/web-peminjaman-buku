<?php
if(session_status() === PHP_SESSION_NONE) session_start();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/library/index.php">Perpustakaan</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/library/books/index.php">Buku</a></li>
        <li class="nav-item"><a class="nav-link" href="/library/borrow/index.php">Peminjaman</a></li>
        <li class="nav-item"><a class="nav-link" href="/library/borrow/returns.php">Pengembalian</a></li>
        <li class="nav-item"><a class="nav-link" href="/library/search.php">Pencarian</a></li>
        <li class="nav-item"><a class="nav-link" href="/library/reports.php">Laporan</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['admin'])): ?>
        <li class="nav-item"><span class="nav-link">Hi, <?=htmlspecialchars($_SESSION['admin'])?></span></li>
        <li class="nav-item"><a class="nav-link" href="/library/logout.php">Logout</a></li>
        <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="/library/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
