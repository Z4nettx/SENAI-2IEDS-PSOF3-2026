<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class UserController extends Controller
{   
    public function create() {
        return view('register_user');
    }
    public function store(Request $request) { // como se fosse "REQUEST_METHOD"
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        User::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return redirect('/users');
    }
    public function index() {
    $users = User::all(); // = SELECT * FROM users
    return view('users', ['users' => $users]);
    }
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::updateOrCreate(
            ['email' => $googleUser->email],
            [
                'name'     => $googleUser->name,
                'password' => Hash::make(str()->random(24)),
            ]
        );

        auth()->login($user);

        return redirect('/users');
    }
}
