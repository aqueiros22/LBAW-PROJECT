@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

@if ($errors->any() || session('success'))
    <div class="modal-overlay" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="messageModalLabel">{{ $errors->any() ? 'Error' : 'Success' }}</h5>
                <button type="button" class="close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                @if ($errors->any())
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @elseif (session('success'))
                    <p>{{ session('success') }}</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
@endif
    <div class="container">
        <h1 class="my-4">Edit Profile</h1>
        <div class="edit-profile">
            <div class="profile">
         
                @if (session('update_error'))
                    <div class="alert alert-danger">
                        {{ session('update_error') }}
                    </div>
                @endif

                <form id="profile-form" method="POST" action="{{ route('profile.update', $user->id) }}" enctype="multipart/form-data">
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
                    <label for="file-input">Profile Image</label>
                        <label for="file-input" class="custom-file-upload">
                            Choose File
                        </label>
                        <input id="file-input" name="file" type="file" accept="image/*">
                        <input name="id" type="number" value="{{ $user->id }}" hidden>
                        <input name="type" type="text" value="profile" hidden>
                        <span class="file-name">No file selected</span>
                    </div>
                
                    
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" name="current_password" id="current_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for cropping the image -->
    <div id="crop-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Image</h5>
            </div>
            <div class="modal-body">
                <img id="crop-image" style="max-width: 100%;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="crop-confirm-button">Crop</button>
            </div>
        </div>
    </div>
@endsection