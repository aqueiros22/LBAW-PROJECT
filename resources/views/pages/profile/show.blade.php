@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="container">
        <h1 class="my-4">Profile</h1>
        <div class="profile">
            <div class="profile-body">
                <div class="profile-image">
                    @if ($user->profile_image)
                        <img src="{{ asset($user->profile_image) }}" alt="Profile Image" class="img-fluid rounded-circle">
                    @else
                        <img src="https://tm.ibxk.com.br/2017/06/22/22100428046161.jpg?ims=750x" alt="Placeholder Image" class="img-fluid rounded-circle">
                    @endif
                </div>
                <h5 class="profile-name">{{ $user->name }}</h5>
                <p class="profile-email">Email: {{ $user->email }}</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>
    </div>
@endsection