@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        @if (session('success'))
            <div class="alert alert-info" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="bg-white p-5 rounded border shadow-lg">
                        <h4 class="font-weight-bold text-primary text-center mb-4">@lang('Checkout')</h4>

                        <!-- Email and Phone -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">@lang('Email')</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="@lang('Enter your email')" required>
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">@lang('Phone')</label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                        placeholder="@lang('Enter your phone number')">
                                    @error('phone')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Postal Code and Street -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="postal_code">@lang('Postal Code')</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code"
                                        placeholder="@lang('Enter your postal code')" required>
                                    @error('postal_code')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="street">@lang('Street')</label>
                                    <input type="text" class="form-control" id="street" name="street"
                                        placeholder="@lang('Enter your street address')">
                                    @error('street')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="form-group">
                            <label for="notes">@lang('Order Notes (Optional)')</label>
                            <textarea class="form-control" id="notes" rows="4" name="notes" placeholder="@lang('Any additional notes')"></textarea>
                            @error('notes')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country and State -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="country">@lang('Country')</label>
                                    <input type="text" class="form-control" id="country" name="country"
                                        placeholder="@lang('Enter your country')" required>
                                    @error('country')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="state">@lang('State')</label>
                                    <input type="text" class="form-control" id="state" name="state"
                                        placeholder="@lang('Enter your state')" required>
                                    @error('state')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Payment Type -->
                        <div class="form-group">
                            <label for="payment_type">@lang('Payment Type')</label>
                            <select class="form-control" id="payment_type" name="payment_type" required>
                                <option value="">@lang('Select payment type')</option>
                                <option value="cash_on_delivery">@lang('cash on delivery')</option>
                                <option value="online_payment">@lang('online payment')</option>
                            </select>
                            @error('payment_type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" style="color: black;" class="btn btn-primary
                            btn-block">@lang('Submit')</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
