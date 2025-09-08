<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light" data-color-theme="Blue_Theme" data-layout="vertical">

<head>
  @include('partials.head')
  @stack('styles')
  <title>{{ config('app.name', 'Laravel') }}</title>
</head>

<body>
  <!--div class="toast toast-onload align-items-center text-bg-primary border-0" role="alert" aria-live="assertive"
    aria-atomic="true">
    <div class="toast-body hstack align-items-start gap-6">
      <i class="ti ti-alert-circle fs-6"></i>
      <div>
        <h5 class="text-white fs-3 mb-1">Welcome to Modernize</h5>
        <h6 class="text-white fs-2 mb-0">Easy to customize the Template!!!</h6>
      </div>
      <button type="button" class="btn-close btn-close-white fs-2 m-0 ms-auto shadow-none" data-bs-dismiss="toast"
        aria-label="Close"></button>
    </div>
  </div-->
  <!-- Preloader -->
  <div class="preloader">
    <img src="{{ asset('assets/images/logos/favicon.png') }}" alt="loader" class="lds-ripple img-fluid" />
  </div>
  <div id="main-wrapper">
    <!-- Sidebar Start -->
    <aside class="left-sidebar with-vertical">
      <div>@include('partials.sidebar')</div>
    </aside>
    <!--  Sidebar End -->
    <div class="page-wrapper">
      <!--  Header Start -->
      <header class="topbar">
        <div class="with-vertical">@include('partials.header')</div>
        <div class="app-header with-horizontal">
            @include('partials.horizontal-header')
        </div>
      </header>
      <!--  Header End -->

      <aside class="left-sidebar with-horizontal">
        @include('partials.horizontal-sidebar')
      </aside>

      <div class="body-wrapper">
        <div class="container-fluid">
          @yield('content')
        </div>
      </div>
      @include('partials.customizer')
    </div>

  </div>
  <div class="dark-transparent sidebartoggler"></div>
  <!--script src="{{ asset('assets/js/vendor.min.js') }}"></script-->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('assets/js/multiple-select/multiple-select.min.js') }}"></script>
  <script src="{{ asset('assets/libs/select2/dist/js/select2.full.min.js') }}"></script>
  <script src="{{ asset('assets/libs/select2/dist/js/select2.min.js') }}"></script>
  <script src="{{ asset('assets/js/forms/select2.init.js') }}"></script>
  <script src="https://unpkg.com/@popperjs/core@2"></script>
  <script src="https://unpkg.com/tippy.js@6"></script>
  @include('partials.scripts')
  <script src="{{ asset('assets/js/dashboards/dashboard.js') }}"></script>
  @stack('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      tippy('[data-tippy-content]', {
        delay: [100, 50], 
        placement: 'top', 
        arrow: true,
        theme: 'light-border'
      });
    });
  </script>
</body>

</html>