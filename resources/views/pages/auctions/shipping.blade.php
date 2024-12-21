@extends('layouts.app')

@section('title', 'Shipping Details')

@section('content')
<div class="container">
    <h1 class="my-4">Shipping Details</h1>

    <div class="shipping-details">
        <p>Congratulations, you are the highest bidder for the auction "{{ $auction->title }}"!</p>
        <p>Please provide the following details to proceed with shipping:</p>

        <form action="{{ route('auctions.shipping.submit', $auction->id) }}" method="POST" class="mt-4">
            @csrf

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="address">Shipping Address</label>
                <textarea name="address" id="address" class="form-control" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" name="contact_number" id="contact_number" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Submit Shipping Details</button>
        </form>

        <a href="{{ route('auctions.index') }}" class="btn btn-edit mt-4">Back to Auctions</a>
    </div>
</div>
@endsection
