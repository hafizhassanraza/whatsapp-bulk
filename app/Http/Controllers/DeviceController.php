<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function __construct(protected WhatsAppService $whatsapp)
    {
    }

    public function index()
    {
        $devices = Device::latest()->get();

        foreach ($devices as $device) {
            $status = $this->whatsapp->getSessionStatus($device->session_id);

            if (isset($status['error']) && $status['error'] === 'Session not found') {
                $device->update(['status' => 'DISCONNECTED']);
            } elseif (isset($status['status'])) {
                $device->update(['status' => $status['status']]);
            }
        }

        return view('devices.index', [
            'devices' => Device::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:70',
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:255',
        ]);

        $device = Device::create([
            ...$validated,
            'session_id' => Str::slug($validated['name']) . '-' . Str::random(6),
            'status' => 'DISCONNECTED',
        ]);

        return redirect()->route('devices.scan', $device)
            ->with('success', 'WhatsApp account created. Scan QR to connect.');
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:70',
            'phone_number' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:255',
        ]);

        $device->update($validated);

        return redirect()->route('devices.index')
            ->with('success', 'WhatsApp account updated.');
    }

    public function destroy(Device $device)
    {
        $this->whatsapp->deleteSession($device->session_id);
        $device->delete();

        return redirect()->route('devices.index')
            ->with('success', 'WhatsApp account removed.');
    }

    public function scan(Device $device)
    {
        $status = $this->whatsapp->getSessionStatus($device->session_id);
        $image = null;
        $connected = false;

        if (($status['status'] ?? null) === 'AUTHENTICATED') {
            $device->update(['status' => 'AUTHENTICATED']);
            $connected = true;
        } else {
            $device->update(['status' => $status['status'] ?? 'DISCONNECTED']);

            $result = $this->whatsapp->createSession($device->session_id);

            if (($result['error'] ?? null) === 'Session already exists') {
                $this->whatsapp->deleteSession($device->session_id);
                sleep(1);

                $newSessionId = $device->session_id . rand(10, 99);
                $device->update(['session_id' => $newSessionId]);
                $result = $this->whatsapp->createSession($newSessionId);
            }

            $image = $result['qr'] ?? null;
        }

        return view('devices.scan', compact('device', 'image', 'connected'));
    }

    public function disconnect(Device $device)
    {
        $result = $this->whatsapp->deleteSession($device->session_id);
        $device->update(['status' => 'DISCONNECTED']);

        return redirect()->route('devices.index')
            ->with('success', $result['message'] ?? 'WhatsApp account disconnected.');
    }
}
