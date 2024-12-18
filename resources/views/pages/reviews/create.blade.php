@extends('layouts.app')

@section('title', 'Write a Review')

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
    <h1 class="my-4">Review {{ $user->name }}</h1>
    <form method="POST" action="{{ route('review.store', $user->id) }}">
        @csrf
        <div class="form-group">
            <label for="rating" class="form-label">Rating</label>
            <select name="rating" id="rating" class="form-control" required>
                <option value="" disabled selected>Select Rating</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label for="content" class="form-label">Review</label>
            <textarea name="content" id="content" class="form-control" rows="4" placeholder="Write your review here..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Submit Review</button>
    </form>
</div>
@endsection
