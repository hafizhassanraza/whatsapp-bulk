@extends('layouts.app')

@section('title', 'Scan QR Code')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Scan WhatsApp QR Code</h1>
    <p class="text-gray-600 mb-8">Account: <strong>{{ $device->name }}</strong></p>

    @if($connected)
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <div class="text-6xl mb-4">✅</div>
            <h2 class="text-2xl font-bold text-green-600 mb-2">Connected Successfully!</h2>
            <p class="text-gray-600 mb-6">Your WhatsApp account is now linked and ready to send messages.</p>
            <a href="{{ route('devices.index') }}" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition inline-block">
                Back to Accounts
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-lg font-semibold mb-4">To use WhatsApp on your computer:</h3>
                    <ol class="list-decimal list-inside space-y-3 text-gray-700">
                        <li>Open WhatsApp on your phone</li>
                        <li>Tap <strong>Menu</strong> or <strong>Settings</strong> and select <strong>Linked Devices</strong></li>
                        <li>Tap <strong>Link a Device</strong></li>
                        <li>Point your phone to this screen to capture the code</li>
                    </ol>
                    <p class="text-sm text-gray-500 mt-6">This page will auto-refresh every 10 seconds to check connection status.</p>
                </div>
                <div class="flex justify-center">
                    @if($image)
                        <img src="{{ $image }}" alt="WhatsApp QR Code" class="w-72 h-72 border rounded-lg shadow">
                    @else
                        <div class="w-72 h-72 border rounded-lg flex items-center justify-center bg-gray-100">
                            <p class="text-gray-500">Loading QR code...</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-8 flex space-x-4">
                <a href="{{ route('devices.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Back
                </a>
            </div>
        </div>

        <script>
            setTimeout(function() {
                window.location.reload();
            }, 10000);
        </script>
    @endif
</div>
@endsection
