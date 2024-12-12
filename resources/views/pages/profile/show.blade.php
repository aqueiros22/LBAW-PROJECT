@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="container">
        <h1 class="my-4">Profile</h1>
        <div class="card">
            <div class="card-body">
                <div class="profile-image">
                    @if ($user->profile_image)
                    <img src="{{ asset($user->profile_image) }}" alt="Profile Image" class="img-fluid rounded-circle">
                    @else
                        <img src="https://tm.ibxk.com.br/2017/06/22/22100428046161.jpg?ims=750x" alt="Placeholder Image" class="img-fluid rounded-circle">
                    @endif
                </div>
                <h5 class="card-title">{{ $user->name }}</h5>
                <p class="card-text">Email: {{ $user->email }}</p>
                @if (Auth::id() === $user->id)
                    <a href="{{ route('profile.edit', $user->id) }}" class="btn btn-edit mt-4">Edit Profile</a>
                    <a href="{{ route('favourites.index') }}" class="btn btn-edit mt-4">View My Favorite Auctions</a>
                    <a href="{{ route('balance.add') }}" class="btn btn-edit mt-4">Add Credit</a>
                    <form method="POST" action="{{ route('user.destroy', $user->id) }}" style="display:inline;" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
                            Delete My Account
                        </button>
                    </form>
                @endif
                @if(Auth::user() && Auth::user()->isAdmin())
                    @if (Auth::id() != $user->id) <!-- Opening the condition -->
                        @if ($user->is_blocked)
                            <form method="POST" action="{{ route('user.unblock', $user->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success mt-4">UNBLOCK USER(Admin)</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('user.block', $user->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger mt-4">BLOCK USER(Admin)</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('user.destroy', $user->id) }}" style="display:inline;" class="mt-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('As an admin, are you sure you want to delete this user? This action cannot be undone.')">
                                DELETE USER(Admin)
                            </button>
                        </form>
                        @if ($user->is_blocked)
                            <h3 class="my-4">User Appeal</h3>
                            @if ($user->appeals->isEmpty())
                                <p>No appeals have been submitted by this user.</p>
                            @else
                                <div class="card mt-4">
                                    <div class="card-body">
                                        @foreach ($user->appeals as $appeal)
                                            <div class="appeal">
                                                <p><strong>Appeal Content:</strong> {{ $appeal->content }}</p>
                                                <hr>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endif <!-- Closing the condition -->
                @endif
            </div>
        </div>

        <h2 class="my-4 section-header">Auctions</h2>   

        @if ($user->auctions->isEmpty())
            <p>You have not created any auctions yet.</p>
        @else
            <div class="columns is-multiline">
                @foreach ($user->auctions as $auction)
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

        @if (Auth::check() && Auth::id() !== $user->id)
            <div class="rate-button-container">
                <a href="{{ route('review.create', $user->id) }}" class="btn btn-edit mt-4">Rate {{ $user->name }}</a>
            </div>
        @endif


        <h2 class="my-4 section-header">Reviews</h2>

            @if ($user->reviewsReceived->isEmpty())
                <p>No reviews yet.</p>
            @else
                <div class="reviews-container">
                    @foreach ($user->reviewsReceived as $review)
                        <div class="review-card">
                            <div class="review-header">
                                <div class="review-rating">
                                    <span class="rating-stars">
                                        {{ str_repeat('★', $review->rating) }}
                                        {{ str_repeat('☆', 5 - $review->rating) }}
                                    </span>
                                </div>
                                <div class="review-author">
                                    @if ($review->reviewer)
                                        <span class="reviewer-name">By: {{ $review->reviewer->name }}</span>
                                    @else
                                        <span class="reviewer-name">By: [Deleted User]</span>
                                    @endif
                                    <span class="review-date">{{ $review->date_ }}</span>
                                </div>
                            </div>
                            <div class="review-body">
                                <p>{{ $review->content }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

    </div>
    <form id="upload-form" method="POST" action="/file/upload" enctype="multipart/form-data">
        @csrf
        <input id="file-input" name="file" type="file" accept="image/*" required>
        <input name="id" type="number" value="{{ $user->id }}" hidden>
        <input name="type" type="text" value="profile" hidden>
        <button id="upload-button" type="submit" disabled>Submit</button>
    </form>

    <!-- Área para exibir a imagem selecionada -->
    <div id="crop-container" style="display: none;">
        <img id="selected-image" style="max-width: 100%; display: block;">
        <button id="crop-button" type="button">Cortar</button>
    </div>

@endsection
