<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AppController extends Controller
{
    /**
     * Tampilkan halaman utama aplikasi BARDIR.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $currentUser = $user ? [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'barber_id' => $user->barber_id,
        ] : null;

        return view('index', compact('currentUser'));
    }
}
