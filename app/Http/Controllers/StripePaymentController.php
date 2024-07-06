<?php
      
namespace App\Http\Controllers;

// use App\Models\UserOrder;
// use Illuminate\Http\Request;
// // use Illuminate\Http\Request;
// use Illuminate\Http\RedirectResponse;
// use Stripe\Stripe;
// use Stripe\Charge;

use App\Models\Book;
use Stripe\Exception\CardException;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Stripe\Charge;
// use Stripe\Exception\CardException;
use Stripe\Stripe;
use App\Models\UserOrder; 
use App\Models\Payment;
use App\Models\UserOrderDetail;

class StripePaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe()
{
    // Retrieve the user's new order
    $user_order = UserOrder::where(['user_id' => auth()->user()->id, 'status' => 'new'])->first();
    
    // Retrieve all order details for the order
    $order_details = UserOrderDetail::where('order_id', $user_order->id)->get();
    
    // Gather the names of all books in the order
    $book_names = [];
    foreach ($order_details as $order_detail) {
        $book = Book::find($order_detail->book_id);
        if ($book) {
            $book_names[] = $book->title;
        }
    }
    
    // Format the book names as a single string
    $book_names_string = implode(", ", $book_names);
    
    // Initialize Stripe client
    $stripe = new \Stripe\StripeClient(config('stripe.stripe_sk'));
    
    // Create the checkout session
    $response = $stripe->checkout->sessions->create([
        'line_items' => [
            [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $book_names_string,
                    ],
                    'unit_amount' => $user_order->order_total_price * 100,
                ],
                'quantity' => 9,
            ],
        ],
        'mode' => 'payment',
        'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => route('cancel'),
    ]);
    
    // Redirect the user based on the response from Stripe
    if (isset($response->id) && $response->id != '') {
        session()->put('product_name', $book_names_string);
        session()->put('quantity', count($book_names));
        session()->put('price', $user_order->order_total_price);
        return redirect($response->url);
    } else {
        return redirect()->route('cancel');
    }
}

    public function success(Request $request)
    {
        if(isset($request->session_id)) {

            $stripe = new \Stripe\StripeClient(config('stripe.stripe_sk'));
            $response = $stripe->checkout->sessions->retrieve($request->session_id);
            //dd($response);

            $payment = new Payment();
            $payment->payment_id = $response->id;
            $payment->product_name = session()->get('product_name');
            $payment->quantity = session()->get('quantity');
            $payment->amount = session()->get('price');
            $payment->currency = $response->currency;
            $payment->customer_name = $response->customer_details->name;
            $payment->customer_email = $response->customer_details->email;
            $payment->payment_status = $response->status;
            $payment->payment_method = "Stripe";
            $payment->save();

            return redirect('/')
        ->with('successpayment', 'Payment successfully completed!');
            session()->forget('product_name');
            session()->forget('quantity');
            session()->forget('price');

        } else {
            return redirect()->route('cancel');
        }
    }

    public function cancel()
    {
        return "Payment is canceled.";
    }
    // public function success()
    // {
    //     return "Payment is not canceled.";
    // }
     
}