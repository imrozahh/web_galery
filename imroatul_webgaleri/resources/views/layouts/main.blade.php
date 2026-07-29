<!--
=========================================================
* Material Kit 2 - v3.0.4
=========================================================

* Product Page:  https://www.creative-tim.com/product/material-kit 
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
* Coded by www.creative-tim.com

 =========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software. -->
<!DOCTYPE html>
<html lang="en" itemscope itemtype="http://schema.org/WebPage">

<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets1/img/apple-icon.png') }}">
<link rel="icon" type="image/png" href="{{ asset('assets1/img/favicon.png') }}">

<title>
{{ $title }}
</title>



<!--     Fonts and icons     -->
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />

<!-- Nucleo Icons -->
<link href="{{ asset('assets1/css/nucleo-icons.css') }}" rel="stylesheet" />
<link href="{{ asset('assets1/css/nucleo-svg.css') }}" rel="stylesheet" />

<!-- Font Awesome Icons -->
<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

<!-- Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

<!-- CSS Files -->



<link id="pagestyle" href="{{ asset('assets1/css/material-kit.css?v=3.0.4') }}" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('font-awesome-4.7.0\css\font-awesome.css') }}">
<link rel="stylesheet" href="{{ asset('font-awesome-4.7.0\css\font-awesome.min.css') }}">


</head>

<body class="index-page bg-gray-200">

<div class="container position-sticky z-index-sticky top-0"><div class="row"><div class="col-12">
    @include('layouts.navbar')
    <!-- End Navbar -->
    </div></div>

@yield('content')



</div>

  <footer class="footer pt-5 mt-5">
  <div class="container">
    <div class=" row">

      <div class="col-12">
        <div class="text-center">
          <p class="text-dark my-4 text-sm font-weight-normal">
            All rights reserved. Copyright © By Me 
          </p>
        </div>
      </div>
    </div>
  </div>
</footer>

<!--   Core JS Files   -->
<script src="{{ asset('assets1/js/core/popper.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets1/js/core/bootstrap.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets1/js/plugins/perfect-scrollbar.min.js') }}"></script>


<!--  Plugin for TypedJS, full documentation here: https://github.com/inorganik/CountUp.js -->
<script src="{{ asset('assets1/js/plugins/countup.min.js') }}"></script>

<script src="{{ asset('assets1/js/plugins/choices.min.js') }}"></script>

<script src="{{ asset('assets1/js/plugins/prism.min.js') }}"></script>
<script src="{{ asset('assets1/js/plugins/highlight.min.js') }}"></script>

<!--  Plugin for Parallax, full documentation here: https://github.com/dixonandmoe/rellax -->
<script src="{{ asset('assets1/js/plugins/rellax.min.js') }}"></script>
<!--  Plugin for TiltJS, full documentation here: https://gijsroge.github.io/tilt.js/ -->
<script src="{{ asset('assets1/js/plugins/tilt.min.js') }}"></script>
<!--  Plugin for Selectpicker - ChoicesJS, full documentation here: https://github.com/jshjohnson/Choices -->
<script src="{{ asset('assets1/js/plugins/choices.min.js') }}"></script>


<!--  Plugin for Parallax, full documentation here: https://github.com/wagerfield/parallax  -->
<script src="{{ asset('assets1/js/plugins/parallax.min.js') }}"></script>











<!-- Control Center for Material UI Kit: parallax effects, scripts for the example pages etc -->
<!--  Google Maps Plugin    -->

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTTfWur0PDbZWPr7Pmq8K3jiDp0_xUziI"></script>
<script src="{{ asset('assets1/js/material-kit.min.js?v=3.0.4') }}" type="text/javascript"></script>




</body>

</html>
