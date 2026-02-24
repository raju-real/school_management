<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Welcome to Shibu High School. We are dedicated to providing quality education, excelling in sports and academic development since 1995.">
    <meta name="keywords" content="Shibu High School, education, school BD, high school, best school">
    <meta name="author" content="Shibu High School Admin">
    <title>@yield('title', 'Shibu High School | Quality Education')</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .school-header {
            background: #fff;
            padding: 15px 0;
            border-bottom: 3px solid #0056b3;
        }

        .logo-img {
            height: 70px;
        }

        .school-title {
            color: #0056b3;
            font-weight: 700;
            font-size: 28px;
            margin: 0;
            line-height: 1.2;
        }

        .school-subtitle {
            color: #6c757d;
            font-size: 14px;
            margin: 0;
        }

        .navbar-custom {
            background: #0056b3;
            padding: 0;
        }

        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, .9) !important;
            font-weight: 500;
            padding: 15px 20px !important;
        }

        .navbar-custom .nav-link:hover {
            background: rgba(0, 0, 0, .1);
            color: #fff !important;
        }

        .notice-board {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .notice-header {
            background: #dc3545;
            color: #fff;
            padding: 10px 15px;
            font-weight: 600;
            border-radius: 4px 4px 0 0;
        }

        .notice-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .notice-list li {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .notice-list li a {
            color: #333;
            text-decoration: none;
        }

        .notice-list li a:hover {
            color: #0056b3;
        }

        .notice-date {
            display: inline-block;
            background: #f1f1f1;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 12px;
            margin-right: 10px;
            color: #555;
        }

        .widget {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .widget-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 5px;
            display: inline-block;
        }

        .footer {
            background: #222;
            color: #ccc;
            padding: 40px 0 20px;
            margin-top: 40px;
        }

        .footer h5 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .footer-bottom {
            background: #111;
            padding: 15px 0;
            text-align: center;
            font-size: 14px;
            color: #888;
            margin-top: 30px;
        }
    </style>
    @stack('css')
</head>

<body>

    <!-- Header -->
    <header class="school-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 d-flex align-items-center">
                    @if (isset(siteSettings()->logo) && file_exists(siteSettings()->logo))
                        <img src="{{ asset(siteSettings()->logo) }}" alt="Logo" class="logo-img mr-3">
                    @else
                        <i class="fas fa-graduation-cap fa-4x text-primary mr-3"></i>
                    @endif
                    <div>
                        <h1 class="school-title">{{ siteSettings()->site_name ?? 'Shibu High School' }}</h1>
                        <p class="school-subtitle">Established: 1995 | EIIN: 112233 | Code: 4455</p>
                    </div>
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('admin.login') }}" class="btn btn-outline-primary btn-sm"><i
                            class="fas fa-building mr-1"></i> Admin Login</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item <?= request()->is('/') ? 'active' : '' ?>">
                        <a class="nav-link" href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-info-circle mr-1"></i> About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-bullhorn mr-1"></i> Notices</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-envelope mr-1"></i> Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>About School</h5>
                    <p class="small text-muted">Shibu High School is dedicated to providing quality education and
                        building a strong foundation for future leaders. We strive for excellence in academics, sports,
                        and moral development.</p>
                </div>
                <div class="col-md-4">
                    <h5>Important Links</h5>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-muted"><i class="fas fa-angle-right mr-2"></i> Education
                                Board</a></li>
                        <li><a href="#" class="text-muted"><i class="fas fa-angle-right mr-2"></i> Ministry of
                                Education</a></li>
                        <li><a href="#" class="text-muted"><i class="fas fa-angle-right mr-2"></i> Result
                                Portal</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="fas fa-map-marker-alt mr-2"></i> 123 School Road, City Name, BD
                        </li>
                        <li class="mb-2"><i class="fas fa-phone mr-2"></i> +880 1234-567890</li>
                        <li class="mb-2"><i class="fas fa-envelope mr-2"></i> info@shibuhighschool.edu.bd</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                &copy; {{ date('Y') }} Shibu High School. All Rights Reserved. Developed by School Management
                System.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    @stack('js')
</body>

</html>
