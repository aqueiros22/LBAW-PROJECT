@extends('layouts.app')

@section('title', 'Auctions')

@section('content')
    <div class="container">
        <h1 class="my-4">Auctions</h1>

        <div class="mb-4 text-right">
        @if(Auth::user()->isAdmin())

        @else
            <a href="{{ route('auction.create') }}" class="btn btn-create-auction">Create Auction</a>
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

                <div class="control">
                    <div class="select category-select">
                        <select name="category_id" id="category" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                                    {{ $category->category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </form>
        <div id="auction-results">

        </div>
        @if ($auctions->isEmpty())
            <p>No auctions available.</p>
        @else
            @include('partials.auction_list', ['auctions' => $auctions])
        @endif
    </div>
@endsection
