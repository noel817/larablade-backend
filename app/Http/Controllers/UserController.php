<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua user dari database
        $users = User::all();

        // Kirim data ke view 'users.index'
        return view('users.index', compact('users'));
    }
}
