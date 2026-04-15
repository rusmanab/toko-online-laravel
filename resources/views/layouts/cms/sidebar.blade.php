<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
	<div class="app-sidebar-header d-flex flex-stack d-none d-lg-flex pt-8 pb-2" id="kt_app_sidebar_header">
		<!--begin::Logo-->
		<a href="index.html" class="app-sidebar-logo">
			<img alt="Logo" src="{{ asset('template/metronic/assets/media/logos/demo38.svg') }}" class="h-25px d-none d-sm-inline app-sidebar-logo-default theme-light-show" />
			<img alt="Logo" src="{{ asset('template/metronic/assets/media/logos/demo38-dark.svg') }}" class="h-20px h-lg-25px theme-dark-show" />
		</a>
		<!--end::Logo-->
		<!--begin::Sidebar toggle-->
		<div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-sm btn-icon bg-light btn-color-gray-700 btn-active-color-primary d-none d-lg-flex rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
			<i class="ki-outline ki-text-align-right rotate-180 fs-1"></i>
		</div>
		<!--end::Sidebar toggle-->
	</div>
	<!--begin::Navs-->
	<div class="app-sidebar-navs flex-column-fluid py-6" id="kt_app_sidebar_navs">
		<div id="kt_app_sidebar_navs_wrappers" class="app-sidebar-wrapper hover-scroll-y my-2" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_header" data-kt-scroll-wrappers="#kt_app_sidebar_navs" data-kt-scroll-offset="5px">
			<!--begin::Teams-->
			<div class="app-sidebar-menu-secondary menu menu-rounded menu-column mb-6">
				
				<!--begin::Menu Item-->
				<div class="menu-item">
					<!--begin::Menu link-->
					<a class="menu-link active" href="{{ route('home') }}">
						<!--begin::Bullet-->
						<span class="menu-icon">
							<i class="ki-outline ki-home-2 fs-2"></i>
						</span>
						<!--end::Bullet-->
						<!--begin::Title-->
						<span class="menu-title">Dashboards</span>
						<!--end::Title-->
					</a>
					<!--end::Menu link-->
				</div>
				<!--end::Menu Item-->
			</div>
			<!--end::Teams-->
			

			<div id="#kt_app_sidebar_menu2" data-kt-menu="true" data-kt-menu-expand="false" class="app-sidebar-menu-primary menu menu-column menu-rounded menu-sub-indention menu-state-bullet-primary mb-6">
				
				<!--begin::Heading-->
				<div class="menu-item mb-2">
					<div class="menu-heading text-uppercase fs-7 fw-bold">STORE</div>
					<!--begin::Separator-->
					<div class="app-sidebar-separator separator"></div>
					<!--end::Separator-->
				</div>
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
					<span class="menu-link">
						<span class="menu-icon">
							<i class="ki-outline ki-gift fs-2"></i>
						</span>
						<span class="menu-title">Promo</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-accordion">
						<div class="menu-item">
							<a class="menu-link" href="{{ route('slider') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Sliders</span>
							</a>
							<a class="menu-link" href="{{ route('bannerpromo') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Banner</span>
							</a>
							<a class="menu-link" href=" route('categorypromo') ">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Category Promo</span>
							</a>
							
						</div>
					</div>
				</div>
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
					<span class="menu-link">
						<span class="menu-icon">
							<i class="ki-outline ki-gift fs-2"></i>
						</span>
						<span class="menu-title">Catalogs</span>
						<span class="menu-arrow"></span>
					</span>
					<div class="menu-sub menu-sub-accordion">
						<div class="menu-item">
							<a class="menu-link" href="{{ route('product') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Product</span>
							</a>
							<a class="menu-link" href="{{ route('category') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Category</span>
							</a>
							<a class="menu-link" href="{{ route('brand') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Brand</span>
							</a>
							<a class="menu-link" href="{{ route('productfeatured') }}">											
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Featured Product</span>
							</a>
							<a class="menu-link" href="{{ route('home') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">New Arrival Product</span>
							</a>
						</div>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('coupon') }}">
						<span class="menu-icon">
							<i class="ki-outline ki-subtitle fs-2"></i>
						</span>
						<span class="menu-title">Coupon</span>
					</a>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="{{ route('home') }}">
						<span class="menu-icon">
							<i class="ki-outline ki-subtitle fs-2"></i>
						</span>
						<span class="menu-title">Order</span>
					</a>
				</div>
				
				<div class="menu-item">
					<!--begin::Menu link-->
					<a class="menu-link" href="{{ route('home') }}">
						<!--begin::Bullet-->
						<span class="menu-icon">
							<i class="ki-outline ki-subtitle fs-2"></i>
						</span>
						<!--end::Bullet-->
						<!--begin::Title-->
						<span class="menu-title">User</span>
						<!--end::Title-->
					</a>
					<!--end::Menu link-->
				</div>

			</div>

			<div id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false" class="app-sidebar-menu-primary menu menu-column menu-rounded menu-sub-indention menu-state-bullet-primary">
				
				<!--begin::Heading-->
				<div class="menu-item mb-2">
					<div class="menu-heading text-uppercase fs-7 fw-bold">Website</div>
					<!--begin::Separator-->
					<div class="app-sidebar-separator separator"></div>
					<!--end::Separator-->
				</div>
				<!--end::Heading-->
				
				<!--begin:Menu item-->
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
					<!--begin:Menu link-->
					<span class="menu-link">
						<span class="menu-icon">
							<i class="ki-outline ki-gift fs-2"></i>
						</span>
						<span class="menu-title">Halaman</span>
						<span class="menu-arrow"></span>
					</span>
					<!--end:Menu link-->
					<!--begin:Menu sub-->
					<div class="menu-sub menu-sub-accordion">
						<!--begin:Menu item-->
						<div class="menu-item">
							<!--begin:Menu link-->
							<a class="menu-link" href="{{ route('home') }}" >
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Tentang Kami</span>
							</a>
							<!--end:Menu link-->
						</div>
						<!--end:Menu item-->
					</div>
					<!--end:Menu sub-->
				</div>
				<!--end:Menu item-->
				
				<!--begin:Menu item-->
				<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
					<!--begin:Menu link-->
					<span class="menu-link">
						<span class="menu-icon">
							<i class="ki-outline ki-abstract-26 fs-2"></i>
						</span>
						<span class="menu-title">Post</span>
						<span class="menu-arrow"></span>
					</span>
					<!--end:Menu link-->
					<!--begin:Menu sub-->
					<div class="menu-sub menu-sub-accordion">
						<!--begin:Menu item-->
						<div class="menu-item">
							<!--begin:Menu link-->
							<a class="menu-link active" href="{{ route('home') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">News</span>
							</a>
							<!--end:Menu link-->
						</div>
						<!--end:Menu item-->
						<!--begin:Menu item-->
						<div class="menu-item">
							<!--begin:Menu link-->
							<a class="menu-link" href="{{ route('home') }}">
								<span class="menu-bullet">
									<span class="bullet bullet-dot"></span>
								</span>
								<span class="menu-title">Event</span>
							</a>
							<!--end:Menu link-->
						</div>
						<!--end:Menu item-->
					</div>
					<!--end:Menu sub-->
				</div>
				<!--end:Menu item-->
				<div class="menu-item">
					<!--begin::Menu link-->
					<a class="menu-link active" href="{{ route('home') }} ">
						<!--begin::Bullet-->
						<span class="menu-icon">
							<i class="ki-outline ki-picture fs-2"></i>
						</span>
						<!--end::Bullet-->
						<!--begin::Title-->
						<span class="menu-title">Galleri</span>
						<!--end::Title-->
					</a>
					<!--end::Menu link-->
				</div>
				
			</div>
			<!--end::Sidebar menu-->
		</div>
	</div>
	<!--end::Navs-->
</div>
					<!--end::Sidebar-->

