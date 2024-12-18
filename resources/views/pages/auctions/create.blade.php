@extends('layouts.app')

@section('title', 'Create Auction')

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
        <h1 class="my-4 text-center">Create Auction</h1>

        <form id=profile-form action="{{ route('auction.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="title">Auction Title</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="Enter auction title" required>
            </div>

            <div class="form-group">
                <label for="reserveprice">Reserve Price</label>
                <input type="number" name="reserveprice" id="reserveprice" class="form-control" placeholder="Enter reserve price" required>
            </div>

            <div class="form-group">
                <label for="description_">Description</label>
                <textarea name="description_" id="description_" class="form-control" rows="4" placeholder="Enter description" required></textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Select a Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="startdate">Start Date</label>
                <input type="datetime-local" name="startdate" id="startdate" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="enddate">End Date</label>
                <input type="datetime-local" name="enddate" id="enddate" class="form-control" required>
            </div>
            <div class="form-group">
                        <label for="file-input">Auction Image</label>
                        <label for="file-input" class="custom-file-upload">
                            Choose File
                        </label>
                        <input id="file-input" name="file" type="file" accept="image/*">
                        <input name="type" type="text" value="profile" hidden>
                        <span class="file-name">No file selected</span>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Create Auction</button>
        </form>
    </div>
    </div>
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
