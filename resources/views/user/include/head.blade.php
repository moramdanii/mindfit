<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="MindFit Admin Dashboard">
<meta name="keywords" content="admin,dashboard,mindfit">
<meta name="author" content="MindFit">

<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

<!-- Title -->
<title>@yield('title', 'MindFit - Dashboard')</title>

<!-- Styles -->
<link href="https://fonts.googleapis.com/css?family=Poppins:400,500,700,800&display=swap" rel="stylesheet">
<link href="{{ asset('assets/dash/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/dash/plugins/font-awesome/css/all.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/dash/plugins/perfectscroll/perfect-scrollbar.css') }}" rel="stylesheet">
<link href="{{ asset('assets/dash/plugins/apexcharts/apexcharts.css') }}" rel="stylesheet">

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

<!-- Theme Styles -->
<link href="{{ asset('assets/dash/css/main.css') }}" rel="stylesheet">

<style>
/*
 * Mobile sidebar behavior:
 * Template CSS uses `body.sidebar-hidden` to SHOW sidebar on small screens.
 * Prevent content from being translated so it doesn't leave empty space.
 */
@media (max-width: 992px) {
	body.sidebar-hidden .page-content {
		transform: none !important;
		padding-left: 0 !important;
	}

	body.sidebar-hidden .page-content .main-wrapper {
		padding-left: 0 !important;
	}
}
</style>

@yield('styles')
