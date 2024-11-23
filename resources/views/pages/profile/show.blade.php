@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="container">
        <h1 class="my-4">Profile</h1>
        <div class="card">
            <div class="card-body">
                <div class="profile-image">
                    @if ($user->profile_image)
                        <img src="{{ $user->profile_image }}" alt="Profile Image" class="img-fluid rounded-circle">
                    @else
                        <img src="https://tm.ibxk.com.br/2017/06/22/22100428046161.jpg?ims=750x" alt="Placeholder Image" class="img-fluid rounded-circle">
                    @endif
                </div>
                <h5 class="card-title">{{ $user->name }}</h5>
                <p class="card-text">Email: {{ $user->email }}</p>
                @if (Auth::id() === $user->id)
                    <a href="{{ route('profile.edit', $user->id) }}" class="btn btn-primary">Edit Profile</a>
                @endif
            </div>
        </div>
    </div>
@endsection