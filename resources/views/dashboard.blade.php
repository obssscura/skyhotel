@extends('layouts.app')
@section('title', 'Главная')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    {{-- Заголовок --}}
    <h1 class="text-2xl font-bold text-slate-900">Главная</h1>

    {{-- 4 карточки статистики --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Всего номеров -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="text-sm text-slate-500 mb-1">Всего номеров</div>
                <div class="text-3xl font-bold text-slate-800">{{ $totalRooms }}</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </div>
        </div>
        <!-- Занято -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="text-sm text-slate-500 mb-1">Занято</div>
                <div class="text-3xl font-bold text-slate-800">{{ $occupiedRooms }}</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <!-- Свободно -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="text-sm text-slate-500 mb-1">Свободно</div>
                <div class="text-3xl font-bold text-slate-800">{{ $freeRooms }}</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <!-- Бронирований сегодня -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="text-sm text-slate-500 mb-1">Бронирований сегодня</div>
                <div class="text-3xl font-bold text-slate-800">{{ $todayBookings }}</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center text-amber-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    {{-- График и Ближайшие заезды --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- График (на чистом CSS) --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-lg font-semibold text-slate-800">Загрузка номеров</h2>
            </div>
            
            <div class="flex items-end justify-between h-56 gap-2">
                @foreach ($chart as $day)
                    @php
                        $total = $day['occupied'] + $day['free'];
                        $total = $total > 0 ? $total : 1;
                        $hOcc = ($day['occupied'] / $total) * 100;
                        $hFree = ($day['free'] / $total) * 100;
                    @endphp
                    <div class="flex flex-col items-center flex-1 gap-2 group">
                        <div class="w-full h-48 flex items-end justify-center gap-1">
                            {{-- Занято --}}
                            <div class="w-3 bg-blue-600 rounded-t-sm transition-all group-hover:bg-blue-700" style="height: {{ $hOcc }}%" title="Занято: {{ $day['occupied'] }}"></div>
                            {{-- Свободно --}}
                            <div class="w-3 bg-blue-200 rounded-t-sm transition-all group-hover:bg-blue-300" style="height: {{ $hFree }}%" title="Свободно: {{ $day['free'] }}"></div>
                        </div>
                        <div class="text-[11px] font-medium text-slate-400">{{ $day['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Ближайшие заезды --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Ближайшие заезды</h2>
            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="pb-3 font-medium">Гость</th>
                            <th class="pb-3 font-medium text-center">Номер</th>
                            <th class="pb-3 font-medium text-right">Дата заезда</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($upcoming as $b)
                            <tr>
                                <td class="py-3 text-slate-700">{{ $b->guest->full_name }}</td>
                                <td class="py-3 text-center text-slate-500">{{ $b->room->room_number }}</td>
                                <td class="py-3 text-right text-slate-500">{{ $b->check_in_date->format('d.m.Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-slate-400">Нет ближайших заездов</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 text-right">
                <a href="{{ route('bookings.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Все бронирования &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Баннер --}}
    <div class="bg-gradient-to-r from-blue-50 to-white border border-blue-100 rounded-xl p-6 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-6">
            <div class="w-32 h-20 bg-slate-200 rounded-lg overflow-hidden shrink-0">
               <img src="{{ asset('images/Horseka_Number2.jpg') }}" alt="Hotel" class="w-full h-full object-cover">
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">Мы заботимся о вашем комфорте</h3>
                <p class="text-sm text-slate-500">Современные номера, высокий уровень сервиса и удобное бронирование.</p>
            </div>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('rooms.index') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">Перейти к номерам</a>
        @endif
    </div>
</div>
@endsection