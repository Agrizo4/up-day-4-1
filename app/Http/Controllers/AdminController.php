<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminView()
    {
        $applications = Application::all();

        return view('admin.admin', compact('applications'));
    }

    public function changeStatus(Request $request)
    {
        $data = $request->validate([
            'application_id' => 'required',
            'status' => 'required',
        ]);

        $application = Application::findOrFail($data['application_id']);
        $application->status = $data['status'];
        $application->save();

        return back()->with('success', 'Успешное изменение');
    }
}
