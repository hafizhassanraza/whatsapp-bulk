@extends('layouts.app')

@section('title', 'Send Message')

@section('content')
<div class="max-w-3xl">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Send WhatsApp Message</h1>

    @if($devices->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
            No connected WhatsApp accounts. <a href="{{ route('devices.index') }}" class="underline font-medium">Connect an account first</a>
        </div>
    @endif

    @if($contacts->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
            No contacts saved. <a href="{{ route('contacts.create') }}" class="underline font-medium">Add contacts first</a>
        </div>
    @endif

    <form action="{{ route('messages.store') }}" method="POST" class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf

        <div>
            <label for="device_id" class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Account *</label>
            <select name="device_id" id="device_id" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Select connected account</option>
                @foreach($devices as $device)
                    <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>
                        {{ $device->name }} ({{ $device->session_id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
            <textarea name="message" id="message" rows="5" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                placeholder="Type your message here...">{{ old('message') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Select Contacts *</label>
            <div class="border border-gray-300 rounded-lg max-h-64 overflow-y-auto p-4 space-y-2">
                <label class="flex items-center space-x-2 pb-2 border-b border-gray-200 mb-2">
                    <input type="checkbox" id="select-all" class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span class="font-medium text-sm">Select All</span>
                </label>
                @foreach($contacts as $contact)
                    <label class="flex items-center space-x-2 hover:bg-gray-50 p-1 rounded">
                        <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}"
                            class="contact-checkbox rounded text-emerald-600 focus:ring-emerald-500"
                            {{ is_array(old('contact_ids')) && in_array($contact->id, old('contact_ids')) ? 'checked' : '' }}>
                        <span class="text-sm">
                            <strong>{{ $contact->name }}</strong> — {{ $contact->phone_number }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition"
                {{ $devices->isEmpty() || $contacts->isEmpty() ? 'disabled' : '' }}>
                Send to Selected Contacts
            </button>
            <a href="{{ route('messages.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    document.getElementById('select-all')?.addEventListener('change', function() {
        document.querySelectorAll('.contact-checkbox').forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection
