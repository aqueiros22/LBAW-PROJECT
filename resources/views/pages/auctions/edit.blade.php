@extends('layouts.app')

@section('title', 'Edit Auction')

@section('content')
    <div class="container">
        <h1 class="my-4">Edit Auction</h1>
        <form action="{{ route('auction.update', $auction->id) }}" method="POST" enctype="multipart/form-data">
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

            <div class="form-group-img">
                <label for="auction_image">Auction Image</label>
                <label for="auction_image" class="custom-file-upload">
                    Choose File
                </label>
                <input type="file" name="auction_image" id="auction_image" class="form-control-file">
                <span class="file-name">No file selected</span>
                @if($auction->auction_image)
                    <img src="{{ asset('storage/' . $auction->auction_image) }}" alt="Auction Image" class="img-thumbnail mt-2" width="200">
                @endif
            </div>
            <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
        </form>
        <a href="{{ route('auctions.index') }}" class="btn btn-edit mt-4">Cancel</a>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('auction_image');
            const fileNameDisplay = document.querySelector('.file-name');

            fileInput.addEventListener('change', function() {
                if (fileInput.files.length > 0) {
                    fileNameDisplay.textContent = fileInput.files[0].name;
                } else {
                    fileNameDisplay.textContent = 'No file selected';
                }
            });
        });
    </script>
@endsection
