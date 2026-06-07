<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Device;
use App\Models\WaMessage;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(protected WhatsAppService $whatsapp)
    {
    }

    public function index()
    {
        return view('messages.index', [
            'messages' => WaMessage::with(['device', 'contact'])->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('messages.create', [
            'devices' => Device::where('status', 'AUTHENTICATED')->orderBy('name')->get(),
            'contacts' => Contact::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'message' => 'required|string|min:1|max:5000',
            'contact_ids' => 'required|array|min:1',
            'contact_ids.*' => 'exists:contacts,id',
        ]);

        $device = Device::findOrFail($validated['device_id']);
        $contacts = Contact::whereIn('id', $validated['contact_ids'])->get();
        $messageBody = ['text' => $validated['message']];
        $delay = (int) config('whatsapp.bulk_delay_ms');

        $bulkPayload = [];
        $messageRecords = [];

        foreach ($contacts as $contact) {
            $jid = $this->whatsapp->toJid($contact->phone_number);

            $bulkPayload[] = [
                'jid' => $jid,
                'type' => 'number',
                'delay' => $delay,
                'message' => $messageBody,
            ];

            $messageRecords[] = [
                'device_id' => $device->id,
                'contact_id' => $contact->id,
                'phone_number' => $contact->phone_number,
                'message' => $validated['message'],
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (count($bulkPayload) === 1) {
            $result = $this->whatsapp->sendMessage(
                $device->session_id,
                $bulkPayload[0]['jid'],
                $messageBody
            );
        } else {
            $result = $this->whatsapp->sendBulkMessages($device->session_id, $bulkPayload);
        }

        $status = $result['error'] ?? ($result['status'] ?? 'sent');

        foreach ($messageRecords as &$record) {
            $record['status'] = $status;
            $record['response'] = json_encode($result);
        }

        WaMessage::insert($messageRecords);

        return redirect()->route('messages.index')
            ->with('success', 'Message sent to ' . count($contacts) . ' contact(s).');
    }
}
