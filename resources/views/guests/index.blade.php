@extends('layouts.app')
@section('title', 'Гости')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Гости</h1>
        <a href="{{ route('guests.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Добавить гостя
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-slate-400 uppercase bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-medium">ФИО</th>
                    <th class="px-6 py-4 font-medium">Телефон</th>
                    <th class="px-6 py-4 font-medium">E-mail</th>
                    <th class="px-6 py-4 font-medium text-center">Заездов</th>
                    <th class="px-6 py-4 font-medium text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($guests as $guest)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-700 font-medium">{{ $guest->full_name }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $guest->phone }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $guest->email }}</td>
                        <td class="px-6 py-4 text-center text-slate-500">{{ $guest->bookings_count }}</td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-slate-400 hover:text-blue-600">⋮</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Нет добавленных гостей</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection