<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function index() {
        $profiles = session('profiles', []);
        return view('profiles', compact('profiles'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string',
            'age' => 'required|numeric',
            'program' => 'required|string',
            'email' => 'required|email',
            'gender' => 'required',
            'hobbies' => 'required|array|min:5',
            'bio' => 'required|string',
        ]);

        // $request->session()->push('profiles', $data);
        Session::push('profiles', $data);

        return back()->with('success', 'Profile added successfully!');
    }

    public function clear() {
        session()->forget('profiles');
        return back()->with('success', 'All profiles cleared.');
    }
}