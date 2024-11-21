@extends('layouts.app')

@section('title', $auction->title)

@section('content')
    <div class="container">
        <h1 class="my-4">{{ $auction->title }}</h1>
        <div class="auction">
            <div class="auction-content">
                <p class="subtitle">{{ $auction->description_ }}</p>
                <p>Reserve Price: ${{ number_format($auction->reserveprice, 2) }}</p>
                <p>End Date: {{ $auction->enddate }}</p>
                <p>Created By: {{ $auction->user->name }}</p>
                
                <p id="auction-timer" class="timer"></p>

                <div id="auction-data" data-enddate="{{ $auction->enddate }}"></div>
            </div>
        </div>
        <a href="{{ url()->previous() }}" class="button is-primary mt-4">Back to Auctions</a>
    </div>
@endsection
