@extends('layouts.app')

@section('title', 'My Favourite Auctions')

@section('content')
    <div class="container">
        <h1 class="my-4">My Favourite Auctions</h1>
        @if ($favourites->isEmpty())
            <p>You have no favourite auctions.</p>
        @else
            <div id="auction-results" class="columns is-multiline">
                @foreach ($favourites as $favourite)
                    <div class="column is-one-third">
                        <a href="{{ route('auction.show', $favourite->auction->id) }}">
                            <div class="auctions">
                                <div class="auctions-image">
                                    @if ($favourite->auction->image)
                                        <img src="{{ asset($favourite->auction->image) }}" alt="Auction Image" class="img-fluid">
                                    @else
                                        <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                                    @endif
                                </div>
                                <div class="auctions-content">
                                    <div class="title-auctions">
                                        <a href="{{ route('auction.show', $favourite->auction->id) }}">{{ $favourite->auction->title }}</a>
                                    </div>
                                    <p>{{ $favourite->auction->description_ }}</p>
                                    @if ($favourite->auction->bids->isNotEmpty())
                                        <p>Highest Bid: ${{ number_format($favourite->auction->bids->max('amount'), 2) }}</p>
                                    @else
                                        <p>Reserve Price: ${{ number_format($favourite->auction->reserveprice, 2) }}</p>
                                    @endif
                                    <p>End Date: {{ $favourite->auction->enddate }}</p>
                                    <p>Created By: {{ $favourite->auction->user->name }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection