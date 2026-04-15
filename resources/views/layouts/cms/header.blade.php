<div id="kt_app_header" class="app-header">
  <!--begin::Header container-->
  <div class="app-container container-fluid d-flex align-items-stretch flex-stack" id="kt_app_header_container">
    <!--begin::Sidebar toggle-->
    <div class="d-flex align-items-center d-block d-lg-none ms-n3" title="Show sidebar menu">
      <div class="btn btn-icon btn-active-color-primary w-35px h-35px me-2" id="kt_app_sidebar_mobile_toggle">
        <i class="ki-outline ki-abstract-14 fs-2"></i>
      </div>
      <!--begin::Logo image-->
      <a href="index.html">
        <img alt="Logo" src="{{ asset('template/metronic/assets/media/logos/demo38-small.svg') }}" class="h-30px" />
      </a>
      <!--end::Logo image-->
    </div>
    <!--end::Sidebar toggle-->
    <!--begin::Navbar-->
    <div class="app-navbar flex-lg-grow-1" id="kt_app_header_navbar">
      <div class="app-navbar-item d-flex align-items-stretch flex-lg-grow-1">
        <!--begin::Search-->
        <div id="kt_header_search" class="header-search d-flex align-items-center w-lg-200px" data-kt-search-keypress="true" data-kt-search-min-length="2" data-kt-search-enter="enter" data-kt-search-layout="menu" data-kt-search-responsive="true" data-kt-menu-trigger="auto" data-kt-menu-permanent="true" data-kt-menu-placement="bottom-start">
          <!--begin::Tablet and mobile search toggle-->
          <div data-kt-search-element="toggle" class="search-toggle-mobile d-flex d-lg-none align-items-center">
            <div class="d-flex">
              <i class="ki-outline ki-magnifier fs-1"></i>
            </div>
          </div>
          <!--end::Tablet and mobile search toggle-->
          <!--begin::Form(use d-none d-lg-block classes for responsive search)-->
          <form data-kt-search-element="form" class="d-none d-lg-block w-100 position-relative mb-5 mb-lg-0" autocomplete="off">
            <!--begin::Hidden input(Added to disable form autocomplete)-->
            <input type="hidden" />
            <!--end::Hidden input-->
            <!--begin::Icon-->
            <i class="ki-outline ki-magnifier search-icon fs-2 text-gray-500 position-absolute top-50 translate-middle-y ms-5"></i>
            <!--end::Icon-->
            <!--begin::Input-->
            <input type="text" class="search-input form-control form-control rounded-1 ps-13" name="search" value="" placeholder="Search..." data-kt-search-element="input" />
            <!--end::Input-->
            <!--begin::Spinner-->
            <span class="search-spinner position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-5" data-kt-search-element="spinner">
              <span class="spinner-border h-15px w-15px align-middle text-gray-500"></span>
            </span>
            <!--end::Spinner-->
            <!--begin::Reset-->
            <span class="search-reset btn btn-flush btn-active-color-primary position-absolute top-50 end-0 translate-middle-y lh-0 d-none me-4" data-kt-search-element="clear">
              <i class="ki-outline ki-cross fs-2 fs-lg-1 me-0"></i>
            </span>
            <!--end::Reset-->
          </form>
         
        </div>
        <!--end::Search-->
      </div>
      
      <!--begin::User menu-->
      <div class="app-navbar-item ms-1 ms-md-3" id="kt_header_user_menu_toggle">
        <!--begin::Menu wrapper-->
        <div class="cursor-pointer symbol symbol-circle symbol-35px symbol-md-45px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
          <img src="{{ asset('template/metronic/assets/media/avatars/300-2.jpg') }}" alt="user" />
        </div>
        <!--begin::User account menu-->
        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
          <!--begin::Menu item-->
          <div class="menu-item px-3">
            <div class="menu-content d-flex align-items-center px-3">
              <!--begin::Avatar-->
              <div class="symbol symbol-50px me-5">
                <img alt="Logo" src="{{ asset('template/metronic/assets/media/avatars/300-2.jpg') }}" />
              </div>
              <!--end::Avatar-->
              <!--begin::Username-->
              <div class="d-flex flex-column">
                <div class="fw-bold d-flex align-items-center fs-5">Max Smith 
                <span class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">Pro</span></div>
                <a href="#" class="fw-semibold text-muted text-hover-primary fs-7">max@kt.com</a>
              </div>
              <!--end::Username-->
            </div>
          </div>
          <!--end::Menu item-->
          <!--begin::Menu separator-->
          <div class="separator my-2"></div>
          <!--end::Menu separator-->
          <!--begin::Menu item-->
          <div class="menu-item px-5">
            <a href="account/overview.html" class="menu-link px-5">My Profile</a>
          </div>
          <!--end::Menu item-->
          <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
            <a href="#" class="menu-link px-5">
              <span class="menu-title position-relative">Mode 
              <span class="ms-5 position-absolute translate-middle-y top-50 end-0">
                <i class="ki-outline ki-night-day theme-light-show fs-2"></i>
                <i class="ki-outline ki-moon theme-dark-show fs-2"></i>
              </span></span>
            </a>
            <!--begin::Menu-->
            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
              <!--begin::Menu item-->
              <div class="menu-item px-3 my-0">
                <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
                  <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-outline ki-night-day fs-2"></i>
                  </span>
                  <span class="menu-title">Light</span>
                </a>
              </div>
              <!--end::Menu item-->
              <!--begin::Menu item-->
              <div class="menu-item px-3 my-0">
                <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
                  <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-outline ki-moon fs-2"></i>
                  </span>
                  <span class="menu-title">Dark</span>
                </a>
              </div>
              <!--end::Menu item-->
              <!--begin::Menu item-->
              <div class="menu-item px-3 my-0">
                <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
                  <span class="menu-icon" data-kt-element="icon">
                    <i class="ki-outline ki-screen fs-2"></i>
                  </span>
                  <span class="menu-title">System</span>
                </a>
              </div>
              <!--end::Menu item-->
            </div>
            <!--end::Menu-->
          </div>
          <!--begin::Menu separator-->
          <div class="separator my-2"></div>
          <!--end::Menu separator-->
          <!--begin::Menu item-->
          <div class="menu-item px-5">
            <a href="{{ route('logout') }}" class="menu-link px-5">Sign Out</a>
          </div>
          <!--end::Menu item-->
        </div>
        <!--end::User account menu-->
        <!--end::Menu wrapper-->
      </div>
      <!--end::User menu-->
    </div>
    <!--end::Navbar-->
    <!--begin::Separator-->
    <div class="app-navbar-separator separator d-none d-lg-flex"></div>
    <!--end::Separator-->
  </div>
  <!--end::Header container-->
</div>