<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Psy\TabCompletion\Matcher\FunctionsMatcher;

class UserProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $savedBooksCount = $user->booksWhoSaved()->count();

        $ratedBooksCount = Book::whereHas('ratings', function ($query) use ($user) {
            $query->where('rateable_type', 'App\Models\Book')->where('user_id', auth()->user()->id);;
        })->count();


        return view("user.profile", compact('savedBooksCount', 'ratedBooksCount'));
    }

public function show()
{
    $user = auth()->user();


    $books= $user->ratings->where('rateable_type', 'App\Models\Book');

    return view("user.reviews", compact('books'));
}



    public function setting()
    {
        $user = Auth()->user();
        return view("user.setting", compact("user"));
    }
    public function update(User $user, Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required',
            'email' => 'required |email|max:255',
            'password' => 'required|confirmed'
        ]);
        $user->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
        ]);
        if ($request->hasFile('avatar')) {
            // Get the old avatar image
            $oldAvatar = $user->images()->where('type', 'avatar')->first();

            if ($oldAvatar) {
                // Delete the old avatar image from storage
                $oldAvatarPath = public_path('images/' . $oldAvatar->src);
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }

            $imageName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('images'), $imageName);

            // Update the user's avatar in the database
            $user->images()->updateOrCreate(
                ['type' => 'avatar'],
                ['src' => $imageName]
            );
        }

        return back()->with(['success', 'profile updated successfully']);
    }
    public function CreayeImage(User $user, Request $request)
    {
        $originalName = time() . '_' . $request->file('image')->getClientOriginalName();
        $imagePath = $request->file('image')->storeAs('Users/', $originalName, 'public');
        $user->image()->create([
            'src' => $imagePath,
            'type' => 'user_image',
        ]);
    }
    public function changePassword($id , Request $request ){
        $user = User::find($id);
        $oldPassword =$request->input('password');
    if(Hash::check($oldPassword, $user->password)){
        return view('user.changePassword');
    }else{
        return back()->withErrors(['error', 'Old password does not match']);
    }
    }


    public function updatePassword(Request $request)
{
    $request->validate([
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);
    $user = auth()->user();
    $user->update([
        'password' => Hash::make($request->password),
    ]);
    return redirect()->route('profile')->with('success', 'Password updated successfully');
}
}
