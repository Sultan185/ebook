<?php

namespace App\Http\Controllers\API\Version1\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\LoginUserRequest;
use App\Http\Requests\Auth\StoreUserRequest;
use App\Traits\HttpResponse;
class AuthApiController extends Controller
{
    use HttpResponse;
    public function register(StoreUserRequest $request)
    {
        $request->validated($request->all());
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
         if ($user) {
            return $this->success(' User registered successfully!! ', 200, [
               'user' => $user,
            'token' => $user->createToken("Api Token Of" . $user->name)->plainTextToken,
       
            ]);
        } else {
            return $this->error('Error logging in !', 200, [
                
            ]);
        }   
    }
    public function login(LoginUserRequest $request)
    {
        $request->validated($request->all());
        if (!Auth::attempt($request->only(['email', 'password']))) {
            return $this->error('', "credentials do not match", 401);
        }
        $user = User::where("email", $request->email)->first();
        if ($user) {
            return $this->success('User Logged in successfully! ', 200, [
            'user' => $user,
            'token' => $user->createToken("Api Token Of" . $user->name)->plainTextToken,
       
            ]);
        } else {
            return $this->error('Error logging in !', 200, [ 
            ]);
        }
    }
    public function logout()
    {
        $logout = Auth::user()->CurrentAccessToken()->delete();
        if ($logout) {
            return $this->success(
                'Logged out successfully!',
                200,
                []
            );
        } else {
                  return $this->error(
                'Failed to Logged out!',  
                []
            );
            
        }
    }
}
