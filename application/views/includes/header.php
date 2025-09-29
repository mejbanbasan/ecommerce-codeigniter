<head>

  <link rel="stylesheet" href="<?= base_url('assets/css/styles.min.css') ?>">
  <!-- Iconify Script -->
<script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

 

</head>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
  data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

  <div class="app-topstrip bg-dark py-3 px-4 w-100 d-lg-flex align-items-center justify-content-between">
    
    <div class="d-none d-sm-flex align-items-center justify-content-center gap-9 mb-3 mb-lg-0">
      <a class="d-flex justify-content-center" href="https://www.wrappixel.com/" target="_blank">
        <img src="<?= base_url('assets/images/logos/logo-wrappixel.svg') ?>" alt="" width="147">

      </a>
    </div>

<a href="<?= site_url('login/logout'); ?>" 
   class="btn btn-primary" 
   onclick="return confirm('Are you sure you want to logout?');">
   Logout
</a>




</div>
