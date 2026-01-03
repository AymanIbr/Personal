<?php

namespace App\Http\Controllers;

use App\Mail\ContactUs;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Language;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{
    public function index()
    {
        return view('front.index');
    }
    public function resume()
    {
        $experiences = Experience::latest()->get();
        $educations = Education::latest()->get();
        $languages = Language::latest()->get();
        $skills = Skill::latest()->get();
        return view('front.resume', compact('experiences', 'educations', 'languages', 'skills'));
    }
    public function projects()
    {
        $projects = Project::latest()->get();
        return view('front.projects', compact('projects'));
    }
    public function contact()
    {
        return view('front.contact');
    }

    public function contact_mail(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email:rfc,dns|max:150',
            'phone' => 'required|string|min:7|max:20',
            'message' => 'nullable|string|min:10|max:1000',
        ]);

        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        // Mail::to('admin@gmail.com')->send(new ContactUs($request->except('_token')));
        Mail::to('admin@gmail.com')->queue(new ContactUs([
            'name' => $request->name ?? '',
            'email' => $request->email ?? '',
            'phone' => $request->phone ?? '',
            'message' => $request->message ?? '',
        ]));

        flash()->success('Your message was sent successfully!');
        return redirect()->back();
    }
}

// php artisan make:mail
