@extends('layouts.app')
@section('title', 'Новое бронирование')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Новое бронирование</h1></div>
    
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Гость</label>
            <select name="guest_id" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
                <option value="">Выберите гостя</option>
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}">{{ $guest->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Номер</label>
            <select name="room_id" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
                <option value="">Выберите номер</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}">№ {{ $room->room_number }} ({{ $room->category->name }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Дата заезда</label>
                <input type="date" name="check_in_date" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Дата выезда</label>
                <input type="date" name="check_out_date" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
            </div>
        </div>
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('bookings.index') }}" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Отмена</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Создать</button>
        </div>
    </form>
</div>
@endsection