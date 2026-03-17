<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function experiences()
    {
        return view('dashboard.experiences');
    }

    public function education()
    {
        return view('dashboard.education');
    }

    public function skills()
    {
        return view('dashboard.skills');
    }

    public function languages()
    {
        return view('dashboard.languages');
    }

    public function projects()
    {
        return view('dashboard.projects');
    }

    public function messages()
    {
        $messages = Message::latest()->paginate(10);
        return view('dashboard.messages.index', compact('messages'));
    }
    public function messages_show(Message $messages)
    {
        return view('dashboard.messages.show', compact('messages'));
    }
    function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('dashboard.settings', compact('settings'));
    }
    function settings_save(Request $request)
    {
        $settings = $request->except('_token', '_method');

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        flash()->success('Settings updated successfully');
        return redirect()->back();
    }
}
