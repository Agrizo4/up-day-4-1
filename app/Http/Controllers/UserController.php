<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Application;
use App\Models\Review;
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

    public function loginPost(LoginRequest $request)
    {
        $data = $request->validated();

        if(Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with(['success' => 'Успешный вход']);
        }
        return back();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function profileView()
    {
        $applications = Application::all()->where('user_id', Auth::id());
        $reviews = Review::all();
        return view('user.profile', compact('applications', 'reviews'));
    }

    public function reviewStore(Request $request)
    {
        $data = $request->validate([
            'text' => 'required',
            'application_id' => 'required',
        ]);

        Review::updateOrCreate([], $data);

        return back();

    }
}
