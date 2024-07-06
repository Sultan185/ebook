@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-body text-center">
            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
            <h1 class="mt-3">Payment Cancelled!</h1>
            <p class="lead">Your payment was not successful. Please try again.</p>
            <a href="{{ route('books') }}" class="btn btn-primary mt-3">Continue Shopping</a>
            {{-- <a href="{{ route('order.history') }}" class="btn btn-secondary mt-3">View Order History</a> --}}
        </div>
    </div>
</div>
@endsection
