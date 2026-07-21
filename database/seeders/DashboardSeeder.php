<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Story;
use Illuminate\Database\Seeder;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Data Grafik Mingguan
        $donations = [
            ['hari' => 'Sen', 'persentase_bar' => 40, 'is_active' => false],
            ['hari' => 'Sel', 'persentase_bar' => 65, 'is_active' => false],
            ['hari' => 'Rab', 'persentase_bar' => 30, 'is_active' => false],
            ['hari' => 'Kam', 'persentase_bar' => 85, 'is_active' => true],
            ['hari' => 'Jum', 'persentase_bar' => 50, 'is_active' => false],
            ['hari' => 'Sab', 'persentase_bar' => 70, 'is_active' => false],
            ['hari' => 'Ming', 'persentase_bar' => 90, 'is_active' => false],
        ];

        foreach ($donations as $data) {
            Donation::create($data);
        }

        // Data Cerita Terbaru
        $stories = [
            [
                'judul'     => 'Kesehatan untuk Semua',
                'deskripsi' => 'Bantuan medis telah disalurkan ke wilayah pelosok...',
                'image'     => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=100&auto=format&fit=crop&q=60'
            ],
            [
                'judul'     => 'Pendidikan Anak Desa',
                'deskripsi' => '200 paket alat tulis & sekolah diterima dengan senyum...',
                'image'     => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=100&auto=format&fit=crop&q=60'
            ],
            [
                'judul'     => 'Renovasi Panti Asuhan',
                'deskripsi' => 'Tahap akhir pengecatan dan perbaikan atap panti...',
                'image'     => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=100&auto=format&fit=crop&q=60'
            ],
        ];

        foreach ($stories as $story) {
            Story::create($story);
        }
    }
}