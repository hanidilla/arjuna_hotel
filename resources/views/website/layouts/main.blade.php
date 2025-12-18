<!DOCTYPE html>
<html lang="en">

<head>
    <title>Sudi Homestay</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{url('website/css/open-iconic-bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('website/css/animate.css')}}">

    <link rel="stylesheet" href="{{url('website/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{url('website/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{url('website/css/magnific-popup.css')}}">

    <link rel="stylesheet" href="{{url('website/css/aos.css')}}">

    <link rel="stylesheet" href="{{url('website/css/ionicons.min.css')}}">

    <link rel="stylesheet" href="{{url('website/css/bootstrap-datepicker.css')}}">
    <link rel="stylesheet" href="{{url('website/css/jquery.timepicker.css')}}">


    <link rel="stylesheet" href="{{url('website/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{url('website/css/icomoon.css')}}">
    <link rel="stylesheet" href="{{url('website/css/style.css')}}">
</head>

<body>
    @include('website.layouts.header')
    @yield('content')
    @include('website.layouts.footer')
    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke-miterlimit="10" stroke="#F96D00" />
        </svg></div>


    <script src="{{url('website/js/jquery.min.js')}}"></script>
    <script src="{{url('website/js/jquery-migrate-3.0.1.min.js')}}"></script>
    <script src="{{url('website/js/popper.min.js')}}"></script>
    <script src="{{url('website/js/bootstrap.min.js')}}"></script>
    <script src="{{url('website/js/jquery.easing.1.3.js')}}"></script>
    <script src="{{url('website/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{url('website/js/jquery.stellar.min.js')}}"></script>
    <script src="{{url('website/js/owl.carousel.min.js')}}"></script>
    <script src="{{url('website/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{url('website/js/aos.js')}}"></script>
    <script src="{{url('website/js/jquery.animateNumber.min.js')}}"></script>
    <script src="{{url('website/js/bootstrap-datepicker.js')}}"></script>
    <script src="{{url('website/js/scrollax.min.js')}}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src="{{url('website/js/google-map.js')}}"></script>
    <script src="{{url('website/js/main.js')}}"></script>

</body>

</html>
