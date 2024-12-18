<!-- Manage Categories Section -->
@if ($filter === 'all' || $filter === 'categories')
    <h2>Manage Categories</h2>
      <!-- Add Category Form -->
      <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="category">Category Name:</label>
            <input type="text" name="category" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="description_">Description:</label>
            <textarea name="description_" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>

    <table class="table mt-4">
        <thead>
            <tr>
                <th>#</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->category }}</td>
                    <td>{{ $category->description_ }}</td>
                    <td>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Manage Users Section -->
@if ($filter === 'all' || $filter === 'users')
    <h2>Manage Users</h2>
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
            @foreach ($users as $user)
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
                                $filledStars = floor($user->average_review);
                                $emptyStars = 5 - $filledStars;
                            @endphp

                            <span class="rating-stars">
                                {{ str_repeat('★', $filledStars) }}
                                {{ str_repeat('☆', $emptyStars) }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('profile.show', ['id' => $user->id]) }}" class="btn btn-edit">View Profile</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Manage Auctions Section -->
@if ($filter === 'all' || $filter === 'auctions')
    <h2>Manage Auctions</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($auctions as $auction)
                <tr>
                    <td>{{ $auction->id }}</td>
                    <td>{{ $auction->title }}</td>
                    <td>{{ $auction->status_ }}</td>
                    <td>
                        <a href="{{ route('auction.show', $auction->id) }}" class="btn btn-edit btn-sm">View</a>
                        <a href="{{ route('auction.edit', $auction->id) }}" class="btn btn-edit btn-sm">Edit</a>
                        <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Manage Reports Section -->
@if ($filter === 'all' || $filter === 'reports')
    <h2>Manage Reports</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Reported Auction</th>
                <th>Reported By</th>
                <th>Type</th>
                <th>Description</th>
                <th>View Auction</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reports as $report)
                <tr>
                    <td>{{ $report->id }}</td>
                    <td>{{ $report->auction->title ?? 'Unknown Auction' }}</td>
                    <td>{{ $report->user->name ?? 'Anonymous' }}</td>
                    <td>{{ $report->type_ }}</td>
                    <td>{{ $report->description_ }}</td>
                    <td>
                        <a href="{{ route('auction.show', ['id' => $report->auction->id]) }}" class="btn btn-edit">Go to Auction</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif