@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 mt-2">Manage contacts and send WhatsApp messages in bulk</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-500">Total Contacts</div>
        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalContacts }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-500">WhatsApp Accounts</div>
        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalDevices }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-500">Connected</div>
        <div class="text-3xl font-bold text-emerald-600 mt-2">{{ $connectedDevices }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-500">Messages Sent</div>
        <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalMessages }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <a href="{{ route('devices.create') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition border-l-4 border-emerald-500">
        <h3 class="font-semibold text-lg">Add WhatsApp Account</h3>
        <p class="text-gray-600 text-sm mt-2">Register a new account and scan QR code</p>
    </a>
    <a href="{{ route('contacts.create') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition border-l-4 border-blue-500">
        <h3 class="font-semibold text-lg">Add Contact</h3>
        <p class="text-gray-600 text-sm mt-2">Save contacts for bulk messaging</p>
    </a>
    <a href="{{ route('messages.create') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition border-l-4 border-purple-500">
        <h3 class="font-semibold text-lg">Send Message</h3>
        <p class="text-gray-600 text-sm mt-2">Send WhatsApp message to selected contacts</p>
    </a>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold">Recent Messages</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentMessages as $message)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $message->contact?->name ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $message->phone_number }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $message->device?->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full {{ $message->status === 'sent' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $message->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No messages sent yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
