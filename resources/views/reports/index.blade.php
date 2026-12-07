@extends('layouts.app')
@section('title', 'Отчеты')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex items-center justify-between mb-2">
        <h1 class="text-2xl font-bold text-slate-900">Отчеты</h1>
        {{-- Кнопки периодов --}}
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg">Общее</button>
            <button class="px-4 py-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-medium rounded-lg">Финансы</button>
            <button class="px-4 py-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-medium rounded-lg">Гости</button>
        </div>
    </div>

    {{-- Фильтры --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex items-center gap-4">
        <div class="text-sm text-slate-500">Период:</div>
        <input type="date" class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500">
        <span class="text-slate-400">-</span>
        <input type="date" class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500">
        <button class="px-4 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">Сформировать</button>
    </div>

    {{-- Верхние карточки --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-2">Доход за период</div>
            <div class="text-3xl font-bold text-slate-800">{{ number_format($totalRevenue, 0, '', ' ') }} ₽</div>
            <div class="text-sm text-green-500 mt-2 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                +12% к прошлому месяцу
            </div>
        </div>
        
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-2">Всего успешных бронирований</div>
            <div class="text-3xl font-bold text-slate-800">{{ $totalBookings }}</div>
            <div class="text-sm text-slate-400 mt-2">За текущий период</div>
        </div>
    </div>

    {{-- Сетка для графиков: 2 колонки из 3 --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- 1. Линейный график (занимает 2 колонки) --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col">
            <h2 class="text-lg font-semibold text-slate-800 mb-2">Динамика доходов</h2>
            
            {{-- Контейнер для столбиков --}}
            <div class="relative flex-1 mt-8 mb-4">
                <div class="flex items-end justify-between h-[250px] gap-2 border-b border-slate-100">
                    @php $maxVal = max($chartData['values']); @endphp
                    @foreach($chartData['values'] as $index => $value)
                        @php 
                            $height = $maxVal > 0 ? ($value / $maxVal) * 100 : 0; 
                        @endphp
                        <div class="relative z-10 flex flex-col items-center justify-end flex-1 group h-full">
                            {{-- Значение при наведении --}}
                            <div class="absolute -top-8 bg-slate-800 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-20">
                                {{ number_format($value, 0, '', ' ') }} ₽
                            </div>
                            {{-- Столбик --}}
                            <div class="w-full max-w-[40px] bg-[#3b82f6] hover:bg-blue-600 rounded-t-sm transition-all duration-500" style="height: {{ $height }}%"></div>
                        </div>
                    @endforeach
                </div>
                {{-- Подписи снизу --}}
                <div class="flex justify-between mt-3 px-2">
                    @foreach($chartData['labels'] as $label)
                        <div class="text-xs text-slate-400">{{ $label }}</div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 2. Круговая диаграмма (занимает 1 колонку) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm flex flex-col items-center">
            <h2 class="text-lg font-semibold text-slate-800 w-full text-left mb-6">Загрузка номеров</h2>
            
            <div class="relative w-40 h-40 my-4">
                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="16" fill="none" stroke="#f1f5f9" stroke-width="4"></circle>
<circle cx="18" cy="18" r="16" fill="none" 
        stroke="#2563eb" 
        stroke-width="4" 
        stroke-dasharray="{{ $occupancyRate }}, 100" 
        stroke-linecap="round"></circle>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-3xl font-bold text-slate-800">{{ $occupancyRate }}%</span>
                </div>
            </div>
            
            <div class="w-full mt-6 space-y-3 text-sm">
                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2 text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Занято</span>
                    <span class="font-medium">{{ $occupiedRooms }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="flex items-center gap-2 text-slate-600"><span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span> Свободно</span>
                    <span class="font-medium">{{ $totalRooms - $occupiedRooms }}</span>
                </div>
                <div class="pt-3 mt-3 border-t border-slate-100 flex justify-between items-center font-bold text-slate-800">
                    <span>Всего</span>
                    <span>{{ $totalRooms }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection