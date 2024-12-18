@extends('layouts.app')

@section('title', 'Auctions')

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
        <h1 class="my-4">Auctions</h1>

        <div class="mb-4 text-right">
        @if(Auth::guest())
                <p>Welcome, guest! Please <a href="{{ route('login') }}" class="profile-link">log in</a> to access more features.</p>
            @else
                @if(Auth::user() && Auth::user()->isAdmin())
                @else
                    <div class = "main">
                        <a href="{{ route('bids.history') }}" class="btn btn-create-auction">My Bidding History</a>
                        <a href="{{ route('auction.create') }}" class="btn btn-create-auction">Create Auction</a>
                    </div>
                @endif
            @endif
        </div>


        <form method="GET" action="{{ route('auctions.index') }}" class="filter-form" id="search-form">
            <div class="field is-flex filter-container">
                <div class="control is-expanded">
                    <input 
                        class="input search-input" 
                        type="text" 
                        name="search" 
                        id="search" 
                        value="{{ request('search') }}" 
                        placeholder="Enter auction name..."
                    >
                </div>
                <div class="select category-select">
                    <select name="category_id" id="category">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="select category-select">
                    <select name="sort_by" id="sort_by">
                        <option value ="default">Sort by</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="enddate_asc">End Date: Sooner to Later</option>
                        <option value="enddate_desc">End Date: Later to Sooner</option>
                    </select>
                </div>
        </div>
        </form>
        <div id="auction-results">

        </div>
      

@endsection

