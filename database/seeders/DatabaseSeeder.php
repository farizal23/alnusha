<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $snackImages = [
            'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85',
        ];
        $products = [
            ['Kriwil Pedas', 10000, '150 gram', 20, 'Kemasan eceran 150 gram.'],
            ['Mix Sebring', 10000, '150 gram', 20, 'Kemasan eceran 150 gram.'],
            ['Poken Keju', 10000, '150 gram', 20, 'Kemasan eceran 150 gram.'],
            ['Kacang Thailand', 20000, '250 gram', 18, 'Kemasan eceran 250 gram.'],
            ['Keripik Pisang', 18000, '250 gram', 20, 'Kemasan eceran 250 gram.'],
            ['Lewo Ori/Pedas', 15000, '250 gram', 20, 'Kemasan eceran 250 gram.'],
            ['Kacang Mix', 15000, '250 gram', 20, 'Kemasan eceran 250 gram.'],
            ['Basreng', 18000, '250 gram', 22, 'Kemasan eceran 250 gram.'],
            ['Soes Coklat', 18000, '250 gram', 20, 'Kemasan eceran 250 gram.'],
            ['Kacang Thailand', 37000, '500 gram', 18, 'Kemasan eceran 500 gram.'],
            ['Kriwil Pedas', 83000, '1 Ball', 22, 'Harga untuk 1 ball.'],
            ['Kacang Thailand', 171000, '1 Ball', 18, 'Harga untuk 1 ball.'],
            ['Soes Micky', 142000, '1 Ball', 20, 'Harga untuk 1 ball.'],
            ['Poken Stik', 97000, '1 Ball', 18, 'Harga untuk 1 ball.'],
            ['Pilus Surinah', 58000, '1 Ball', 28, 'Harga untuk 1 ball.'],
            ['Telur Gabus', 58000, '1 Ball', 24, 'Harga untuk 1 ball.'],
            ['Lewo Ori/Pedas', 70000, '1 Ball', 20, 'Harga untuk 1 ball.'],
            ['Basreng', 84000, '1 Ball', 22, 'Harga untuk 1 ball.'],
            ['Seblak Campur', 92000, '1 Ball', 18, 'Harga untuk 1 ball.'],
            ['Makaroni Bantet', 67000, '1 Ball', 20, 'Harga untuk 1 ball.'],
            ['Keripik Pisang Mutiara', 72000, '1 Ball', 22, 'Harga untuk 1 ball.'],
            ['Sale Lidah', 15000, '200 gram', 20, 'Kemasan eceran 200 gram.'],
            ['Tempe Sagu', 15000, '200 gram', 24, 'Kemasan eceran 200 gram.'],
            ['Yupi Star', 75000, '1 kg', 20, 'Kemasan 1 kg.'],
            ['Keripik Singkok Rege', 15000, '200 gram', 18, 'Kemasan eceran 200 gram.'],
            ['Basreng Ori/Pedas', 80000, '1 kg', 22, 'Kemasan 1 kg.'],
            ['Sale Lidah', 180000, '1 Ball', 20, 'Harga untuk 1 ball.'],
            ['Tempe Sagu', 110000, '1 Ball', 24, 'Harga untuk 1 ball.'],
            ['Keripik Singkok Rege', 120000, '1 Ball', 18, 'Harga untuk 1 ball.'],
            ['Bungek Ori/Pedas', 85000, '1 Ball', 20, 'Harga untuk 1 ball.'],
        ];

        $activeSlugs = [];

        foreach ($products as $index => [$name, $price, $unit, $stock, $description]) {
            $slug = Str::slug($name.'-'.$unit);
            $activeSlugs[] = $slug;

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'category' => 'snack',
                    'price' => $price,
                    'description' => $description,
                    'unit' => $unit,
                    'stock' => $stock,
                    'is_active' => true,
                    'is_featured' => $index < 6,
                    'image_url' => $snackImages[$index % 4],
                ],
            );
        }

        Product::query()
            ->whereNotIn('slug', $activeSlugs)
            ->update(['is_active' => false]);
    }
}
