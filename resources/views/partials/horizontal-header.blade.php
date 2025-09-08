<nav class="navbar navbar-expand-xl container-fluid p-0">
  <ul class="navbar-nav align-items-center">
    <li class="nav-item nav-icon-hover-bg rounded-circle d-flex d-xl-none ms-n2">
      <a class="nav-link sidebartoggler" id="sidebarCollapse" href="javascript:void(0)">
        <i class="ti ti-menu-2"></i>
      </a>
    </li>
    <li class="nav-item d-none d-xl-block">
      <a href="{{ route('dashboard') }}" class="text-nowrap nav-link">
        <img src="{{ asset('assets/images/logos/dark-logo.svg') }}" class="dark-logo" width="180" alt="modernize-img" />
        <img src="{{ asset('assets/images/logos/light-logo.svg') }}" class="light-logo" width="180" alt="modernize-img" />
      </a>
    </li>
  </ul>
  <ul class="navbar-nav quick-links d-none d-xl-flex align-items-center">
    <li class="nav-item dropdown-hover d-none d-lg-block px-4">
      <button type="button" class="justify-content-center w-100 btn mb-1 btn-rounded btn-danger d-flex align-items-center">
          <i class="ti ti-bolt fs-4 me-2"></i>
          Электричество
      </button>
    </li>
    <li class="nav-item dropdown-hover d-none d-lg-block">
      <button type="button" class="justify-content-center w-100 btn mb-1 btn-rounded btn-light d-flex align-items-center">
          <i class="ti ti-drop-circle fs-4 me-2"></i>
          Водомеры
      </button>
    </li>
  </ul>
  <div class="d-block d-xl-none">
    <a href="index.php" class="text-nowrap nav-link">
      <img src="{{ asset('assets/images/logos/dark-logo.svg') }}" width="180" alt="modernize-img" />
    </a>
  </div>
  <a class="navbar-toggler nav-icon-hover-bg rounded-circle p-0 mx-0 border-0" href="javascript:void(0)" data-bs-toggle="collapse"
    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="p-2">
      <i class="ti ti-dots fs-7"></i>
    </span>
  </a>
  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <div class="d-flex align-items-center justify-content-between px-0 px-xl-8">
      <a href="javascript:void(0)"
        class="nav-link round-40 p-1 ps-0 d-flex d-xl-none align-items-center justify-content-center" type="button"
        data-bs-toggle="offcanvas" data-bs-target="#mobilenavbar" aria-controls="offcanvasWithBothOptions">
        <i class="ti ti-align-justified fs-7"></i>
      </a>
      <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
        <!-- ------------------------------- -->
        <!-- start profile Dropdown -->
        <!-- ------------------------------- -->
        <li class="nav-item dropdown">
          <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" aria-expanded="false">
            <div class="d-flex align-items-center">
              <span class="px-4">{{ Auth::user()->name }}</span>
              <div class="user-profile-img">
                <img src="{{ asset('assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="35" height="35"
                  alt="modernize-img" />
              </div>
            </div>
          </a>
          <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
            @include('partials.header-components.dd-profile')
          </div>
        </li>
        <!-- ------------------------------- -->
        <!-- end profile Dropdown -->
        <!-- ------------------------------- -->
      </ul>
    </div>
  </div>
</nav>