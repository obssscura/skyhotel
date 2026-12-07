@extends('layouts.app')
@section('title', 'Добавить номер')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Добавить номер</h1></div>
    
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('rooms.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Номер</label>
            <input type="text" name="room_number" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Категория</label>
            <select name="category_id" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->base_price }} ₽)</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Вместимость (чел.)</label>
            <input type="number" name="capacity" min="1" max="10" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Статус</label>
            <select name="status" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
                <option value="free">Свободен</option>
                <option value="occupied">Занят</option>
                <option value="maintenance">Ремонт</option>
            </select>
        </div>
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('rooms.index') }}" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Отмена</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Сохранить</button>
        </div>
    </form>
</div>
@endsection