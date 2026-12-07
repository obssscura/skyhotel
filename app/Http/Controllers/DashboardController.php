<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $freeRooms = Room::where('status', 'free')->count();
        $todayBookings = Booking::whereDate('check_in_date', today())->count();

        // Данные для графика за последние 7 дней
        $chart = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $occupied = Booking::where('check_in_date', '<=', $day)
                ->where('check_out_date', '>', $day)
                ->whereNotIn('status', ['cancelled', 'checked_out'])
                ->distinct('room_id')
                ->count('room_id');
                
            $chart[] = [
                'label' => $day->format('d.m'),
                'occupied' => $occupied,
                'free' => max(0, $totalRooms - $occupied)
            ];
        }

        // Ближайшие заезды
        $upcoming = Booking::with(['guest', 'room'])
            ->where('check_in_date', '>=', today())
            ->where('status', 'confirmed')
            ->orderBy('check_in_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalRooms', 'occupiedRooms', 'freeRooms', 'todayBookings', 'chart', 'upcoming'
        ));
    }
    public function reports()
    {
        $totalRevenue = \App\Models\Booking::where('status', '!=', 'cancelled')->sum('total_price');
        $totalBookings = \App\Models\Booking::where('status', '!=', 'cancelled')->count();
        
        // Генерируем фейковые данные для графика доходов за 6 месяцев
        // В реальном проекте тут был бы цикл по месяцам из БД
        $chartData = [
            'labels' => ['Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь'],
            'values' => [45000, 60000, 55000, 80000, 95000, $totalRevenue] // последний месяц - текущая выручка
        ];

        // Считаем процент загрузки для круговой диаграммы
        $totalRooms = \App\Models\Room::count();
        $occupiedRooms = \App\Models\Room::where('status', 'occupied')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;
        
        return view('reports.index', compact('totalRevenue', 'totalBookings', 'chartData', 'occupancyRate', 'totalRooms', 'occupiedRooms'));
    }
}