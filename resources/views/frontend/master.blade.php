<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<title>Electro - HTML Ecommerce Template</title>

		<!-- Google font -->
		      <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">

		<!-- Bootstrap -->
		<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

		<!-- Slick -->
		<link rel="stylesheet" href="{{ asset('css/slick.css') }}">
		<link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">

		<!-- nouislider -->
		<link rel="stylesheet" href="{{ asset('css/nouislider.min.css') }}">

		<!-- Font Awesome Icon -->
		<link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">

		<!-- Custom stylesheet -->
		<link rel="stylesheet" href="{{ asset('css/style.css') }}">

		<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
    </head>
	<body>
		<!-- HEADER -->
		@include('frontend.header')
		<!-- /HEADER -->

		<!-- NAVIGATION -->
		@include('frontend.nav')
		<!-- /NAVIGATION -->

		<!-- /Section -->

        @yield('content')

        <!-- /Section -->

		<!-- (Rest of your sections: Top selling, widgets, newsletter, footer) -->
		<!-- Just make sure every src/href that points to a local file uses asset('...') like above -->

		<!-- NEWSLETTER -->
		@include('frontend.newsletter')
		<!-- /NEWSLETTER -->

		<!-- FOOTER -->
		@include('frontend.footer')
		<!-- /FOOTER -->

		<!-- jQuery Plugins -->
		<script src="{{ asset('js/jquery.min.js') }}"></script>
		<script src="{{ asset('js/bootstrap.min.js') }}"></script>
		<script src="{{ asset('js/slick.min.js') }}"></script>
		<script src="{{ asset('js/nouislider.min.js') }}"></script>
		<script src="{{ asset('js/jquery.zoom.min.js') }}"></script>
		<script src="{{ asset('js/main.js') }}"></script>
	</body>
</html>
