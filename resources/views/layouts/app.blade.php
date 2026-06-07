<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WhatsApp Bulk') - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-emerald-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">WhatsApp Bulk</a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-emerald-700 {{ request()->routeIs('dashboard') ? 'bg-emerald-700' : '' }}">Dashboard</a>
                        <a href="{{ route('devices.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-emerald-700 {{ request()->routeIs('devices.*') ? 'bg-emerald-700' : '' }}">WhatsApp Accounts</a>
                        <a href="{{ route('contacts.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-emerald-700 {{ request()->routeIs('contacts.*') ? 'bg-emerald-700' : '' }}">Contacts</a>
                        <a href="{{ route('messages.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-emerald-700 {{ request()->routeIs('messages.*') ? 'bg-emerald-700' : '' }}">Messages</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
