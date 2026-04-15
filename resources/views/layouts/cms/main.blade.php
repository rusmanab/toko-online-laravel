<!DOCTYPE html>
<html lang="en">
	<head>
    <title>@yield('title')</title>
	<meta charset="utf-8" />		
	<link rel="shortcut icon" href="{{ asset('template/metronic/assets/media/logos/favicon.ico') }}" />
	<!--begin::Fonts(mandatory for all pages)-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
	<!--end::Fonts-->
	
	<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
	<link href="{{ asset('template/metronic/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ asset('template/metronic/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
	<!--end::Global Stylesheets Bundle-->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('/favicon.ico') }}">
	<?php /*
    @stack('plugin-styles')
    @stack('style')
    @yield('css')
	 */ ?>
		<script>// Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>
	</head>
	<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true" data-kt-app-sidebar-enabled="true" data-page="@yield('page_class')" 
		data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" class="app-default " data-kt-app-page-loading-enabled="true" data-kt-app-page-loading="on" >
	<div class="d-flex flex-column flex-root app-root " id="kt_app_root">
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        @include('layouts.cms.header')				
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
          @include('layouts.cms.sidebar')					
					<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						<div class="d-flex flex-column flex-column-fluid">
              @yield('content')
						</div>
						@include('layouts.cms.footer')
					</div>
				</div>
			</div>
		</div>
		
		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<i class="ki-outline ki-arrow-up"></i>
		</div>
		
		<script>var hostUrl = "assets/";</script>
		<script src="{{ asset('template/metronic/assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('template/metronic/assets/js/scripts.bundle.js') }}"></script>
		@vite('resources/js/app.js')
	</body>
</html>