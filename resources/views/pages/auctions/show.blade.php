@extends('layouts.app')

@section('title', $auction->title)

@section('content')
  
@if ($errors->any() || session('success'))
    <div class="modal-overlay" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="messageModalLabel">{{ $errors->any() ? 'Error' : 'Success' }}</h5>
                <button type="button" class="close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                @if ($errors->any())
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @elseif (session('success'))
                    <p>{{ session('success') }}</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
@endif

<div class="container">
    <h1 class="my-4">{{ $auction->title }}</h1>
    <div class="auction-details">
        <div class="auction-image">
            @if ($auction->auction_image)
                <img src="{{ asset($auction->auction_image) }}" alt="Auction Image" class="img-fluid">
            @else
                <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
            @endif
            <div class= auction-buttons>
            <a href="{{ route('auction.bidHistory', $auction->id) }}" class="btn btn-edit mt-4">View Bid History</a>
                <a href="{{ route('auctions.index') }}" class="btn btn-edit mt-4">Back to Auctions</a>
                @auth
                    @if (auth()->check() && auth()->id() !== $auction->user->id && !auth()->user()->isAdmin())
                        <a href="{{ route('reports.create', $auction->id) }}" class="btn btn-edit mt-4">Report Auction</a>
                    @endif
                @endauth
            </div>
        </div>
        <div class="auction-info">
            @if ($wonAuction)
                @if ($addressProvided)    
                    <p>Congratulations! You've successfully won the auction. The item is on its way to your address. We hope you enjoy your purchase!</p>
                @else
                    <form action="{{ route('auction.storeAddress', $auction->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="address">Enter your address:</label>
                            <input type="text" name="address" id="address" class="form-control" Placeholder="Enter your address" required>
                        </div>
                        <div class="form-group">
                            <label for="city">City:</label>
                            <input type="text" name="city" id="city" class="form-control" Placeholder="Enter your city" required>
                        </div>
                        <div class="form-group">
                            <label for="country">Country:</label>
                            <input type="text" name="country" id="country" class="form-control" Placeholder="Enter your address" required>
                        </div>
                        <div class="form-group">
                            <label for="postal_code">Postal Code:</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-control" Placeholder="XXXX-XXX" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Address</button>
                    </form>
                @endif
            @else
                <div class="auction">
                    <div class="auction-content">
                        <p class="subtitle">{{ $auction->description_ }}</p>
                        <p>Reserve Price: ${{ number_format($auction->reserveprice, 2) }}</p>
                        <div class="user-info-container">
                            <p>Created By: 
                                <a href="{{ route('profile.show', ['id' => $auction->user->id]) }}" class="profile-link">
                                    {{ $auction->user->name }}
                                </a>
                            </p>
                        </div>
                        <div class="time">
                            <p id="auction-timer" class="timer"></p>
                            <form id="favourite-form" method="POST" action="{{ route('favourites.toggle', $auction->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-favourite {{ $auction->favourites->contains('user_id', auth()->id()) ? 'favourited' : '' }}">
                                    <span class="material-icons">
                                        {{ $auction->favourites->contains('user_id', auth()->id()) ? 'favorite' : 'favorite_border' }}
                                    </span>
                                </button>
                            </form>
                        </div>
                        <div id="auction-data" 
                            data-enddate="{{ $auction->enddate }}" 
                            data-suspend="{{ $auction->suspend_ ? 'true' : 'false' }}"
                            data-pausestart="{{ $auction->pause_start }}">
                        </div>

                        @if ($highestBid)
                            <div class="user-info-container">
                                <p>Highest Bid: ${{ number_format($highestBid->amount, 2) }} by 
                                    <a href="{{ route('profile.show', ['id' => $highestBid->user->id]) }}" class="profile-link">
                                        {{ $highestBid->user->name }}
                                    </a>
                                </p>
                            </div>
                        @else
                            <p>No bids yet.</p>
                        @endif
                    

                @if(Auth::user()->id === $auction->user->id || Auth::user()->isAdmin())
                    <form action="{{ route('auction.togglePause', $auction->id) }}" method="POST" id="toggle-pause-form">
                        @csrf
                        <button type="button" class="btn {{ $auction->suspend_ ? 'btn-success' : 'btn-warning' }} mt-4" id="toggle-pause-button">
                            {{ $auction->suspend_ ? 'Resume Auction' : 'Pause Auction' }}
                        </button>
                    </form>
                @endif

                @if(Auth::guest())
                    <p>Please <a href="{{ route('login') }}" class="profile-link">log in</a> to access more features.</p>
                @else
                    @if(Auth::user() && Auth::user()->isAdmin())
                        <a href="{{ route('auction.edit', $auction->id) }}" class="btn btn-edit mt-4">Edit Auction</a>
                        <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" class="mt-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('As an admin, are you sure you want to delete this auction?')">
                                Delete Auction
                            </button>
                        </form>
                    @else
                        @if (auth()->id() !== $auction->user->id)
                            @if (now()->lessThan($auction->enddate))
                                @if (!$userHighestBid || $userHighestBid->id !== $highestBid->id)
                                    <form action="{{ route('bids.store') }}" method="POST" class="mt-4">
                                        @csrf
                                        <div class="form-group">
                                            <label for="amount">Bid Amount</label>
                                            <input type="number" name="amount" id="amount" class="form-control" required>
                                        </div>
                                        <input type="hidden" name="id_auction" value="{{ $auction->id }}">
                                        <button type="submit" class="btn btn-place-bid mt-4">Place Bid</button>
                                    </form>
                                @else
                                    <p class="mt-4 highest-bid-message">You already have the highest bid.</p>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('auction.edit', $auction->id) }}" class="btn btn-edit mt-4">Edit Auction</a>
                            <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" class="mt-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this auction?')">
                                    Delete Auction
                                </button>
                            </form>
                        @endif
                    @endif
                @endif
            @endif
            </div>
        </div>
    </div>
</div>
@endsection
