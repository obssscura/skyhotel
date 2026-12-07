@extends('layouts.app')
@section('title', 'Бронирования')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    {{-- Заголовок и кнопка --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Бронирования</h1>
        <a href="{{ route('bookings.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Новое бронирование
        </a>
    </div>

    {{-- Фильтры --}}
    <div class="flex items-center gap-3">
        <input type="date" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm text-slate-600 outline-none focus:border-blue-500">
        <select class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm text-slate-600 outline-none focus:border-blue-500">
            <option>Все статусы</option>
            <option>Подтверждено</option>
            <option>Отменено</option>
        </select>
        <div class="relative flex-1 max-w-xs ml-auto">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" placeholder="Поиск по гостю..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500">
        </div>
    </div>

    {{-- Таблица --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-400 uppercase bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-medium">№</th>
                    <th class="px-6 py-4 font-medium">Гость</th>
                    <th class="px-6 py-4 font-medium">Номер</th>
                    <th class="px-6 py-4 font-medium">Даты проживания</th>
                    <th class="px-6 py-4 font-medium">Статус</th>
                    <th class="px-6 py-4 font-medium text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500">B-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 text-slate-700 font-medium">{{ $booking->guest->full_name }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $booking->room->room_number }}</td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $booking->check_in_date->format('d.m') }} - {{ $booking->check_out_date->format('d.m') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($booking->status === 'confirmed')
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">Подтверждено</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md">Отменено</span>
                            @else
                                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">{{ $booking->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-slate-400 hover:text-blue-600">⋮</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">Нет активных бронирований</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Пагинация --}}
    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection