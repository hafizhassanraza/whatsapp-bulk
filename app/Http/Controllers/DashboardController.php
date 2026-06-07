<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Device;
use App\Models\WaMessage;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalContacts' => Contact::count(),
            'totalDevices' => Device::count(),
            'connectedDevices' => Device::where('status', 'AUTHENTICATED')->count(),
            'totalMessages' => WaMessage::count(),
            'recentMessages' => WaMessage::with(['device', 'contact'])
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }
}
