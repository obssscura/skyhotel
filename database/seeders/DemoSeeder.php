<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Пользователи
        $admin = User::create([
            'name' => 'Светкина', 
            'email' => 'admin@skyhotel.ru', 
            'password' => Hash::make('password'), 
            'role' => 'admin'
        ]);
        
        User::create([
            'name' => 'Топорков', 
            'email' => 'reception@skyhotel.ru', 
            'password' => Hash::make('password'), 
            'role' => 'receptionist'
        ]);

        // 2. Категории
        $cats = [
            ['name' => 'Стандарт', 'base_price' => 3500, 'description' => 'Уютный номер'],
            ['name' => 'Комфорт',  'base_price' => 4500, 'description' => 'Просторный номер'],
            ['name' => 'Полулюкс', 'base_price' => 6500, 'description' => 'Повышенный комфорт'],
            ['name' => 'Люкс',     'base_price' => 9000, 'description' => 'Максимальный комфорт'],
        ];
        foreach ($cats as $c) {
            RoomCategory::create($c);
        }

        $categoryIds = RoomCategory::pluck('id')->toArray();

              // 3. Генерируем 48 номеров
        // Список проверенных картинок отелей (работают 100%)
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

        for ($i = 1; $i <= 48; $i++) {
            Room::create([
                'room_number' => (string)(100 + $i),
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'capacity' => rand(1, 4),
                'status' => rand(1, 10) > 6 ? 'occupied' : 'free',
                // Берем случайную картинку из массива
                'photo_url' => $photos[array_rand($photos)], 
            ]);
        }

        // 4. Гости
        $names = ['Иванов А.С.', 'Петрова М.В.', 'Смирнов Д.А.', 'Кузнецова Е.П.', 'Волков И.Н.', 'Соколов А.А.', 'Морозова Е.В.'];
        foreach ($names as $index => $name) {
            Guest::create([
                'full_name' => $name,
                'phone' => '+7 900 000-00-0' . $index,
                'email' => 'guest' . $index . '@mail.ru',
                'registration_date' => now()->subDays(rand(10, 100)),
            ]);
        }

        // 5. Бронирования
        $rooms = Room::with('category')->where('status', 'free')->take(10)->get();
        $guestIds = Guest::pluck('id')->toArray();

        foreach ($rooms as $room) {
            if (!$room->category) continue;

            Booking::create([
                'guest_id' => $guestIds[array_rand($guestIds)],
                'room_id' => $room->id,
                'user_id' => $admin->id,
                'check_in_date' => today()->addDays(rand(1, 5)),
                'check_out_date' => today()->addDays(rand(6, 10)),
                'status' => 'confirmed',
                'total_price' => $room->category->base_price * 3,
            ]);
        }
    }
}