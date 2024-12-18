@extends('layouts.app')

@section('title', 'My Bid History')

@section('content')
    <div class="container">
        <h1 class="my-4">My Bid History</h1>
        
        <h3>Auctions Where I Have the Highest Bid</h3>
        @if ($highestBids->isEmpty())
            <div >
                <p class="text-center">You have the highest bid on no auctions.</p>
            </div>
        @else
            <div id="auction-results" class="columns is-multilin">
                @foreach ($highestBids as $bid)
                    <div class="column is-one-third">
                        <div class="auctions">
                            <div class="auctions-image">
                                <a href="{{ route('auction.show', $bid->auction->id) }}">
                                    @if ($bid->auction->image)
                                        <img src="{{ asset($bid->auction->image) }}" alt="Auction Image" class="img-fluid">
                                    @else
                                        <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                                    @endif
                                </a>
                            </div>
                            <div class="auctions-content">
                                <div class="title-auctions">
                                    <a href="{{ route('auction.show', $bid->auction->id) }}">{{ $bid->auction->title }}</a>
                                </div>
                                <p>{{ $bid->auction->description_ }}</p>
                                <p>Your Bid: ${{ number_format($bid->amount, 2) }}</p>
                                <p>End Date: {{ $bid->auction->enddate }}</p>
                                <p>Created By: {{ $bid->auction->user->name }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <h3>Auctions Where I Have Bid But Not the Highest</h3>
        @if ($nonHighestBids->isEmpty())
            <div id="auction-results">
                <p class="text-center">You have bid on no auctions that are not the highest bid.</p>
            </div>
        @else
            <div id="auction-results" class="columns is-multilin">
                @foreach ($nonHighestBids as $bid)
                    <div class="column is-one-third">
                        <div class="auctions">
                            <div class="auctions-image">
                                <a href="{{ route('auction.show', $bid->auction->id) }}">
                                    @if ($bid->auction->image)
                                        <img src="{{ asset($bid->auction->image) }}" alt="Auction Image" class="img-fluid">
                                    @else
                                        <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                                    @endif
                                </a>
                            </div>
                            <div class="auctions-content">
                                <div class="title-auctions">
                                    <a href="{{ route('auction.show', $bid->auction->id) }}">{{ $bid->auction->title }}</a>
                                </div>
                                <p>{{ $bid->auction->description_ }}</p>
                                <p>Your Bid: ${{ number_format($bid->amount, 2) }}</p>
                                <p>End Date: {{ $bid->auction->enddate }}</p>
                                <p>Created By: {{ $bid->auction->user->name }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <h3>Auctions I Have Won</h3>
        @if ($wonAuctions->isEmpty())
            <div id="auction-results">
                <p class="text-center">You have not won any auctions.</p>
            </div>        
        @else
            <div id="auction-results" class="columns is-multilin">
                @foreach ($wonAuctions as $bid)
                    <div class="column is-one-third">
                        <div class="auctions">
                            <div class="auctions-image">
                                <a href="{{ route('auction.show', $bid->auction->id) }}">
                                    @if ($bid->auction->image)
                                        <img src="{{ asset($bid->auction->image) }}" alt="Auction Image" class="img-fluid">
                                    @else
                                        <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                                    @endif
                                </a>
                            </div>
                            <div class="auctions-content">
                                <div class="title-auctions">
                                    <a href="{{ route('auction.show', $bid->auction->id) }}">{{ $bid->auction->title }}</a>
                                </div>
                                <p>{{ $bid->auction->description_ }}</p>
                                <p>Your Bid: ${{ number_format($bid->amount, 2) }}</p>
                                <p>Created By: {{ $bid->auction->user->name }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection