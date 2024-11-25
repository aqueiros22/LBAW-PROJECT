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


        <form method="GET" action="{{ route('auctions.index') }}" class="filter-form">
            <div class="field is-flex filter-container">
                <div class="control is-expanded">
                    <input 
                        class="input search-input" 
                        type="text" 
                        name="search" 
                        id="search" 
                        value="{{ request('search') }}" 
                        placeholder="Enter auction name..." 
                        onkeypress="if(event.keyCode === 13) this.form.submit()"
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
        @if ($auctions->isEmpty())
            <p>No auctions available.</p>
        @else
            <div class="columns is-multiline">
            @foreach ($auctions as $auction)
                <div class="column is-one-third">
                    <a href="{{ route('auction.show', $auction->id) }}">
                    <div class="auctions">
                        <a href="{{ route('auction.show', $auction->id) }}">
                        <div class="auctions-image">
                            <a href="{{ route('auction.show', $auction->id) }}">
                            @if ($auction->image)
                                <img src="{{ asset($auction->image) }}" alt="Auction Image" class="img-fluid">
                            @else
                                <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                            @endif
                        </div>
                        <div class="auctions-content">
                            <div class="title-auctions">
                                <a href="{{ route('auction.show', $auction->id) }}">{{ $auction->title }}</a>
                            </div>
                            <p>{{ $auction->description_ }}</p>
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