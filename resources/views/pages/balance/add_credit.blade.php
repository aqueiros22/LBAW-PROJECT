@extends('layouts.app')

@section('title', 'Add Credit')

@section('content')
    <div class="container">
        <h1 class="my-4">Add Credit</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('balance.add.post') }}">
            @csrf
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" required>
            </div>
            <div class="form-group">
                <label for="credit_card_number">Credit Card Number</label>
                <input type="text" class="form-control" id="credit_card_number" name="credit_card_number" value="{{ old('credit_card_number') }}" required>
            </div>
            <div class="form-group">
                <label for="expiry_date">Expiry Date/label>
                <input type="month" class="form-control" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" placeholder="MM/YY" required>
            </div>
            <div class="form-group">
                <label for="cvv">CVV</label>
                <input type="text" class="form-control" id="cvv" name="cvv" value="{{ old('cvv') }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Credit</button>
        </form>
    </div>
@endsection