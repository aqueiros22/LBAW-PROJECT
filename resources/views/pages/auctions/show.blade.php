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
            @if (auth()->id() === $auction->id_user)
                <a href="{{ route('auction.edit', $auction->id) }}" class="btn btn-edit mt-4">Edit Auction</a>
                <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to delete this auction?')">
                        Delete Auction
                    </button>
                </form>
            @endif
            <a href="{{ url()->previous() }}" class="button is-primary mt-4">Back to Auctions</a>
        </div>
    @endsection
