@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Main Header -->
    <h1 class="mb-4">Admin Panel</h1>

    <!-- Filter Section -->
    <div class="mb-4">
        <form id="filter-form" class="form-inline">
            <div class="form-group mr-2">
                <label for="filter" class="mr-2">Filter by:</label>
                <select name="filter" id="filter" class="form-control">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All</option>
                    <option value="categories" {{ request('filter') == 'categories' ? 'selected' : '' }}>Categories</option>
                    <option value="users" {{ request('filter') == 'users' ? 'selected' : '' }}>Users</option>
                    <option value="auctions" {{ request('filter') == 'auctions' ? 'selected' : '' }}>Auctions</option>
                    <option value="reports" {{ request('filter') == 'reports' ? 'selected' : '' }}>Reports</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Content Section -->
    <div id="content-section">
    
    </div>
</div>
@endsection