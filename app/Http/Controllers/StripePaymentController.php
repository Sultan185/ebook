<?php
      
namespace App\Http\Controllers;

use App\Models\UserOrder;
use Illuminate\Http\Request;
// use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Exception\CardException;
class StripePaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe(): View
    {
        $total_price = UserOrder::where("user_id", auth()->user()->id)->get();
        dd($total_price);
        return view('stripe');
    }
      
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
  

public function stripePost(Request $request): RedirectResponse
{
    // Set your secret key. Remember to switch to your live secret key in production.
    // See your keys here: https://dashboard.stripe.com/apikeys
    Stripe::setApiKey(env('STRIPE_SECRET'));
    
    try {
        // Create the charge on Stripe's servers - this will charge the user's card
        Charge::create([
            "amount" => 10 * 100, // amount in cents
            "currency" => "usd",
            "source" => $request->stripeToken,
            "description" => "Test payment from itsolutionstuff.com."
        ]);

        return back()->with('success', 'Payment successful!');

    } catch (CardException $e) {
        // The card has been declined
        return back()->withErrors(['error' => $e->getMessage()]);
    } catch (\Exception $e) {
        // Catch any other errors
        return back()->withErrors(['error' => 'Something went wrong. Please try again later.']);
    }
}

}