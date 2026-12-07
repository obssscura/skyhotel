<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyHotel — @yield('title', 'Панель управления')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f7f9] text-slate-800 font-sans antialiased">
<div class="min-h-screen flex">

    {{-- Сайдбар --}}
    <aside class="w-[260px] bg-white border-r border-slate-200 flex flex-col shrink-0">
        {{-- Логотип --}}
        <div class="px-6 py-6 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21h18M3 10l9-7 9 7v11H3z"/></svg>
            </div>
            <div>
                <div class="font-bold text-lg text-slate-900 leading-tight">SkyHotel</div>
                <div class="text-[10px] text-slate-400 leading-tight">Система учета номеров<br>и бронирований</div>
            </div>
        </div>

        {{-- Меню --}}
        <nav class="flex-1 px-3 py-2 space-y-1 text-sm font-medium">
            @php
                $menu = [
                    ['route' => 'dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10', 'label' => 'Главная'],
                    ['route' => 'rooms.index', 'icon' => 'M4 6h16M4 12h16M4 18h16', 'label' => 'Номера', 'admin' => true],
                    ['route' => 'bookings.index', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Бронирования'],
                    ['route' => 'guests.index', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Гости'],
                ];
            @endphp

            @foreach ($menu as $item)
                @if(isset($item['admin']) && $item['admin'] && !auth()->user()->isAdmin()) @continue @endif
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $active ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 {{ $active ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
            
                        <div class="pt-4 mt-2 border-t border-slate-100">
                <a href="{{ route('check-in.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('check-in.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('check-in.*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Заселение и выселение
                </a>
                                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Отчеты
                </a>
            </div>
        </nav>

 <div class="p-4 border-t border-slate-100 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-red-600 transition-colors px-3 py-2 rounded-lg hover:bg-red-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Выход
                </button>
            </form>
        </div>
    </aside>

    {{-- Основная часть --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Шапка --}}
        <header class="bg-white border-b border-slate-200 px-8 py-3 flex items-center justify-between z-10">
            <div class="relative w-full max-w-md">
                <svg class="absolute left-3 top-2.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" placeholder="Поиск..." class="w-full pl-10 pr-4 py-2 rounded-lg bg-slate-100 border-transparent focus:bg-white focus:border-blue-500 focus:ring-0 text-sm outline-none transition-colors">
            </div>
            <div class="flex items-center gap-3 ml-4">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                </div>
                <div class="text-sm">
                    <div class="font-medium text-slate-700">{{ auth()->user()->isAdmin() ? 'Администратор' : 'Сотрудник ресепшн' }}</div>
                </div>
            </div>
        </header>

        {{-- Контент --}}
        <main class="flex-1 p-8 overflow-y-auto">
            @if (session('success'))
                <div class="mb-6 px-4 py-3 rounded-lg bg-green-50 text-green-700 border border-green-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>