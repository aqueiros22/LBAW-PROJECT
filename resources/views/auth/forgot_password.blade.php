@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <div class="container">
        <h1 class="my-4">Forgot Password</h1>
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

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                        @if ($errors->has('email'))
                            <span class="text-danger">
                                {{ $errors->first('email') }}
                            </span>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary">Send Recovery Email</button>
                    <a class="btn btn-outline-secondary" href="{{ route('login') }}">Back to Login</a>
                </form>
            </div>
        </div>
    </div>
@endsection
