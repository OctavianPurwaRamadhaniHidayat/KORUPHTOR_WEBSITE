<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            //MINUMAN
            [
            "nama_produk"=> "Double Shot Coffe",
            "deskripsi"=> "adalah coffe",
            "harga"=> "10000",
            "gambar"=> "double shot.jpg",
            "stok"=> "10",
            "kategori"=>"minuman",
            ], //isian dari menu 1 dan seterusnya di bawah

            [
                "nama_produk"=> "Cold Brew Coffe",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "cold brew.jpeg",
                "stok"=> "10",
                "kategori"=>"minuman",
            ],

            [
                "nama_produk"=> "Signature Brew Coffe",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "signature brew.jpeg",
                "stok"=> "10",
                "kategori"=>"minuman",
            ],
            
            [
                "nama_produk"=> "Susu Gula Aren Coffe",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "kopi susu gula aren.jpg",
                "stok"=> "10",
                "kategori"=>"minuman",
            ],
            //MAKANAN
            [
                "nama_produk"=> "Classic Butter Croaissant",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "classic butter croissant.webp",
                "stok"=> "10",
                "kategori"=>"makanan",
            ],
            [
                "nama_produk"=> "Fudgy Brownies",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "fudgy brownies.jpeg",
                "stok"=> "10",
                "kategori"=>"makanan",
            ],
            [
                "nama_produk"=> "Tiramisu Cake",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "tiramisu cake.jpg",
                "stok"=> "10",
                "kategori"=>"makanan",
            ],
            [
                "nama_produk"=> "Lotus Biscoff Cheesecake",
                "deskripsi"=> "adalah coffe",
                "harga"=> "10000",
                "gambar"=> "lotus biscoff cheesecake.jpeg",
                "stok"=> "10",
                "kategori"=>"makanan",
            ],
        ];
        Produk::insert($data);//data dimasukan ke dalam model Produk
    }
}
