@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Admin Panel</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Balance</th>
                    <th>Status</th> 
                    <th>Reviews</th>
                    <th>Profile</th> 
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>${{ number_format($user->balance, 2) }}</td>
                        <td>
                            @if($user->is_blocked)
                                <span class="text-danger">Blocked</span> 
                            @else
                                <span class="text-success">Active</span> 
                            @endif
                        </td>
                        <td>
                        @if ($user->reviewsReceived->isEmpty())
                                <span>No reviews yet.</span>
                            @else
                                @php
                                    $filledStars = floor($user->average_review);  // Full stars
                                    $emptyStars = 5 - $filledStars; // Empty stars
                                @endphp

                                <span class="rating-stars">
                                    {{ str_repeat('★', $filledStars) }}  
                                    {{ str_repeat('☆', $emptyStars) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('profile.show', ['id' => $user->id]) }}" class="button">View Profile</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
