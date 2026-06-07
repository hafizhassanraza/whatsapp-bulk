<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Device;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts.index', [
            'contacts' => Contact::with('device')->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('contacts.create', [
            'devices' => Device::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'notes' => 'nullable|string|max:500',
            'device_id' => 'nullable|exists:devices,id',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.index')
            ->with('success', 'Contact saved successfully.');
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', [
            'contact' => $contact,
            'devices' => Device::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'notes' => 'nullable|string|max:500',
            'device_id' => 'nullable|exists:devices,id',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.index')
            ->with('success', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted.');
    }
}
