<!-- Sidebar Start -->
<aside class="left-sidebar">
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="<?= base_url('index.php/dashboard') ?>" class="text-nowrap logo-img">
        <img src="<?= base_url('assets/images/logos/logo.svg') ?>" alt="Logo" />
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-8"></i>
      </div>
    </div>

    <!-- Sidebar navigation-->
    <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
      <ul id="sidebarnav">

        <!-- Home Section Title -->
        <li class="nav-small-cap">
          <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
          <span class="hide-menu">Home</span>
        </li>

        <!-- Dashboard -->
        <li class="sidebar-item">
          <a class="sidebar-link" href="<?= base_url('dashboard') ?>" aria-expanded="false">
            <iconify-icon icon="solar:atom-line-duotone"></iconify-icon>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>

        <!-- Category -->
        <li class="sidebar-item">
          <a class="sidebar-link" href="<?= base_url('category') ?>" aria-expanded="false">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <iconify-icon icon="solar:widget-add-line-duotone"></iconify-icon>
              </span>
              <span class="hide-menu">Category</span>
            </div>
          </a>
        </li>

        <!-- Product -->
        <li class="sidebar-item">
          <a class="sidebar-link" href="<?= base_url('product') ?>" aria-expanded="false">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <iconify-icon icon="solar:box-line-duotone"></iconify-icon>
              </span>
              <span class="hide-menu">Product</span>
            </div>
          </a>
        </li>

        <!-- Slider -->
        <li class="sidebar-item">
          <a class="sidebar-link" href="<?= base_url('slider') ?>" aria-expanded="false">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <iconify-icon icon="solar:slider-minimalistic-horizontal-line-duotone"></iconify-icon>
              </span>
              <span class="hide-menu">Slider</span>
            </div>
          </a>
        </li>

        <!-- Discount -->
        <li class="sidebar-item">
          <a class="sidebar-link justify-content-between" href="<?= base_url('discount') ?>" aria-expanded="false">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <iconify-icon icon="mdi:percent-outline"></iconify-icon>
              </span>
              <span class="hide-menu">Discount</span>
            </div>
          </a>
        </li>
        

        <!-- Website Master -->
        <li class="sidebar-item">
          <a class="sidebar-link" href="<?= base_url('setting') ?>" aria-expanded="false">
            <div class="d-flex align-items-center gap-3">
              <span class="d-flex">
                <iconify-icon icon="solar:settings-line-duotone"></iconify-icon>
              </span>
              <span class="hide-menu">Website Master</span>
            </div>
          </a>
        </li>

     <li class="sidebar-item">
  <a class="sidebar-link" href="<?= base_url('orders') ?>" aria-expanded="false">
    <div class="d-flex align-items-center gap-3">
      <span class="d-flex">
        <iconify-icon icon="uil:invoice" width="22" height="22"></iconify-icon>
      </span>
      <span class="hide-menu">Orders</span>
    </div>
  </a>
</li>


        

      </ul>
    </nav>
  </div>
</aside>
