<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Type;
use App\Models\Color;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $type = Type::create([
            'nama' => 'Adidas',
            'tipe' => 'Sepatu',
            'ukuran' => '42',
        ]);

        $color = Color::create ([
            'nama' => 'Hijau',
            'warna' => 'Gelap',
        ]);

        Product::create([
            'nama'=>'Sepatu 1',
            'harga'=>'2000000',
            'deskripsi'=>'Deskripsi sepatu 1',
            'type_id'=>$type->id,
            'color_id'=>$color->id,
        ]);

         $type = Type::create([
            'nama' => 'Nike',
            'tipe' => 'Sepatu',
            'ukuran' => '40',
        ]);

        $color = Color::create ([
            'nama' => 'Merah',
            'warna' => 'Golden',
        ]);

        Product::create([
            'nama'=>'Sepatu Nike 1',
            'harga'=>'2500000',
            'deskripsi'=>'Deskripsi sepatu nike 2',
            'type_id'=>$type->id,
            'color_id'=>$color->id,
        ]);

         $type = Type::create([
            'nama' => 'Adidas',
            'tipe' => 'Jaket',
            'ukuran' => 'L',
        ]);

        $color = Color::create ([
            'nama' => 'Putih',
            'warna' => 'Full white',
        ]);

        Product::create([
            'nama'=>'Jaket Adidas 1',
            'harga'=>'420000',
            'deskripsi'=>'Deskripsi Jaket Adidas 1',
            'type_id'=>$type->id,
            'color_id'=>$color->id,
        ]);

         $type = Type::create([
            'nama' => 'Nike',
            'tipe' => 'Tas',
            'ukuran' => 'Tas',
        ]);

        $color = Color::create ([
            'nama' => 'Biru',
            'warna' => 'Navy',
        ]);

        Product::create([
            'nama'=>'Tas Nike 1',
            'harga'=>'400000',
            'deskripsi'=>'Deskripsi Tas Nike 1',
            'type_id'=>$type->id,
            'color_id'=>$color->id,
        ]);

         $type = Type::create([
            'nama' => 'Reebok',
            'tipe' => 'Sepatu',
            'ukuran' => '42',
        ]);

        $color = Color::create ([
            'nama' => 'Silver',
            'warna' => 'Metal',
        ]);

        Product::create([
            'nama'=>'Sepatu Reebok 1',
            'harga'=>'1100000',
            'deskripsi'=>'Deskripsi sepatu Reebok 1',
            'type_id'=>$type->id,
            'color_id'=>$color->id,
        ]);
    }
}
