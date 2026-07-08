<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $adminUser = env('ADMIN_USERNAME', 'admin');
        $adminPass = env('ADMIN_PASSWORD', 'admin123');

        if ($data['username'] !== $adminUser || $data['password'] !== $adminPass) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = hash('sha256', $adminUser . ':' . $adminPass . ':' . ($adminPass));

        return response()->json(['token' => $token]);
    }
}
