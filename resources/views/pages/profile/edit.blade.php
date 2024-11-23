@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="container">
        <h1 class="my-4">Edit Profile</h1>
        <div class="edit-profile">
            <div class="profile">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('update_error'))
                    <div class="alert alert-danger">
                        {{ session('update_error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update', $user->id) }}">
                    @csrf
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="profile_image">Profile Image URL</label>
                        <input type="url" class="form-control" id="profile_image" name="profile_image" value="{{ old('profile_image', $user->profile_image) }}">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
@endsection