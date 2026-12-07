@extends('layouts.app')
@section('title', 'Новый гость')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Добавить гостя</h1></div>
    <form action="{{ route('guests.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">ФИО</label>
            <input type="text" name="full_name" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Телефон</label>
            <input type="text" name="phone" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:border-blue-500 outline-none">
        </div>
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('guests.index') }}" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Отмена</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Сохранить</button>
        </div>
    </form>
</div>
@endsection