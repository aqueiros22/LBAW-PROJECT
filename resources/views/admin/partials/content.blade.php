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

                    <td>
                        <span class="tooltip" title="{{ $category->description_ }}">
                            {{ strlen($category->description_) > 65 ? substr($category->description_, 0, 65) . '...' : $category->description_ }}
                        </span>
                    </td>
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
                    <td>
                        <span class="tooltip" title="{{ $user->name }}">
                            {{ strlen($user->name) > 10 ? substr($user->name, 0, 10) . '...' : $user->name }}
                        </span>
                    </td>
                    <td>
                        <span class="tooltip" title="{{ $user->email }}">
                            {{ strlen($user->email) > 22 ? substr($user->email, 0, 22) . '...' : $user->email }}
                        </span>
                    </td>
                    <td>
                        <span class="tooltip" title="${{ number_format($user->balance, 2) }}">
                            {{ strlen(number_format($user->balance, 2)) > 10 ? substr(number_format($user->balance, 2), 0, 10) . '...' : number_format($user->balance, 2) }}
                        </span>
                    </td>
                    <td>
                        @if($user->is_blocked)
                            <span class="text-danger">Blocked</span>
                        @else
                            <span class="text-success">Active</span>
                        @endif
                    </td>
                    <td>
                        @if ($user->reviewsReceived->isEmpty())
                            <span>No reviews</span>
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
                        <div class="auctions-actions">
                            <a href="{{ route('auction.show', $auction->id) }}" class="btn btn-edit btn-sm">View</a>
                            <a href="{{ route('auction.edit', $auction->id) }}" class="btn btn-edit btn-sm">Edit</a>
                            <form action="{{ route('auction.destroy', $auction->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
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
                    <td>
                    <span class="tooltip" title="{{ $report->auction->title ?? 'Unknown Auction' }}">
                        {{ Str::limit($report->auction->title ?? 'Unknown Auction', 10) }}
                    </span>
                </td>
                <td>
                    <span class="tooltip" title="{{ $report->user->name ?? 'Anonymous' }}">
                        {{ Str::limit($report->user->name ?? 'Anonymous', 10) }}
                    </span>
                </td>
                <td>
                    <span class="tooltip" title="{{ $report->type_ }}">
                        {{ Str::limit($report->type_, 25) }}
                    </span>
                </td>
                <td>
                    <span class="tooltip" title="{{ $report->description_ }}">
                        {{ Str::limit($report->description_, 20) }}
                    </span>
                </td>
                    <td>
                        <a href="{{ route('auction.show', ['id' => $report->auction->id]) }}" class="btn btn-edit">Go to Auction</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

