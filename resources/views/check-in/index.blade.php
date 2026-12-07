@extends('layouts.app')
@section('title', 'Заселение и выселение')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Заселение и выселение</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 border border-green-200 px-4 py-3 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Вкладки --}}
    <div class="flex items-center gap-6 border-b border-slate-200">
        <button class="pb-3 text-blue-600 font-medium border-b-2 border-blue-600 text-sm">Заселение</button>
        <button class="pb-3 text-slate-500 hover:text-slate-700 font-medium text-sm">Выселение</button>
    </div>

    {{-- Таблица --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-400 uppercase bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-medium">Гость</th>
                    <th class="px-6 py-4 font-medium">Номер</th>
                    <th class="px-6 py-4 font-medium">Дата заезда</th>
                    <th class="px-6 py-4 font-medium">Статус</th>
                    <th class="px-6 py-4 font-medium text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 text-slate-700 font-medium">{{ $booking->guest->full_name }}</td>
                        <td class="px-6 py-4 text-slate-500">№ {{ $booking->room->room_number }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $booking->check_in_date->format('d.m.Y') }}</td>
                        <td class="px-6 py-4">
                            @if($booking->status === 'confirmed')
                                <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">Подтверждено</span>
                            @else
                                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md">В отеле</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($booking->status === 'confirmed')
                                <form action="{{ route('check-in.process', $booking) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                        Заселить
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('check-out.process', $booking) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-medium rounded-lg transition-colors border border-red-200">
                                        Выселить
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Нет броней для заселения</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection