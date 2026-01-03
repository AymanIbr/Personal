<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    // message
    public function messages()
    {
        $messages = Message::latest()->paginate(10);
        return view('dashboard.messages.index', compact('messages'));
    }

    public function showMessage(Message $message)
    {
        return view('dashboard.messages.show', compact('message'));
    }

    public function deleteMessage(Message $message)
    {
        $message->delete();
        flash()->warning('Message deleted successfully!');
        return redirect()->route('messages');
    }

    // settings

    public function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('dashboard.settings', compact('settings'));
    }

    public function settings_save(Request $request)
    {
        $data = $request->except('_token', '_method', 'site_logo');
        if ($request->hasFile('site_logo')) {
            $data['site_logo'] = $request->file('site_logo')->store('uploads', 'custom');
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate([
                'key' => $key
            ], [
                'value' => $value
            ]);
        }

        Artisan::call('cache:clear');
        flash()->success('Setting saved successfully!');
        return redirect()->route('settings');
    }
}
