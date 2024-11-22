@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="container">
        <h1 class="my-4">Profile</h1>
        <div class="profile">
            <div class="profile-body">
                <div class="profile-image">
                    @if ($user->profile_image)
                        <img src="{{ asset($user->profile_image) }}" alt="Profile Image" class="img-fluid rounded-circle">
                    @else
                        <img src="https://tm.ibxk.com.br/2017/06/22/22100428046161.jpg?ims=750x" alt="Placeholder Image" class="img-fluid rounded-circle">
                    @endif
                </div>
                <h5 class="profile-name">{{ $user->name }}</h5>
                <p class="profile-email">Email: {{ $user->email }}</p>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>

        <h2 class="my-4 section-header">Auctions</h2>   

        @if ($auctions->isEmpty())
            <p>You have not created any auctions yet.</p>
        @else
            <div class="columns is-multiline">
                @foreach ($auctions as $auction)
                    <div class="column is-one-third">
                        <div class="auction">
                            <div class="auctions-image">
                                @if ($auction->auction_image)
                                    <img src="{{ asset($auction->auction_image) }}" alt="Auction Image" class="img-fluid">
                                @else
                                    <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                                @endif
                            </div>
                            <div class="auctions-content">
                            <div class="title-auctions">
                                <a href="{{ route('auction.show', $auction->id) }}">{{ $auction->title }}</a>
                            </div>
                                <p class="subtitle">{{ $auction->description_ }}</p>
                                <p>Reserve Price: ${{ number_format($auction->reserveprice, 2) }}</p>
                                <p>End Date: {{ $auction->enddate }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
