@extends('layouts.app')

@section('title', 'Add Credit')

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
        <h1 class="my-4">Add Credit</h1>
     

        <form method="POST" action="{{ route('balance.add.post') }}">
            @csrf
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" required>
            </div>
            <div class="form-group">
                <label for="credit_card_number">Credit Card Number</label>
                <input type="number" class="form-control" id="credit_card_number" name="credit_card_number" value="{{ old('credit_card_number') }}" required>
            </div>
            <div class="form-group">
                <label for="expiry_date">Expiry Date</label>
                <input type="month" class="form-control" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" placeholder="YYYY/MM" required>
            </div>
            <div class="form-group">
                <label for="cvv">CVV</label>
                <input type="number" class="form-control" id="cvv" name="cvv" value="{{ old('cvv') }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Credit</button>
        </form>
    </div>
@endsection