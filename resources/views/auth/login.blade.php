@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="container">
        <h1 class="my-4">Login</h1>
        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('is_blocked'))
                    <div class="mt-4 alert alert-danger">
                        <p>Your account has been blocked. {{ session('appeal_submitted') ? 'You have already submitted an appeal.' : 'Please submit an appeal to the support team.' }}</p>
                    </div>

                    @if (!session('appeal_submitted'))
                        <form action="{{ route('login.appeal') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_user" value="{{ session('user_id') }}">
                            <div class="mb-3">
                                <label for="content" class="form-label">Appeal Message</label>
                                <textarea id="content" name="content" class="form-control" rows="3" required></textarea>
                                @error('content')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Appeal</button>
                        </form>
                    @endif
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                        @if ($errors->has('email'))
                            <span class="error">
                                {{ $errors->first('email') }}
                            </span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" class="form-control" name="password" required>
                        @if ($errors->has('password'))
                            <span class="error">
                                {{ $errors->first('password') }}
                            </span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    <a class="btn btn-edit" href="{{ route('register') }}">Register</a>
                </form>
                <div class="forgot-pass">
                    <a class="btn btn-link" href="{{ route('password.request') }}">Forgot my password</a>
                </div>
                <a href="{{ route('google-auth') }}" class="btn btn-google">
                    <i class="fab fa-google"></i> Continue with Google
                </a>
                <div class="guest-login">
                    <a class="btn btn-guest" href="{{ route('auctions.index') }}">Continue as Guest</a>
                </div>
            </div>
        </div>
    </div>
@endsection