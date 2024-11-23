@extends('layouts.app')

@section('title', 'Bid History for ' . $auction->title)

@section('content')
    <div class="container">
        <h1 class="my-4">Bid History for {{ $auction->title }}</h1>
        <div class="card">
            <div class="card-body">
                @if ($auction->bids->isEmpty())
                    <p>No bids yet.</p>
                @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Bid Amount</th>
                                <th>Bidder</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($auction->bids as $bid)
                                <tr>
                                    <td>${{ number_format($bid->amount, 2) }}</td>
                                    <td>{{ $bid->user->name }}</td>
                                    <td>{{ $bid->date_ }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                <a href="{{ route('auction.show', $auction->id) }}" class="btn btn-primary mt-4">Back to Auction</a>
            </div>
        </div>
    </div>
@endsection