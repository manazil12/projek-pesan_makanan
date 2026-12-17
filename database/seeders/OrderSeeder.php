<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $order1 = Order::create([
            'kode_order' => '#0001',
            'nama_pelanggan' => 'Alya Rahmawati',
            'no_hp' => '081234567890',
            'lokasi' => 'Jl. Pemuda No. 12, Semarang',
            'catatan' => 'Tolong pastikan box roti dan kue dipacking rapi.',
            'kurir_nama' => 'Andrian',
            'kurir_hp' => '089654231876',
            'total' => 95000,
            'status' => 'Diproses',
        ]);

        $order1->items()->createMany([
            [
                'nama_menu' => 'Roti Keju',
                'kategori' => 'Roti',
                'harga' => 45000,
                'qty' => 1,
                'subtotal' => 45000,
            ],
            [
                'nama_menu' => 'Brownies',
                'kategori' => 'Kue',
                'harga' => 50000,
                'qty' => 1,
                'subtotal' => 50000,
            ],
        ]);

        $order2 = Order::create([
            'kode_order' => '#0002',
            'nama_pelanggan' => 'Rendi Pratama',
            'no_hp' => '085678901234',
            'lokasi' => 'Jl. Ahmad Yani No. 24, Kendal',
            'catatan' => 'Kirim siang hari ya.',
            'kurir_nama' => 'Andrian',
            'kurir_hp' => '089654231876',
            'total' => 45000,
            'status' => 'Menunggu',
        ]);

        $order2->items()->create([
            'nama_menu' => 'Roti Keju',
            'kategori' => 'Roti',
            'harga' => 45000,
            'qty' => 1,
            'subtotal' => 45000,
        ]);
    }
}