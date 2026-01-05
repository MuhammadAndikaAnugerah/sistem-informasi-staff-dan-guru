<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::get('/test-login', function () {
    // Test akun yang ada
    $users = User::all();
    
    return view('test-login', ['users' => $users]);
});

Route::post('/test-login-attempt', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();
    
    if (!$user) {
        return back()->with('error', 'User tidak ditemukan dengan email: ' . $request->email);
    }

    if (Hash::check($request->password, $user->password)) {
        return back()->with('success', 'Password benar! User: ' . $user->name . ' (' . $user->role . ')');
    } else {
        return back()->with('error', 'Password salah untuk user: ' . $user->email);
    }
});
