<?php
$username = $_SESSION['username_kedaimatcha'] ?? '';
?>
<nav class="navbar navbar-expand navbar-matcha">
  <div class="container-fluid">
    <a class="navbar-brand text-white d-flex align-items-center" href="." style="gap: 10px;">
      <div style="font-size: 1.8em; background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 8px;">
        🥤
      </div>
      <strong style="letter-spacing: 1px;">Kedai Matcha</strong>
    </a>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <?php 
            // Tampilkan email jika ada, jika tidak tampilkan username saja
            echo isset($hasil['email']) && !empty($hasil['email']) ? $hasil['email'] : $hasil['username']; 
            ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li><a class="dropdown-item" href="index.php?x=profil&username=index.php?x=ubahpass&username=<?= urlencode($username); ?>"><i class="bi bi-person-circle"></i> Profile</a></li>
            <li><a class="dropdown-item" href="index.php?x=ubahpass&username=<?= urlencode($username); ?>"><i class="bi bi-gear"></i> Ubah Password</a></li>
            <li><a class="dropdown-item" href="logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>