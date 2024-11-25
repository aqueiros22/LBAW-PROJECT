@extends('layouts.app')

@section('title', 'Create Auction')

@section('content')
    <div class="container">
        <h1 class="my-4 text-center">Create Auction</h1>

        <form action="{{ route('auction.store') }}" method="POST" enctype="multipart/form-data">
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

            <div class="form-group-img">
                <label for="auction_image">Auction Image</label>
                <label for="auction_image" class="custom-file-upload">
                    Choose File
                </label>
                <input type="file" name="auction_image" id="auction_image" class="form-control-file">
                <span class="file-name">No file selected</span>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Create Auction</button>
        </form>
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
