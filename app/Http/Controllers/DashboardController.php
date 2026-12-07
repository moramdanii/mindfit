<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect to appropriate dashboard based on authentication status and role
     */
    public function index()
    {
        // Jika user sudah login
        if (Auth::check()) {
            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        // If not authenticated, redirect to home page
        return redirect()->route('home');
    }
}
