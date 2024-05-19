<?php

namespace App\Http\Controllers\Admin;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Rating;

class RatingController extends Controller
{

    public function show()
    {
        $rates = Rating::all();
        return view('admin.Rate.data-rate', compact('rates'));
    }

    public function updateStatus(Request $request, Rating $rate)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);
        $status = $request->input('status');
        $rate->status = $status;
        $rate->save();
        return redirect()->back()->with('success', 'Rating status updated successfully.');
    }
    public function destroy($id)
    {
        try {
            Rating::findOrFail($id)->forceDelete();
            return redirect()->back()->with('success', 'Rating deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete rating: ' . $e->getMessage());
        }
    }
}
