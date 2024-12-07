@extends('layouts.app')

@section('title', 'Report Auction')

@section('content')

<div class="container">

    <h1>Report Auction</h1>

    <p class="mt-3">You're reporting the auction: <strong>{{ $auction->title }}</strong></p>

    <!-- Form to Report the Auction -->
    <form action="{{ route('reports.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_auction" value="{{ $auction->id }}">

        <div class="form-group mt-4">
            <label for="type_">Report Type</label>
            <select name="type_" id="type_" class="form-control" required>
                <option value="Fraud">Fraud</option>
                <option value="Inappropriate Content">Inappropriate Content</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group mt-3">
            <label for="description_">Description</label>
            <textarea name="description_" id="description_" class="form-control" rows="5" required placeholder="Provide additional details"></textarea>
        </div>

        <button type="submit" class="btn btn-danger mt-4">Submit Report</button>
    </form>
</div>

@endsection
