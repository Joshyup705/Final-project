<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Type;
use App\Models\Color;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        // $type = Type::create([
        //     'nama' => 'Adidas',
        //     'tipe' => 'Sepatu',
        //     'ukuran' => '42',
        // ]);

        // $color = Color::create ([
        //     'nama' => 'Hijau',
        //     'warna' => 'Gelap',
        // ]);

        // Product::create([
        //     'nama'=>'Sepatu 1',
        //     'harga'=>'2000000',
        //     'deskripsi'=>'Deskripsi sepatu 1',
        //     'type_id'=>$type->id,
        //     'color_id'=>$color->id,
        // ]);

        
        // $now = now();
        // DB::table(table: 'products')->insert([
        // 'nama' => 'Produk A',
        // 'harga' => 100,
        // 'deskripsi' => 'test',
        // 'created_at' => $now,
        // 'updated_at' => $now,
        // ]);
        // DB::table('products')->insert([
        // 'nama' => 'Produk B',
        // 'harga' => 200,
        // 'deskripsi' => 'test 2',
        // 'created_at' => $now,
        // 'updated_at' => $now,
        // ]);
        // Tambahkan data lainnya sesuai kebutuhan
    }
}
