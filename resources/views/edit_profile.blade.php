@extends('layouts.app')
@section('title','Update Profile')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Update Profile</h3>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-plus-circle mr-2"></i> Basic Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('update-profile') }}" id="prevent-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Name {!! starSign() !!}</label>
                            <input type="text" name="name" value="{{ old('name') ?? authUser()->name ?? '' }}"
                                   class="form-control {{ hasError('name') }}"
                                   placeholder="Name">
                            @error('name')
                            {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Email {!! starSign() !!}</label>
                            <input type="text" name="email" value="{{ old('email') ?? authUser()->email ?? '' }}"
                                   class="form-control {{ hasError('email') }}"
                                   placeholder="Email">
                            @error('email')
                            {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Mobile {!! starSign() !!}</label>
                            <input type="text" name="mobile" value="{{ old('mobile') ?? authUser()->mobile ?? '' }}"
                                   class="form-control {{ hasError('mobile') }}"
                                   placeholder="Mobile">
                            @error('mobile')
                            {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Image</label>
                            <input type="file" name="image"
                                   class="form-control"
                                   placeholder="Image" accept=".jpg,.jpeg,.png">
                            @error('image')
                            {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                   class="form-control"
                                   placeholder="Password">
                            @error('password')
                            {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="text-right mt-2">
                    <x-submit-button/>
                </div>
            </form>
        </div>
    </div>
@endsection

