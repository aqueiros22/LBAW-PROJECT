@extends('layouts.app')

@section('title', 'My Bid History')

@section('content')
    <div class="container">
        <h1 class="my-4">My Bid History</h1>
        @if ($bids->isEmpty())
            <p>You have not placed any bids yet.</p>
        @else
            <div class="row">
                @foreach ($bids as $bid)
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">{{ $bid->auction->title }}</h5>
                                <p class="card-text">Bid Amount: ${{ number_format($bid->amount, 2) }}</p>
                                <p class="card-text">Date: {{ $bid->date_ }}</p>
                                <a href="{{ route('auction.show', $bid->auction->id) }}" class="btn btn-primary">View Auction</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection