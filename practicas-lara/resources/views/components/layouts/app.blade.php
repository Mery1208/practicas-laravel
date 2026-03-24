<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Laravel' }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/blade.js'])
    
    @livewireStyles
    @fluxStyles
</head>
<body class="font-sans antialiased bg-zinc-900 text-white min-h-screen">
    <flux:sidebar sticky stashable class="bg-zinc-900 border-r border-zinc-800 h-screen flex flex-col">
        <flux:sidebar.toggle class="lg:hidden" />

        <div class="p-6">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <flux:icon.command-line class="w-6 h-6 text-indigo-500" />
                <span>Prácticas Lara</span>
            </h2>
        </div>

        <flux:navlist variant="grid" class="px-2">
            <flux:navlist.item icon="home" href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')">Dashboard</flux:navlist.item>
            <flux:navlist.item icon="document-text" href="{{ route('posts.index') }}" :current="request()->routeIs('posts.index')">Posts</flux:navlist.item>
        </flux:navlist>

        <flux:spacer />

        <div class="p-4 border-t border-zinc-800">
            <div class="flex items-center gap-3 px-2 py-3">
                <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold">
                    {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex flex-col flex-1">
                    <span class="text-sm font-medium">{{ auth()->user()->name ?? 'Usuario' }}</span>
                    <span class="text-xs text-zinc-400">En línea</span>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:button type="submit" variant="ghost" icon="arrow-right-start-on-rectangle" size="xs" />
                </form>
            </div>
        </div>
    </flux:sidebar>

    <div class="lg:pl-64 flex flex-col min-h-screen">
        <header class="lg:hidden p-4 border-b border-zinc-800 flex justify-between items-center sticky top-0 bg-zinc-900 z-10">
            <flux:sidebar.toggle />
            <span class="font-bold">Prácticas Lara</span>
            <div class="w-6"></div>
        </header>

        <main class="flex-1 max-w-5xl mx-auto py-4 px-4 sm:px-6 lg:px-8 w-full">
            <div class="mb-4">
                <h1 class="text-2xl font-bold tracking-tight text-white">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            
            {{ $slot }}
        </main>
    </div>

    @fluxScripts
</body>
</html>
