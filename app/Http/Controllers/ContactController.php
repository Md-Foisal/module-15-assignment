<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Handle File Upload (Task-4)
        $filePath = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('uploads', 'public');
            $filePath = Storage::url($path);
        }

        // Save submitted data to Session (Task-3)
        Session::put('submitted_data', [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'message' => $request->input('message'),
            'file_path' => $filePath,
        ]);

        // Set a cookie (Task-4)
        Cookie::queue('file_uploaded', 'true', 60);

        // Set a success message using Session (Task-3)
        Session::flash('success_message', 'আপনার ফর্ম সফলভাবে জমা হয়েছে!');

        // Redirect to confirmation page (Task-3)
        return redirect()->route('contact.confirmation');
    }

    public function showConfirmation()
    {
        $submittedData = Session::get('submitted_data');
        $successMessage = Session::get('success_message');
        
        return view('confirmation', [
            'data' => $submittedData,
            'message' => $successMessage
        ]);
    }
}