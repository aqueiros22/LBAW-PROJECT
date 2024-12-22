@extends('layouts.app')

@section('title', 'Profile')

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
        <h1 class="my-4">Profile</h1>
        <div class="card">
            <div class="card-body">
                <div class="profile-image">
                    @if ($user->profile_image)
                    <img src="{{ asset($user->profile_image) }}" alt="Profile Image" class="img-fluid">
                    @else
                        <img src="https://tm.ibxk.com.br/2017/06/22/22100428046161.jpg?ims=750x" alt="Placeholder Image" class="img-fluid rounded-circle">
                    @endif
                </div>
                <h5 class="card-title">{{ $user->name }}</h5>
                <p class="card-text">Email: {{ $user->email }}</p>
                @if (Auth::id() === $user->id && Auth::user()->isAdmin())
                    <a href="{{ route('profile.edit', $user->id) }}" class="btn btn-edit mt-4">Edit Profile</a>
                    <a href="{{ route('favourites.index') }}" class="btn btn-edit mt-4">View My Favorite Auctions</a>
                @elseif (Auth::id() === $user->id)
                    <a href="{{ route('profile.edit', $user->id) }}" class="btn btn-edit mt-4">Edit Profile</a>
                    <a href="{{ route('favourites.index') }}" class="btn btn-edit mt-4">View My Favorite Auctions</a>
                    <a href="{{ route('balance.add') }}" class="btn btn-edit mt-4">Add Credit</a>
                    <div id="confirmationModal" class="modal-overlay" style="display: none;">
                    <div class="modal-content">
                        <div class="modal-header">
                            Confirm Deletion
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete your profile? This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer">
                            <button id="confirmDelete" class="btn btn-danger">Delete Profile</button>
                            <button id="cancelDelete" class="btn btn-secondary">Cancel</button>
                        </div>
                    </div>
                </div>

                <!-- Formulário de exclusão -->
                <form id="deleteForm" action="{{ route('profile.destroy', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger mt-4" id="deleteButton">
                        Delete Profile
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
                        <div id="confirmationModal" class="modal-overlay" style="display: none;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    Confirm Deletion
                                </div>
                                <div class="modal-body">
                                    <p>As an admin, are you sure you want to delete this user? This action cannot be undone.</p>
                                </div>
                                <div class="modal-footer">
                                    <button id="confirmDelete" class="btn btn-danger">DELETE USER(Admin)</button>
                                    <button id="cancelDelete" class="btn btn-secondary">Cancel</button>
                                </div>
                            </div>
                        </div>

                        <!-- Formulário de exclusão -->
                        <form id="deleteForm" action="{{ route('user.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger" id="deleteButton">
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

        @if (Auth::check() && Auth::id() !== $user->id && !Auth::user()->isAdmin())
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
                                        <span class="reviewer-name">By: Anonymous</span>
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
@endsection
