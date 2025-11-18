<?php
if($_SESSION['level_kedaimatcha'] == 1){
  ?>

<div class="col-lg-3">
  <nav class="navbar navbar-expand-lg bg-white rounded-3 border mt-2">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header" style="width:250px">
          <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'active' : 'link-dark'; ?>" 
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'background-color: #007bff;' : ''; ?>"
                 aria-current="page" href="home">
                <i class="bi bi-speedometer2"></i> Dashboard
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'menu')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'menu')) ? 'background-color: #007bff;' : ''; ?>"
                 href="menu">
                <i class="bi bi-journal-text"></i> Daftar Menu
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'order')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'order')) ? 'background-color: #007bff;' : ''; ?>"
                 href="order">
                <i class="bi bi-cart4"></i> Order
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'dapur')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'dapur')) ? 'background-color: #007bff;' : ''; ?>"
                 href="dapur">
                <i class="bi bi-egg-fried"></i> Dapur
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&   $_GET['x'] == 'user')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&   $_GET['x'] == 'user')) ? 'background-color: #007bff;' : ''; ?>"
                 href="user">
                <i class="bi bi-people-fill"></i> User
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&   $_GET['x'] == 'report')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&   $_GET['x'] == 'report')) ? 'background-color: #007bff;' : ''; ?>"
                 href="report">
                <i class="bi bi-file-earmark-text"></i> Report
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</div>

  <?php
}
?>



<?php
if($_SESSION['level_kedaimatcha'] == 2){
  ?>

<div class="col-lg-3">
  <nav class="navbar navbar-expand-lg bg-white rounded-3 border mt-2">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header" style="width:250px">
          <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'active' : 'link-dark'; ?>" 
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'background-color: #007bff;' : ''; ?>"
                 aria-current="page" href="home">
                <i class="bi bi-speedometer2"></i> Dashboard
              </a>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'order')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'order')) ? 'background-color: #007bff;' : ''; ?>"
                 href="order">
                <i class="bi bi-cart4"></i> Order
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</div>

  <?php
}
?>

<?php
if($_SESSION['level_kedaimatcha'] == 4){
  ?>

<div class="col-lg-3">
  <nav class="navbar navbar-expand-lg bg-white rounded-3 border mt-2">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header" style="width:250px">
          <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'active' : 'link-dark'; ?>" 
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'background-color: #007bff;' : ''; ?>"
                 aria-current="page" href="home">
                <i class="bi bi-speedometer2"></i> Dashboard
              </a>
            </li>
           <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'dapur')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'dapur')) ? 'background-color: #007bff;' : ''; ?>"
                 href="dapur">
                <i class="bi bi-egg-fried"></i> Dapur
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</div>

  <?php
}
?>

<?php
if($_SESSION['level_kedaimatcha'] == 3){
  ?>

<div class="col-lg-3">
  <nav class="navbar navbar-expand-lg bg-white rounded-3 border mt-2">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header" style="width:250px">
          <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'active' : 'link-dark'; ?>" 
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'home' ) || !isset($_GET['x'])) ? 'background-color: #007bff;' : ''; ?>"
                 aria-current="page" href="home">
                <i class="bi bi-speedometer2"></i> Dashboard
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'menu')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'menu')) ? 'background-color: #007bff;' : ''; ?>"
                 href="menu">
                <i class="bi bi-journal-text"></i> Daftar Menu
              </a>
            </li>
            <li class="nav-item mb-2">
              <a class="nav-link ps-3 <?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'order')) ? 'active' : 'link-dark'; ?>"
                 style="<?php echo ((isset($_GET['x']) &&  $_GET['x'] == 'order')) ? 'background-color: #007bff;' : ''; ?>"
                 href="order">
                <i class="bi bi-cart4"></i> Order
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</div>

  <?php
}
?>
