@extends('layouts.app')

@section('title', 'Edit Auction')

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
        <h1 class="my-4">Edit Auction</h1>
        <form id=profile-form action="{{ route('auction.update', $auction->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" 
                       value="{{ old('title', $auction->title) }}" required>
            </div>

            <div class="form-group">
                <label for="reserveprice">Reserve Price</label>
                <input type="number" step="0.01" name="reserveprice" id="reserveprice" class="form-control" 
                       value="{{ old('reserveprice', $auction->reserveprice) }}" required>
            </div>

            <div class="form-group">
                <label for="description_">Description</label>
                <textarea name="description_" id="description_" class="form-control" required>{{ old('description_', $auction->description_) }}</textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                            {{ $category->id == old('category_id', $auction->item->id_category ?? null) ? 'selected' : '' }}>
                        {{ $category->category }}
                    </option>
                @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="startdate">Start Date</label>
                <input type="datetime-local" name="startdate" id="startdate" class="form-control"
                    value="{{ old('startdate', $auction->startdate->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="form-group">
                <label for="enddate">End Date</label>
                <input type="datetime-local" name="enddate" id="enddate" class="form-control" 
                       value="{{ old('enddate', $auction->enddate->format('Y-m-d\TH:i')) }}" required>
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
            <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
        </form>
        <a href="{{ route('auctions.index') }}" class="btn btn-edit mt-4">Cancel</a>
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
