<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomCategory;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        // Начинаем запрос с загрузкой категории
        $query = Room::with('category');

        // Фильтр по категории
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Фильтр по статусу
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Поиск по номеру
        if ($request->filled('search')) {
            $query->where('room_number', 'like', '%' . $request->search . '%');
        }

        $rooms = $query->orderBy('room_number')->get();
        $categories = RoomCategory::all();
        
        // Массив с картинками для номеров
        $photos = [
    'images/11128_image_4.jpg',
    'images/11128_image_17.jpg',
    'images/1844201-dizain-nomera-v-otele-4.jpg',
    'images/Horseka_Number2.jpg',
    'images/room-business.jpg',
    'images/lux-1.jpg',      // переименованный
    'images/lux-2.jpg',      // переименованный
    'images/standard-1.jpg', // переименованный
];

        // Передаём $photos в шаблон
        return view('rooms.index', compact('rooms', 'categories', 'photos'));
    }

    public function create()
    {
        $categories = RoomCategory::all();
        return view('rooms.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|max:20|unique:rooms,room_number',
            'category_id' => 'required|exists:room_categories,id',
            'capacity'    => 'required|integer|min:1|max:10',
            'status'      => 'required|in:free,occupied,maintenance',
        ]);

        Room::create($validated);
        return redirect()->route('rooms.index')->with('success', 'Номер добавлен.');
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $categories = RoomCategory::all();
        return view('rooms.edit', compact('room', 'categories'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|max:20|unique:rooms,room_number,' . $room->id,
            'category_id' => 'required|exists:room_categories,id',
            'capacity'    => 'required|integer|min:1|max:10',
            'status'      => 'required|in:free,occupied,maintenance',
        ]);

        $room->update($validated);
        return redirect()->route('rooms.index')->with('success', 'Номер обновлен.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Номер удален.');
    }
}