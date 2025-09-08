<div class="profile-dropdown position-relative" data-simplebar>
  <div class="d-flex align-items-center py-9 mx-7 border-bottom">
    <img src="{{ asset('assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="80" height="80"
      alt="modernize-img" />
    <div class="ms-3">
      <a href="page-user-profile.php">
        <h5 class="mb-1 fs-3">{{ Auth::user()->name }}</h5>
      </a>
      <p class="mb-0 d-flex align-items-center gap-2">
        <i class="ti ti-mail fs-4"></i> {{ Auth::user()->email }}
      </p>
    </div>
  </div>
  <div class="d-grid py-4 px-7 pt-8">
    <a href="logout" class="btn btn-outline-primary">Выход из аккаунта</a>
  </div>
</div>