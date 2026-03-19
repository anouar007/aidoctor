@extends('layouts.app')

@section('title', 'Login')

@section('content')

<!-- Outer Row -->
<div class="row justify-content-center mt-5">

    <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <!-- Image Half (Optional, using a solid color or gradient here) -->
                    <div class="col-lg-6 d-none d-lg-block bg-login-image rounded-left" style="background: url('https://images.unsplash.com/photo-1551076805-e1869033e561?q=80&w=1600&auto=format&fit=crop') center; background-size: cover;"></div>
                    
                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
                                <h1 class="h4 text-gray-900 mb-2">AIDoctor Clinic</h1>
                                <p class="text-muted mb-4">Sign in to your account</p>
                            </div>

                            @if($errors->any())
                                <div class="alert alert-danger px-3 py-2 small mb-4">
                                    <ul class="mb-0 pl-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form class="user" method="POST" action="{{ url('/login') }}">
                                @csrf
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user"
                                        id="email" name="email" aria-describedby="emailHelp"
                                        placeholder="Enter Email Address..." value="{{ old('email') }}" required autofocus>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user"
                                        id="password" name="password" placeholder="Password" required>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                        <label class="custom-control-label" for="remember">Remember
                                            Me</label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold">
                                    Login
                                </button>
                            </form>
                            
                            <hr>
                            <div class="text-center">
                                <span class="small text-muted">A secure clinical system.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
