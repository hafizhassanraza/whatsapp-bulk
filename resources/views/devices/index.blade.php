@extends('layouts.app')

@section('title', 'WhatsApp Accounts')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">WhatsApp Accounts</h1>
        <p class="text-gray-600 mt-2">Manage scanned WhatsApp accounts</p>
    </div>
    <a href="{{ route('devices.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
        Add Account
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Session ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($devices as $device)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $device->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $device->session_id }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $device->phone_number ?? '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($device->status === 'AUTHENTICATED')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Connected</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">{{ $device->status }}</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                    @if($device->status !== 'AUTHENTICATED')
                        <a href="{{ route('devices.scan', $device) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Scan QR</a>
                    @else
                        <a href="{{ route('devices.disconnect', $device) }}" class="text-red-600 hover:text-red-800 font-medium" onclick="return confirm('Disconnect this account?')">Disconnect</a>
                    @endif
                    <a href="{{ route('devices.edit', $device) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                    <form action="{{ route('devices.destroy', $device) }}" method="POST" class="inline" onsubmit="return confirm('Delete this account?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                    No WhatsApp accounts yet. <a href="{{ route('devices.create') }}" class="text-emerald-600">Add one</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
