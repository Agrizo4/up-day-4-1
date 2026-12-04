<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{

    public function courseView()
    {
        $courses = Course::all();

        return view('course.courses', compact('courses'));
    }
    public function coursePost(Request $request)
    {
        $data = $request->validate([
            'payments' => 'required',
            'date' => 'required',
            'course_id' => 'required',
        ]);

        $data['user_id'] = Auth::id();

       if(Application::create($data)){
           return redirect()->route('profile');
       }

        return redirect()->back();

    }
}
