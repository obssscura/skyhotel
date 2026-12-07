<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::withCount('bookings')->orderBy('full_name')->get();
        return view('guests.index', compact('guests'));
    }

    public function create() 
    { 
        return view('guests.create'); 
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone'     => 'required|string|max:30',
            'email'     => 'required|email|unique:guests,email',
        ]);
        
        $validated['registration_date'] = today();
        Guest::create($validated);
        
        return redirect()->route('guests.index')->with('success', 'Гость добавлен.');
    }

    public function show(Guest $guest)
    {
        // Пока просто возвращаем на список, если нет отдельной страницы
        return redirect()->route('guests.index');
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone'     => 'required|string|max:30',
            'email'     => 'required|email|unique:guests,email,' . $guest->id,
        ]);
        
        $guest->update($validated);
        
        return redirect()->route('guests.index')->with('success', 'Данные гостя обновлены.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Гость удален.');
    }
}