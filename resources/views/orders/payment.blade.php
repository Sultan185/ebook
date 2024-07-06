@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .credit-card-box {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 3px 0 rgba(0,0,0,0.10);
        padding: 20px;
    }
    .panel-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }
    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }
    .alert {
        margin-top: 20px;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="credit-card-box">
                <div class="panel-title text-center">Payment Details</div>
                <div class="panel-body">
                    @if (Session::has('success'))
                        <div class="alert alert-success text-center">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <p>{{ Session::get('success') }}</p>
                        </div>
                    @endif
                    @if (Session::has('error'))
                        <div class="alert alert-danger text-center">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <p>{{ Session::get('error') }}</p>
                        </div>
                    @endif

                    <form 
                        role="form" 
                        action="{{ route('stripe.post') }}" 
                        method="post" 
                        class="require-validation"
                        data-cc-on-file="false"
                        data-stripe-publishable-key="{{ env('STRIPE_KEY') }}"
                        id="payment-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name on Card</label>
                            <input class="form-control required" type="text" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Card Number</label>
                            <input class="form-control card-number required" type="text" autocomplete="off" required>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">CVC</label>
                                <input class="form-control card-cvc required" type="text" placeholder="ex. 311" autocomplete="off" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Expiration Month</label>
                                <input class="form-control card-expiry-month required" type="text" placeholder="MM" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Expiration Year</label>
                                <input class="form-control card-expiry-year required" type="text" placeholder="YYYY" required>
                            </div>
                        </div>
                        @if ($errors->any())
                            <div class="mb-3">
                                <div class="alert alert-danger">Please correct the errors and try again.</div>
                            </div>
                        @endif
                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg" type="submit">Pay Now ({{ @$total_price }})</button>
                        </div>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</div>

<!-- Bootstrap JS and Stripe JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>

<script type="text/javascript">
$(function() {
    var $form = $(".require-validation");
     
    $('form.require-validation').on('submit', function(e) {
        var $inputs = $form.find('.required').find('input[type=text]'),
            $errorMessage = $form.find('div.error'),
            valid = true;

        $errorMessage.addClass('hide');
        $('.has-error').removeClass('has-error');
        
        $inputs.each(function(i, el) {
            var $input = $(el);
            if ($input.val() === '') {
                $input.parent().addClass('has-error');
                $errorMessage.removeClass('hide');
                valid = false;
            }
        });

        if (!valid) {
            e.preventDefault();
        } else if (!$form.data('cc-on-file')) {
            e.preventDefault();
            Stripe.setPublishableKey($form.data('STRIPE_KEY'));
            Stripe.createToken({
                number: $('.card-number').val(),
                cvc: $('.card-cvc').val(),
                exp_month: $('.card-expiry-month').val(),
                exp_year: $('.card-expiry-year').val()
            }, stripeResponseHandler);
        }
    });

    function stripeResponseHandler(status, response) {
        if (response.error) {
            $('.error').removeClass('hide').find('.alert').text(response.error.message);
        } else {
            var token = response['id'];
            $form.find('input[type=text]').val('');
            $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
            $form.get(0).submit();
        }
    }
});
</script>
@endsection
