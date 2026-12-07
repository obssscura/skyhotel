@extends('layouts.app')
@section('title', 'Номера')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    {{-- Заголовок и кнопка --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Номера</h1>
        <a href="{{ route('rooms.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Добавить номер
        </a>
    </div>

{{-- Фильтры --}}
<form action="{{ route('rooms.index') }}" method="GET" class="flex items-center gap-3">
    <select name="category_id" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm text-slate-600 outline-none focus:border-blue-500">
        <option value="">Все категории</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    
    <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm text-slate-600 outline-none focus:border-blue-500">
        <option value="">Все статусы</option>
        <option value="free" {{ request('status') == 'free' ? 'selected' : '' }}>Свободен</option>
        <option value="occupied" {{ request('status') == 'occupied' ? 'selected' : '' }}>Занят</option>
    </select>

    <div class="relative flex-1 max-w-xs ml-auto flex">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск по номеру..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    </div>
</form>

    {{-- Сетка карточек --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($rooms as $room)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden group">
                {{-- Фото --}}
                <div class="h-48 bg-slate-100 relative overflow-hidden">
                    <img src="{{ asset($room->photo_url) }}" 
     alt="Room {{ $room->room_number }}" 
     class="w-full h-full object-cover">
     alt="Room {{ $room->room_number }}" 
     class="w-full h-full object-cover"
>
                    {{-- Статус --}}
                    <div class="absolute top-3 left-3">
                        @if($room->status === 'free')
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">Свободен</span>
                        @elseif($room->status === 'occupied')
                            <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md">Занят</span>
                        @else
                            <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-md">Ремонт</span>
                        @endif
                    </div>
                </div>
                {{-- Инфо --}}
                <div class="p-4">
                    <div class="text-xs text-slate-500 mb-1">{{ $room->category->name }}</div>
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <div class="font-bold text-lg text-slate-800">№ {{ $room->room_number }}</div>
                            <div class="flex items-center gap-1 text-sm text-slate-500 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ $room->capacity }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-slate-800">{{ number_format($room->category->base_price, 0, '', ' ') }} ₽</div>
                            <div class="text-xs text-slate-400">за сутки</div>
                        </div>
                    </div>
                    {{-- Кнопки действий --}}
                    <div class="flex items-center gap-2 mt-4 pt-4 border-t border-slate-100">
                        <a href="{{ route('rooms.edit', $room) }}" class="flex-1 text-center py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-600 text-sm font-medium rounded-md transition-colors">Изменить</a>
                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="flex-1" onsubmit="return confirm('Удалить номер?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-medium rounded-md transition-colors">Удалить</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection