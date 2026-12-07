<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        // Пагинация с загрузкой связей, чтобы избежать N+1
        $bookings = Booking::with(['guest', 'room'])->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::all();
        // Показываем только свободные номера (или все, если нужен выбор)
        $rooms = Room::where('status', 'free')->get();
        return view('bookings.create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        // КРИТИЧЕСКАЯ ПРОВЕРКА: Пересечение дат
        if (Booking::isRoomOccupied($validated['room_id'], $validated['check_in_date'], $validated['check_out_date'])) {
            return back()->withErrors(['room_id' => 'Этот номер уже забронирован на выбранные даты.'])->withInput();
        }

        // Расчет стоимости
        $room = Room::findOrFail($validated['room_id']);
        $nights = now()->parse($validated['check_in_date'])->diffInDays(now()->parse($validated['check_out_date']));
        $totalPrice = $room->category->base_price * $nights;

        Booking::create([
            'guest_id' => $validated['guest_id'],
            'room_id' => $validated['room_id'],
            'user_id' => Auth::id(),
            'check_in_date' => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'status' => 'confirmed',
            'total_price' => $totalPrice,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Бронирование успешно создано!');
    }
      public function checkInList()
    {
        $bookings = Booking::with(['guest', 'room'])
            ->whereIn('status', ['confirmed', 'checked_in']) // <-- Показываем и тех, кто заселен
            ->orderBy('check_in_date')
            ->get();
            
        return view('check-in.index', compact('bookings'));
    }

    public function processCheckIn(Booking $booking)
    {
        $booking->update(['status' => 'checked_in']);
        $booking->room->update(['status' => 'occupied']);
        
        return redirect()->route('check-in.index')->with('success', 'Гость заселен в номер ' . $booking->room->room_number);
    }

    public function processCheckOut(Booking $booking)
    {
        $booking->update(['status' => 'checked_out']);
        $booking->room->update(['status' => 'free']);
        
        return redirect()->back()->with('success', 'Гость выселен.');
    }
}