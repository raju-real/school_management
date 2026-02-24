@extends('frontend.layouts.master')

@section('title', 'Notice Board')

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="notice-board shadow-sm">
                    <div class="notice-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-bullhorn mr-2"></i> All Notices</span>
                        <a href="{{ route('home') }}" class="btn btn-light btn-sm text-dark"><i class="fas fa-arrow-left"></i>
                            Home</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="notice-list">
                            @forelse($notices as $notice)
                                <li class="d-flex align-items-center justify-content-between p-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="notice-date text-center bg-light border p-2 rounded mr-3"
                                            style="min-width: 60px;">
                                            <span class="d-block font-weight-bold text-danger pb-1 border-bottom"
                                                style="font-size: 18px;">{{ date('d', strtotime($notice->created_at)) }}</span>
                                            <span class="d-block text-uppercase pt-1"
                                                style="font-size: 11px;">{{ date('M Y', strtotime($notice->created_at)) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="font-weight-bold mb-1">
                                                <a href="{{ $notice->pdf_file ? asset($notice->pdf_file) : '#' }}"
                                                    {!! $notice->pdf_file ? 'target="_blank"' : '' !!} class="text-dark text-decoration-none">
                                                    {{ $notice->title }}
                                                </a>
                                            </h6>
                                            @if ($notice->description)
                                                <p class="text-muted small mb-0">{{ Str::limit($notice->description, 100) }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        @if ($notice->pdf_file)
                                            <a href="{{ asset($notice->pdf_file) }}" target="_blank"
                                                class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-file-pdf mr-1"></i> View
                                            </a>
                                        @endif
                                    </div>
                                </li>
                            @empty
                                <li class="p-5 text-center text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 opacity-25 d-block"></i>
                                    No notices are available at this moment.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
