@extends('layouts.app')

@section('title', 'Auctions')

@section('content')
    <div class="container">
        <h1 class="my-4">Auctions</h1>
        @if ($auctions->isEmpty())
            <p>No auctions available.</p>
        @else
            <div class="columns is-multiline">
            @foreach ($auctions as $auction)
                <div class="column is-one-third">
                    <div class="auctions">
                        <div class="auctions-content">
                        <p class="title">
                            <a href="{{ route('auction.show', $auction->id) }}">{{ $auction->title }}</a>
                            </p>
                            <p class="subtitle">{{ $auction->description_ }}</p>
                            <p>Reserve Price: ${{ number_format($auction->reserveprice, 2) }}</p>
                            <p>End Date: {{ $auction->enddate }}</p>
                            <p>Created By: {{ $auction->user->name }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            </div>
        @endif
    </div>
@endsection