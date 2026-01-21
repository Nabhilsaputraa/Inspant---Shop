<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index(): RedirectResponse
    {
        // Redirect berdasarkan role user
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Untuk user biasa, redirect ke store
        return redirect()->route('store.index');
    }
}