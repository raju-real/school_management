<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" base_url="{!! url('/') !!}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>
    <link rel="shortcut icon" href="{{ asset('assets/common/images/favicon.png') }}">
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">
    {{-- Datetimepicker --}}
    <link rel="stylesheet" href="{{ asset('assets/common/datetimepicker/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/common/datetimepicker/css/tempusdominus-bootstrap-4.min.css') }}"
        crossorigin="anonymous" />
    {{-- Flat date time picker --}}
    <link rel="stylesheet" href="{{ asset('assets/common/flatpicker/flatpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/common/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('css')
</head>

<body>
    <!-- Animated background -->
    <div class="background-animation">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-admin">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}" {!! tooltip(siteSettings()->site_name ?? 'Shibu High School') !!}>
                @if (isset(siteSettings()->logo) && file_exists(siteSettings()->logo))
                    <img src="{{ asset(siteSettings()->logo) }}" alt="Logo"
                        style="height: 40px; margin-right: 10px;">
                @else
                    <i class="fas fa-graduation-cap fa-lg mr-2 text-white"></i>
                @endif
                <span class="font-weight-bold" style="font-size: 1.2rem;">Shibu High School</span>
            </a>

            <!-- Mobile toggle button -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"><i class="fas fa-bars"></i></span>
            </button>

            <!-- Menu items -->
            <div class="collapse navbar-collapse" id="navbarNav">
                {{--                menus from left side --}}
                <ul class="navbar-nav mr-auto">
                    {{--                <li class="nav-item"> --}}
                    {{--                    <a class="nav-link {{ segmentOne() == 'present-logs' ? 'active' : '' }}" --}}
                    {{--                       href="{{ route('present-logs') }}"> --}}
                    {{--                        <i class="fas fa-user-clock"></i> Present Logs --}}
                    {{--                    </a> --}}
                    {{--                </li> --}}

                </ul>
                {{-- menus from right side --}}
                <ul class="navbar-nav">
                    {{-- Manage Attendance --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs(['attendance-summery', 'present-logs', 'sync-attendance-page']) ? 'active' : '' }}"
                            href="#" id="attendanceDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-clock mr-1"></i> Attendance
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item {{ request()->routeIs('attendance-summery') ? 'active' : '' }}"
                                href="{{ route('attendance-summery') }}">
                                <i class="fas fa-history mr-2"></i> Attendance Logs
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('present-logs') ? 'active' : '' }}"
                                href="{{ route('present-logs') }}">
                                <i class="fas fa-user-check mr-2"></i> Present Logs
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('month-wise-present-report') ? 'active' : '' }}"
                                href="{{ route('month-wise-present-report') }}">
                                <i class="fas fa-gift mr-2"></i> Month Wise Present
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('month-wise-user-summery') ? 'active' : '' }}"
                                href="{{ route('month-wise-user-summery') }}">
                                <i class="fas fa-list mr-2"></i>Month Wise User Summary
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item {{ request()->routeIs('sync-attendance-page') ? 'active' : '' }}"
                                href="{{ route('sync-attendance-page') }}">
                                <i class="fas fa-sync-alt mr-2"></i> Sync Attendance
                            </a>
                        </div>
                    </li>

                    {{-- Configuration --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs(['students.*', 'teachers.*', 'devices.*', 'classes.*', 'sections.*', 'subjects.*']) ? 'active' : '' }}"
                            href="#" id="configDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-cogs mr-1"></i> Admin
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item {{ request()->routeIs('students.*') ? 'active' : '' }}"
                                href="{{ route('students.index') }}">
                                <i class="fas fa-user-graduate mr-2"></i> Students
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('teachers.*') ? 'active' : '' }}"
                                href="{{ route('teachers.index') }}">
                                <i class="fas fa-chalkboard-teacher mr-2"></i> Teachers
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('classes.*') ? 'active' : '' }}"
                                href="{{ route('classes.index') }}">
                                <i class="fas fa-list mr-2"></i> Classes
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('sections.*') ? 'active' : '' }}"
                                href="{{ route('sections.index') }}">
                                <i class="fas fa-layer-group mr-2"></i> Sections
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('subjects.*') ? 'active' : '' }}"
                                href="{{ route('subjects.index') }}">
                                <i class="fas fa-book mr-2"></i> Subjects
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('devices.*') ? 'active' : '' }}"
                                href="{{ route('devices.index') }}">
                                <i class="fas fa-fingerprint mr-2"></i> Devices
                            </a>
                        </div>
                    </li>

                    {{-- Exam Management --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs(['exams.*']) ? 'active' : '' }}"
                            href="#" id="examsDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-pen-nib mr-1"></i> Exam
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item {{ request()->routeIs('exams.index') || request()->routeIs('exams.create') || request()->routeIs('exams.edit') ? 'active' : '' }}"
                                href="{{ route('exams.index') }}">
                                <i class="fas fa-list-alt mr-2"></i> Manage Exams
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('exams.form-fillup.index') ? 'active' : '' }}"
                                href="{{ route('exams.form-fillup.index') }}">
                                <i class="fas fa-edit mr-2"></i> Form Fill Up
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('marks.entry.*') ? 'active' : '' }}"
                                href="{{ route('marks.entry.index') }}">
                                <i class="fas fa-list-ol mr-2"></i> Mark Entry
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('results.generate.*') ? 'active' : '' }}"
                                href="{{ route('results.generate.index') }}">
                                <i class="fas fa-magic mr-2"></i> Generate Result
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('exams.admit-card.index') ? 'active' : '' }}"
                                href="{{ route('exams.admit-card.index') }}">
                                <i class="fas fa-id-card mr-2"></i> Admit Cards
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('exams.attendance-sheet.index') ? 'active' : '' }}"
                                href="{{ route('exams.attendance-sheet.index') }}">
                                <i class="fas fa-clipboard-list mr-2"></i> Attendance Sheets
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('exams.collect-fee.index') ? 'active' : '' }}"
                                href="{{ route('exams.collect-fee.index') }}">
                                <i class="fas fa-money-bill-wave mr-2"></i> Collect Exam Fee
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('exams.form-fillup-report.index') ? 'active' : '' }}"
                                href="{{ route('exams.form-fillup-report.index') }}">
                                <i class="fas fa-file-alt mr-2"></i> Form Fill Up Report
                            </a>
                        </div>
                    </li>

                    {{-- Fee Management --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('fees.*') ? 'active' : '' }}"
                            href="#" id="feesDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-money-bill-wave mr-1"></i> Finance
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item {{ request()->routeIs('fees.types.index') ? 'active' : '' }}"
                                href="{{ route('fees.types.index') }}">
                                <i class="fas fa-tags mr-2"></i> Fee Types
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('fees.collect.index') ? 'active' : '' }}"
                                href="{{ route('fees.collect.index') }}">
                                <i class="fas fa-hand-holding-usd mr-2"></i> Collect Fee
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('fees.report.index') ? 'active' : '' }}"
                                href="{{ route('fees.report.index') }}">
                                <i class="fas fa-chart-bar mr-2"></i> Fee Report
                            </a>
                        </div>
                    </li>

                    {{-- Expenses Management --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="expenseDropdown" role="button"
                            data-toggle="dropdown">
                            <i class="fas fa-wallet mr-1"></i> Expense
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-list mr-2"></i> Categories
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-file-invoice-dollar mr-2"></i> Manage Expense
                            </a>
                        </div>
                    </li>

                    {{-- Website Management --}}
                    <li class="nav-item dropdown {{ request()->routeIs('website.*') ? 'active' : '' }}">
                        <a class="nav-link dropdown-toggle" href="#" id="websiteDropdown" role="button"
                            data-toggle="dropdown">
                            <i class="fas fa-globe mr-1"></i> Website
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item {{ request()->routeIs('website.sliders.*') ? 'active' : '' }}"
                                href="{{ route('website.sliders.index') }}">
                                <i class="fas fa-images mr-2"></i> Sliders
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('website.notices.*') ? 'active' : '' }}"
                                href="{{ route('website.notices.index') }}">
                                <i class="fas fa-bullhorn mr-2"></i> Notices
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-info-circle mr-2"></i> About Us
                            </a>
                        </div>
                    </li>
                </ul>

                <!-- User dropdown on right -->
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs(['profile', 'site-settings']) ? 'active' : '' }}"
                            href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            @if (authUser()->image && file_exists(authUser()->image))
                                <img src="{{ asset(authUser()->image) }}" alt=""
                                    class="img-fluid rounded-circle img-30 mr-2">
                            @else
                                <i class="fas fa-user-circle mr-1"></i>
                            @endif
                            {{ textLimit(authUser()->name, 10) ?? 'Admin User' }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item {{ request()->routeIs('profile') ? 'active' : '' }}"
                                href="{{ route('profile') }}">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <a class="dropdown-item {{ request()->routeIs('site-settings') ? 'active' : '' }}"
                                href="{{ route('site-settings') }}">
                                <i class="fas fa-sliders-h mr-2"></i> Site Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <x-alert-message />

        <div class="main-portion" style="min-height: 100vh">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <span class="text-muted">© {{ date('Y') }}
                    {{ siteSettings()->site_name ?? 'Attendance Management' }}. All rights reserved.</span>
            </div>
        </footer>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <!-- Popper.js -->
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>
    {{-- Datetimepicker --}}
    <script src="{{ asset('assets/common/datetimepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/common/datetimepicker/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/common/datetimepicker/js/moment-timezone-with-data.min.js') }}"></script>
    <script src="{{ asset('assets/common/datetimepicker/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    {{-- Flat date time picker --}}
    <script src="{{ asset('assets/common/flatpicker/flatpicker.min.js') }}"></script>
    <script src="{{ asset('assets/common/select2/js/select2.min.js') }}"></script>

    <script src="{{ asset('assets/common/datetimepicker/js/custom_picker.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script>
        var APP_URL = '{{ url('/') }}';
        $(document).ready(function() {
            // Global dynamic section loader — triggers when #class_id changes
            $(document).on('change', '#class_id', function() {
                var classId = $(this).val();
                var $sectionSelect = $('#section_id');

                // Reset section dropdown
                $sectionSelect.empty().append('<option value="">Select Section</option>');

                if ($sectionSelect.hasClass('select2-hidden-accessible')) {
                    $sectionSelect.select2('destroy');
                }
                $sectionSelect.select2({
                    width: '100%'
                }); // Initialize select2 here for both cases

                if (classId) {
                    $.ajax({
                        url: APP_URL + '/get-sections/' + classId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $.each(data, function(key, section) {
                                $sectionSelect.append('<option value="' + section.id +
                                    '">' + section.name + '</option>');
                            });
                            $sectionSelect.trigger(
                                'change.select2'); // Trigger change to refresh select2
                        }
                    });
                }
                // The else block is no longer needed here as select2 is initialized before the if statement
            });
        });
    </script>
    @stack('js')

</body>

</html>
