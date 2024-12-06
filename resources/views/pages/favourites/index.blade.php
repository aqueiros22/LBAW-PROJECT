@extends('layouts.app')

@section('title', 'My favourite Auctions')

@section('content')
    <div class="container">
        <h1 class="my-4">My favourite Auctions</h1>
        @if ($favourites->isEmpty())
            <p>You have no favourite auctions.</p>
        @else
            <div class="row">
                @foreach ($favourites as $favourite)
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">{{ $favourite->auction->title }}</h5>
                                <p class="card-text">{{ $favourite->auction->description_ }}</p>
                                <p>Reserve Price: ${{ number_format($favourite->auction->reserveprice, 2) }}</p>
                                <p>End Date: {{ $favourite->auction->enddate }}</p>
                                <a href="{{ route('auction.show', $favourite->auction->id) }}" class="btn btn-primary">View Auction</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection