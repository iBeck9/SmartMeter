<!-- Sidebar scroll-->
<div>
  <!-- Sidebar navigation-->
  <nav id="sidebarnavh" class="sidebar-nav scroll-sidebar container-fluid">
    <ul id="sidebarnav">
      <!-- =================== -->
      <!-- Dashboard -->
      <!-- =================== -->
      <li class="sidebar-item">
        <a class="sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
          <span>
            <i class="ti ti-home-2"></i>
          </span>
          <span class="hide-menu">Dashboard</span>
        </a>
      </li>
      <li class="sidebar-item px-4">
        <a class="sidebar-link" href="{{ route('devices.index') }}" aria-expanded="false">
          <span>
            <i class="ti ti-devices"></i>
          </span>
          <span class="hide-menu">Устройства</span>
        </a>
      </li>
      <!-- ============================= -->
      <!-- Apps -->
      <!-- ============================= -->
      <li class="sidebar-item">
        <a
          class="sidebar-link has-arrow"
          href="javascript:void(0)"
          aria-expanded="false"
        >
          <span>
            <i class="ti ti-archive"></i>
          </span>
          <span class="hide-menu">Справочники</span>
        </a>
        <ul aria-expanded="false" class="collapse first-level">
          <li class="sidebar-item">
            <a href="{{ route('address.index') }}" class="sidebar-link">
              <i class="ti ti-map-pins"></i>
              <span class="hide-menu">Адреса</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{ route('objects1c.index') }}" class="sidebar-link">
              <i class="ti ti-building"></i>
              <span class="hide-menu">Объекты аренды 1С</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{ route('device-types.index') }}" class="sidebar-link">
              <i class="ti ti-settings"></i>
              <span class="hide-menu">Типы устройств</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{ route('panels.index') }}" class="sidebar-link">
              <span>
                <i class="ti ti-razor-electric"></i>
              </span>
              <span class="hide-menu">Щитовые</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="{{ route('shields.index') }}" class="sidebar-link">
              <i class="ti ti-layout-grid"></i>
              <span class="hide-menu">Щиты</span>
            </a>
          </li>
        </ul>
      </li>
      <li class="sidebar-item px-3" style="margin-left: 285px;">
        <a href="{{ route('devices.create') }}" class="justify-content-center w-100 btn mb-1 bg-success-subtle text-success d-flex align-items-center">
            <i class="ti ti-bolt fs-4 me-2"></i>
            Добавить устройство
        </a>
      </li>
      <li class="sidebar-item">
        <a href="{{ route('readings.create') }}" class="justify-content-center w-100 btn mb-1 bg-primary-subtle text-primary d-flex align-items-center">
            <i class="ti ti-plus fs-4 me-2"></i>
            Добавить показание
        </a>
      </li>
    </ul>
  </nav>
  <!-- End Sidebar navigation -->
</div>
<!-- End Sidebar scroll-->
