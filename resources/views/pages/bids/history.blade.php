@extends('layouts.app')

@section('title', 'My Bid History')

@section('content')
    <div class="container">
        <h1 class="my-4">My Bid History</h1>
        @if ($bids->isEmpty())
            <p>You have not placed any bids yet.</p>
        @else
            <div id ="auction-results" class="columns is-multilin">
                @foreach ($bids as $bid)
                    <div class="column is-one-third">
                        <a href="{{ route('auction.show', $bid->auction->id) }}">
                        <div class="auctions">
                            <a href="{{ route('auction.show', $bid->auction->id) }}">
                            <div class="auctions-image">
                                <a href="{{ route('auction.show', $bid->auction->id) }}">
                                @if ($bid->auction->image)
                                    <img src="{{ asset($bid->auction->image) }}" alt="Auction Image" class="img-fluid">
                                @else
                                    <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                                @endif
                            </div>
                            <div class="auctions-content">
                                <div class="title-auctions">
                                    <a href="{{ route('auction.show', $bid->auction->id) }}">{{ $bid->auction->title }}</a>
                                </div>
                                <p>{{ $bid->auction->description_ }}</p>
                                <p>Your Bid: ${{ number_format($bid->amount, 2) }}</p>
                                @if ($bid->amount == $bid->auction->bids->max('amount'))
                                    <p>Your Bid is the highest</p>
                                @else
                                    <p>Highest Bid: ${{ number_format($bid->auction->bids->max('amount'), 2) }}</p>
                                @endif
                                <p>End Date: {{ $bid->auction->enddate }}</p>
                                <p>Created By: {{ $bid->auction->user->name }}</p>
                            </div>
                        </div>
                    </div>
            @endforeach
            </div>
        @endif
    </div>
@endsection