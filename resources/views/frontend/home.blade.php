@extends('frontend.layouts.master')

@section('title', 'Welcome to ' . (siteSettings()->site_name ?? 'Shibu High School'))

@section('content')
    <div class="container mt-4">
        <div class="row">
            <!-- LEFT: Sliders & About -->
            <main class="col-md-8 mb-4">
                <!-- Carousel Default Image if no sliders -->
                @if (count($sliders) > 0)
                    <div id="heroCarousel" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            @foreach ($sliders as $idx => $s)
                                <li data-target="#heroCarousel" data-slide-to="{{ $idx }}"
                                    class="{{ $idx == 0 ? 'active' : '' }}"></li>
                            @endforeach
                        </ol>
                        <div class="carousel-inner"
                            style="border-radius: 5px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            @foreach ($sliders as $idx => $s)
                                <div class="carousel-item {{ $idx == 0 ? 'active' : '' }}">
                                    <img src="{{ asset($s->image) }}" class="d-block w-100"
                                        style="height: 400px; object-fit: cover;" alt="{{ $s->title }}">
                                    <div class="carousel-caption d-none d-md-block"
                                        style="background: rgba(0,0,0,0.5); border-radius: 5px;">
                                        <h5>{{ $s->title }}</h5>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center"
                        style="height: 400px; border-radius: 5px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <div class="text-center text-muted">
                            <i class="fas fa-school fa-5x mb-3 opacity-25"></i>
                            <h2>Welcome to Our School</h2>
                            <p>Building the leaders of tomorrow.</p>
                        </div>
                    </div>
                @endif

                <section id="headmaster-message" class="widget mt-4">
                    <h4 class="widget-title">Message from the Headmaster</h4>
                    <div class="d-flex mt-3">
                        <img src="https://via.placeholder.com/150" class="rounded border mr-4"
                            style="width: 120px; height: 120px; object-fit: cover;">
                        <p class="text-muted text-justify" style="font-size: 15px; line-height: 1.6;">
                            "Education is the most powerful weapon which you can use to change the world. At our
                            institution, we focus on both academic excellence and moral building. We ensure that every
                            student who leaves our gates is well equipped to face the challenges of the modern world with an
                            upright character and profound intelligence. Welcome to our vibrant community of learners!"
                            <br><br><strong class="text-dark">Mr. Headmaster Name</strong><br><small>Headmaster, Shibu High
                                School</small>
                        </p>
                    </div>
                </section>
            </main>

            <!-- RIGHT: Notice Board & Result Search -->
            <aside class="col-md-4">

                <!-- Result Search Widget -->
                <section id="result-search-widget" class="widget" style="background: #e3f2fd; border: 1px solid #b6d4fe;">
                    <h4 class="text-primary font-weight-bold mb-3 border-bottom border-primary pb-2"><i
                            class="fas fa-search-plus mr-2"></i> Result Search</h4>

                    @if (session('error'))
                        <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('frontend.result.search') }}" method="GET">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold small text-muted">Student ID / Index No.</label>
                            <input type="text" name="student_id" class="form-control border-primary"
                                placeholder="Enter Student ID" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block font-weight-bold shadow-sm">
                            <i class="fas fa-search mr-2"></i> Find My Result
                        </button>
                    </form>
                </section>

                <!-- Notice Board -->
                <section id="notice-board-widget" class="notice-board shadow-sm mt-4">
                    <div class="notice-header">
                        <i class="fas fa-bell mr-2"></i> Notice Board
                    </div>
                    <ul class="notice-list">
                        @forelse($notices as $notice)
                            <li>
                                <div class="d-flex align-items-start">
                                    <div class="notice-date text-center" style="min-width: 50px;">
                                        <span class="d-block font-weight-bold"
                                            style="font-size: 16px;">{{ date('d', strtotime($notice->created_at)) }}</span>
                                        <span class="d-block text-uppercase"
                                            style="font-size: 10px;">{{ date('M', strtotime($notice->created_at)) }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ $notice->pdf_file ? asset($notice->pdf_file) : '#' }}"
                                            {!! $notice->pdf_file ? 'target="_blank"' : '' !!} class="font-weight-bold"
                                            style="font-size: 14px; line-height: 1.3;">
                                            {{ $notice->title }}
                                        </a>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="p-4 text-center text-muted small">No notices published yet.</li>
                        @endforelse
                    </ul>
                    @if (count($notices) > 0)
                        <div class="text-center p-2 border-top bg-light text-muted">
                            <a href="{{ route('frontend.notices') }}"
                                class="small font-weight-bold text-decoration-none">View All Notices <i
                                    class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    @endif
                </section>

                <!-- Quick Info -->
                <section id="quick-stats-widget" class="widget mt-4">
                    <h4 class="widget-title">Quick Stats</h4>
                    <div class="row text-center mt-3">
                        <div class="col-6 mb-3">
                            <h3 class="text-primary font-weight-bold mb-0">1,250+</h3>
                            <span class="small text-muted font-weight-bold">Students</span>
                        </div>
                        <div class="col-6 mb-3">
                            <h3 class="text-success font-weight-bold mb-0">45+</h3>
                            <span class="small text-muted font-weight-bold">Teachers</span>
                        </div>
                    </div>
                </section>

            </aside>
        </div>
    </div>
@endsection
