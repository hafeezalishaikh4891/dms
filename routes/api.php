<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Login validation endpoints
Route::post('/auth/check-email', function (Request $request) {
    $email = $request->input('email');
    
    if (!$email) {
        return response()->json(['exists' => false, 'message' => 'Email required']);
    }
    
    $user = User::where('email', $email)->first();
    
    if ($user) {
        return response()->json([
            'exists' => true,
            'message' => 'Email found in system',
            'user_name' => $user->name
        ]);
    }
    
    return response()->json([
        'exists' => false,
        'message' => 'Email not found in system'
    ]);
});

Route::post('/auth/check-password', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');
    
    if (!$email || !$password) {
        return response()->json(['valid' => false, 'message' => 'Email and password required']);
    }
    
    $user = User::where('email', $email)->first();
    
    if ($user && Hash::check($password, $user->password)) {
        return response()->json([
            'valid' => true,
            'message' => 'Password is correct'
        ]);
    }
    
    return response()->json([
        'valid' => false,
        'message' => 'Password is incorrect'
    ]);
});
