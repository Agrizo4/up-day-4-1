<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function registerPost(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create($data);
        Auth::login($user);

        $request->session()->regenerate();
        return redirect()->route('home');

    }
}
