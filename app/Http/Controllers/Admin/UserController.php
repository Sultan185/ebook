<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;

class UserController extends Controller
{
    public function index(){
        $users=User::all();
        return view('admin.user.show_user',compact('users'));
    }
    public function edit($id)
    {
        $user=User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update (Request $request,$id)
    {
        $user = User::find($id);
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
            $oldAvatar = $user->images()->where('type', 'avatar')->first();

            if ($oldAvatar) {
                $oldAvatarPath = public_path('admin/images/' . $oldAvatar->src);
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
            $imageName = time() . '.' . $request->avatar->extension()->getClientOriginalName();
            $request->avatar->move(public_path('images'), $imageName);
            $user->images()->updateOrCreate(
                ['type' => 'userAvatar  '],
                ['src' => $imageName]
            );
        }

        return back()->with(['success', 'profile updated successfully']);
    }

    public function destroy($id){
        $user=User::find($id);
        $user->delete();
        return redirect()->back()->with('success', 'User Delete successfully.');

    }
}
