<<<<<<< HEAD
<style>
  .user-img{
        position: absolute;
        height: 27px;
        width: 27px;
        object-fit: cover;
        left: -7%;
        top: -12%;
  }
  .btn-rounded{
        border-radius: 50px;
  }
</style>
<!-- Navbar -->
      <style>
        #login-nav {
          position: fixed !important;
          top: 0 !important;
          z-index: 1037;
          padding: 0.3em 2.5em !important;
        }
        #top-Nav{
          top: 2.3em;
        }
        .text-sm .layout-navbar-fixed .wrapper .main-header ~ .content-wrapper, .layout-navbar-fixed .wrapper .main-header.text-sm ~ .content-wrapper {
          margin-top: calc(3.6) !important;
          padding-top: calc(3.2em) !important
      }
      </style>
      <nav class="w-100 px-2 py-1 position-fixed top-0 bg-dark text-light" id="login-nav">
        <div class="d-flex justify-content-between w-100">
          <div>
            <span class="mr-2"><i class="fa fa-phone mr-1"></i> <?= $_settings->info('contact') ?></span>
          </div>
          <div>
            <?php if($_settings->userdata('id') > 0): ?>
              <span class="mx-2"><img src="<?= validate_image($_settings->userdata('avatar')) ?>" alt="User Avatar" id="student-img-avatar"></span>
              <span class="mx-2">Howdy, <?= !empty($_settings->userdata('username')) ? $_settings->userdata('username') : $_settings->userdata('email') ?></span>
            <?php if($_settings->userdata('login_type') == 1): ?>
              <span class="mx-1"><a href="<?= base_url.'classes/Login.php?f=logout' ?>"><i class="fa fa-power-off"></i></a></span>
            <?php else: ?>
              <span class="mx-1"><a href="<?= base_url.'classes/Login.php?f=client_logout' ?>"><i class="fa fa-power-off"></i></a></span>
            <?php endif; ?>
            <?php else: ?>
              <a href="./admin" class="mx-2 text-light">Admin Login</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
      <nav class="main-header navbar navbar-expand navbar-light border-0 text-sm bg-gradient-light" id='top-Nav'>
        
        <div class="container">
          <a href="./" class="navbar-brand">
            <img src="<?php echo validate_image($_settings->info('logo'))?>" alt="Site Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span><?= $_settings->info('short_name') ?></span>
          </a>

          <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse order-3" id="navbarCollapse">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
              <li class="nav-item">
                <a href="./" class="nav-link <?= isset($page) && $page =='home' ? "active" : "" ?>">Home</a>
              </li>
              <li class="nav-item">
                <a href="./?page=schedules" class="nav-link <?= isset($page) && $page =='schedules' ? "active" : "" ?>">Schedules</a>
              </li>
              <li class="nav-item">
                <a href="./?page=about" class="nav-link <?= isset($page) && $page =='about' ? "active" : "" ?>">About Us</a>
              </li>
              <li class="nav-item">
                <a href="./?page=contact_us" class="nav-link <?= isset($page) && $page =='contact_us' ? "active" : "" ?>">Contact Us</a>
              </li>
              <?php if($_settings->userdata('id') > 0 && $_settings->userdata('login_type' != 1)): ?>
              <li class="nav-item">
                <a href="./?page=profile" class="nav-link <?= isset($page) && $page =='profile' ? "active" : "" ?>">Profile</a>
              </li>
              <?php endif; ?>
              <!-- <li class="nav-item">
                <a href="#" class="nav-link">Contact</a>
              </li> -->
            </ul>

            
          </div>
          <!-- Right navbar links -->
          <div class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
          </div>
        </div>
      </nav>
      <!-- /.navbar -->
      <script>
        $(function(){
          
        })
      </script>
=======
<?php
$currentPage = isset($page) ? (string)$page : 'home';
$loggedIn = isset($_settings) && (int)$_settings->userdata('id') > 0;
$isAdmin = $loggedIn && (int)$_settings->userdata('login_type') === 1;
$loginUrl = $isAdmin ? base_url . 'admin/' : base_url . 'admin/login.php';
?>
<nav class="kai-navbar" aria-label="Navigasi utama">
    <div class="kai-container kai-nav-inner">
        <a class="kai-brand" href="<?= htmlspecialchars(base_url, ENT_QUOTES, 'UTF-8') ?>" aria-label="KAI Commuter Beranda">
            <span class="kai-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><rect x="6" y="4" width="20" height="24" rx="5" fill="#fff"/><rect x="9" y="8" width="14" height="8" rx="2" fill="#146ba8"/><rect x="8" y="19" width="16" height="3" rx="1" fill="#f26b3a"/><circle cx="11" cy="25" r="1.5" fill="#102b46"/><circle cx="21" cy="25" r="1.5" fill="#102b46"/></svg>
            </span>
            <span class="kai-brand-copy"><strong>KAI</strong><small>COMMUTER</small></span>
        </a>

        <button class="kai-nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="kai-nav-links"><i class="fas fa-bars" aria-hidden="true"></i></button>

        <div class="kai-nav-links" id="kai-nav-links">
            <a href="<?= htmlspecialchars(base_url, ENT_QUOTES, 'UTF-8') ?>" class="<?= $currentPage === 'home' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= htmlspecialchars(base_url, ENT_QUOTES, 'UTF-8') ?>?page=schedules" class="<?= $currentPage === 'schedules' ? 'active' : '' ?>">Jadwal</a>
            <a href="<?= htmlspecialchars(base_url, ENT_QUOTES, 'UTF-8') ?>?page=about" class="<?= in_array($currentPage, ['about','about_us'], true) ? 'active' : '' ?>">Tentang</a>
            <a href="<?= htmlspecialchars(base_url, ENT_QUOTES, 'UTF-8') ?>?page=contact_us" class="<?= $currentPage === 'contact_us' ? 'active' : '' ?>">Kontak</a>
        </div>

        <div class="kai-nav-actions">
            <a class="kai-btn kai-btn-outline" href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"><?= $isAdmin ? 'Dashboard' : 'Masuk' ?></a>
        </div>
    </div>
</nav>
<script>
(function(){
    var toggle = document.querySelector('.kai-nav-toggle');
    var links = document.getElementById('kai-nav-links');
    if (toggle && links) {
        toggle.addEventListener('click', function(){
            var expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            links.classList.toggle('open', !expanded);
            var icon = toggle.querySelector('i');
            if (icon) icon.className = expanded ? 'fas fa-bars' : 'fas fa-times';
        });
    }
})();
</script>
>>>>>>> fcf929df167ec48d9a5db8298a51765086399d47
