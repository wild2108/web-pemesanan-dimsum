<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DimsumSeeder extends Seeder
{
    public function run(): void
    {
        // KATEGORI
        $original = Category::updateOrCreate(
            ['slug' => 'dimsum-original'],
            [
                'name' => 'Dimsum Original',
                'description' => 'Dimsum original dengan rasa gurih.'
            ]
        );

        $mentai = Category::updateOrCreate(
            ['slug' => 'dimsum-mentai'],
            [
                'name' => 'Dimsum Mentai',
                'description' => 'Dimsum dengan saus mentai creamy.'
            ]
        );

        $seafood = Category::updateOrCreate(
            ['slug' => 'dimsum-seafood'],
            [
                'name' => 'Dimsum Seafood',
                'description' => 'Dimsum dengan isian seafood.'
            ]
        );

        $keju = Category::updateOrCreate(
            ['slug' => 'dimsum-keju'],
            [
                'name' => 'Dimsum Keju',
                'description' => 'Dimsum dengan isian keju.'
            ]
        );

        $paket = Category::updateOrCreate(
            ['slug' => 'paket-dimsum'],
            [
                'name' => 'Paket Dimsum',
                'description' => 'Paket aneka dimsum pilihan.'
            ]
        );

        // PRODUK
        Product::updateOrCreate(
            ['slug' => 'dimsum-ayam'],
            [
                'category_id' => $original->id,
                'name' => 'Dimsum Ayam',
                'description' => 'Dimsum ayam lembut dan gurih.',
                'price' => 15000,
                'stock' => 50,
                'is_available' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'dimsum-mentai'],
            [
                'category_id' => $mentai->id,
                'name' => 'Dimsum Mentai',
                'description' => 'Dimsum dengan saus mentai creamy.',
                'price' => 20000,
                'stock' => 40,
                'is_available' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'dimsum-udang'],
            [
                'category_id' => $seafood->id,
                'name' => 'Dimsum Udang',
                'description' => 'Dimsum isi udang segar.',
                'price' => 18000,
                'stock' => 35,
                'is_available' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'dimsum-keju'],
            [
                'category_id' => $keju->id,
                'name' => 'Dimsum Keju',
                'description' => 'Dimsum dengan isian keju.',
                'price' => 17000,
                'stock' => 30,
                'is_available' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'dimsum-mix'],
            [
                'category_id' => $paket->id,
                'name' => 'Dimsum Mix',
                'description' => 'Paket aneka dimsum pilihan.',
                'price' => 25000,
                'stock' => 25,
                'is_available' => true,
            ]
        );
    }
}