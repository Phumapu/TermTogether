<!DOCTYPE html>
<html class="no-js">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Timer Agency Template')</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Template CSS Files -->
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/ionicons/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/animate-css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slider/slider.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/owl-carousel/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/owl-carousel/owl.theme.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/facncybox/jquery.fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <!-- Header Section Start -->
    <header id="top-bar" class="navbar-fixed-top animated-header">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <div class="navbar-brand">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo2.png') }}" alt="" style="width:120px ;height: 30px;">
                    </a>
                </div>
            </div>
            <nav class="collapse navbar-collapse navbar-right" role="navigation">
                <div class="main-menu">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <!-- <li><a href="#">About</a></li>
                        <li><a href="#">Service</a></li> -->
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">Dictionary <span class="caret"></span></a>
                            <div class="dropdown-menu">
                                <ul>
                                    <li><a href="{{ route('public.term') }}">Public Dictionary</a></li>
                                    <li><a href="{{ route('index.term') }}">List Term</a></li>
                                </ul>
                            </div>
                        </li>
                        <!-- <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">Blog <span class="caret"></span></a>
                            <div class="dropdown-menu">
                                <ul>
                                    <li><a href="#">Blog Full</a></li>
                                    <li><a href="#">Blog Left sidebar</a></li>
                                    <li><a href="#">Blog Right sidebar</a></li>
                                </ul>
                            </div>
                        </li>
                        <li><a href="#">Contact</a></li> -->
                        @if(session('user_id'))
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="padding:0 18px;display:flex;align-items:center;gap:10px;">
                                    <img src="{{ asset(session('avatar') ?: 'images/avater.jpg') }}" alt="avatar" style="width:48px;height:48px;border-radius:50%;object-fit:cover;"> <span style="font-weight:500;vertical-align:middle;">{{ session('full_name') }}</span> <span class="caret" style="margin-left:6px;"></span>
                                </a>
                                <div class="dropdown-menu">
                                    <ul>
                                        <li><a href="{{ route('dashboard') }}">Author (Dashboard)</a></li>
                                        <li><a href="{{ route('profile') }}">Personal Information</a></li>
                                        <li><a href="{{ route('logout') }}">Logout</a></li>
                                    </ul>
                                </div>
                            </li>
                        @else
                            <li><a href="{{ route('login.auth') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                        @endif
                    </ul>
                </div>
            </nav>
        </div>
    </header>
<main class="min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
                <button type="button" class="text-green-500 hover:text-green-700 ml-4" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
                <button type="button" class="text-red-500 hover:text-red-700 ml-4" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
        @yield('content')
        </div>
    </main>
<footer id="footer">
                <div class="container">
                    <div class="col-md-8">
                        <p class="copyright">Copyright: <span><script>document.write(new Date().getFullYear())</script></span> Design and Developed by <a href="http://www.Themefisher.com" target="_blank">Themefisher</a>. <br> 
                            Get More 
                            <a href="https://themefisher.com/free-bootstrap-templates/" target="_blank">
                                Free Bootstrap Templates
                            </a>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <!-- Social Media -->
                        <ul class="social">
                            <li>
                                <a href="http://wwww.fb.com/themefisher" class="Facebook">
                                    <i class="ion-social-facebook"></i>
                                </a>
                            </li>
                            <li>
                                <a href="http://wwww.twitter.com/themefisher" class="Twitter">
                                    <i class="ion-social-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="Linkedin">
                                    <i class="ion-social-linkedin"></i>
                                </a>
                            </li>
                            <li>
                                <a href="http://wwww.fb.com/themefisher" class="Google Plus">
                                    <i class="ion-social-googleplus"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </footer> <!-- /#footer -->
    <!-- Template Javascript Files -->
    <script src="{{ asset('plugins/jQurey/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/form-validation/jquery.form.js') }}"></script>
    <script src="{{ asset('plugins/form-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('plugins/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/wow-js/wow.min.js') }}"></script>
    <script src="{{ asset('plugins/slider/slider.js') }}"></script>
    <script src="{{ asset('plugins/facncybox/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
