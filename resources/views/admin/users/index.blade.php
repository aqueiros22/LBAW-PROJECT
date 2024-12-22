@extends('layouts.app')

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