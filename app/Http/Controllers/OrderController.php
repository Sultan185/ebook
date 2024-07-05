<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Rating;

use App\Models\UserOrder;
use App\Models\UserOrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index() {
        $user_id = auth()->user()->id;
    
        // Fetch orders and related book IDs
        $orders = Cart::where("user_id", $user_id)->pluck('book_id');
    
        // Fetch books based on the retrieved book IDs
        $books = Book::whereIn('id', $orders)->get();

        // Loop through each book to add additional details
        foreach ($books as $book) {
            // Calculate average rating
            $rating = Rating::where(['rateable_id' => $book->id, 'status' => 'approved'])
                        ->pluck('rating')
                        ->avg();
    
            // Count approved comments
            $commentCount = $book->ratings()
                                ->where('status', 'approved')
                                ->whereNotNull('comment')
                                ->count();
    
            // Fetch PDF image
            $image = $book->images()
                        ->where('type', 'pdf')
                        ->first();
    
            // Calculate size of the image file
            if ($image) {
                $src = $image->src;
                $extension = pathinfo($src, PATHINFO_EXTENSION);
                $sizeInBytes = filesize(storage_path('app/public/' . $src));
                $sizeInKB = $sizeInBytes / 1024;
                $sizeInMB = $sizeInKB / 1024;
                $size = number_format($sizeInMB, 3);
            } else {
                $size = 'N/A'; // Handle case where no image is found
            }
    
            // Assign calculated values back to the book object
            $book->rating = $rating;
            $book->commentCount = $commentCount;
            $book->imageSize = $size;
        }
    // dd($books);
        // Pass books to the view for rendering
        return view("orders.cart", compact("books"));
    }

    public function delete_from_cart($id){
        $check = Cart::find($id);
        if($check){
            $book = Cart::find($id)->delete();
            return redirect()
            ->back()
            ->with('success', 'Book deteted successfully!');
        }else{
            return redirect()
                ->back()
                ->with('error', 'Book not exist..!');
        }
    }
    public function show(){
        return view('orders.checkout');

    }
    public function checkout(Request $request) {
        $user_id = auth()->user()->id;
        $orders = Cart::where("user_id", $user_id)->pluck('book_id');
        $books = Book::whereIn('id', $orders)->get();
        $total_price_order = 0;
    
        foreach ($books as $book) {
            $total_price_order += $book->cart->count * $book->price;
        }
    
        // Validate request data
        $request->validate([
            'email' => 'required|email',
            'country' => 'required',
            'state' => 'required',
        ]);
    
        // Save the user order
        $user_order = new UserOrder();
        $user_order->user_id = $user_id;
        $user_order->country = $request->country;
        $user_order->state = $request->state;
        $user_order->street = $request->street;
        $user_order->email = $request->email;
    
        // Generate a more structured order number (example: YYMMDDNNNN)
        $user_order->order_num = date('ymd') . str_pad($user_id, 4, '0', STR_PAD_LEFT);
        $user_order->payment_type = $request->payment_type;
        $user_order->order_total_price = $total_price_order; // Correct total price calculation
        $user_order->save();
    
        // Save order details
        foreach ($books as $book) {
            $user_details = new UserOrderDetail();
            $user_details->user_id = $user_id;
            $user_details->order_id = $user_order->id;
            $user_details->book_id = $book->id;
            $user_details->quantity = $book->cart->count;
            $user_details->total_price = $book->cart->count * $book->price;
            $user_details->save();
        }
      
        // dd($total_price);
        return redirect()->route('payment');

    }

    public function payment(){
        $total_price = UserOrder::where([
            "user_id" => auth()->user()->id,
            'status' => 'new'
        ])->sum('order_total_price');
        return view('orders.payment',compact('total_price'));
    }
    
    
    
}
