<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KnownError;
use Carbon\Carbon;

class KnownErrorSeeder extends Seeder
{
    public function run()
    {
        // Data 1
        KnownError::create([
            'error_code' => KnownError::generateErrorCode(),
            'title' => 'Aplikasi sering timeout saat export laporan PDF.',
            'description' => 'Aplikasi mengalami timeout jika user mengekspor PDF dalam jumlah data lebih dari 10.000 baris.',
            'category' => 'Software',      // TAMBAHAN BARU
            'subcategory' => 'Application',// TAMBAHAN BARU
            'impact' => 'High',
            'status' => 'published',
            'created_at' => Carbon::now(),
        ]);

        // Data 2
        KnownError::create([
            'error_code' => KnownError::generateErrorCode(),
            'title' => 'Gagal login (Error 500) karakter khusus.',
            'description' => 'Gagal login dan muncul Error 500 jika pengguna menggunakan karakter khusus (&, *, #) pada password.',
            'workaround' => 'Minta user menggunakan fitur Lupa Password dan membuat sandi tanpa karakter khusus tersebut sementara waktu.',
            'category' => 'Hardware',      // TAMBAHAN BARU
            'subcategory' => 'Laptop',     // TAMBAHAN BARU
            'impact' => 'Medium',
            'status' => 'published',
            'created_at' => Carbon::now()->subDays(2),
        ]);

        // Data 3
        KnownError::create([
            'error_code' => KnownError::generateErrorCode(),
            'title' => 'Notifikasi email delay 15 menit.',
            'root_cause' => 'Antrian job service di server mail menumpuk.',
            'category' => 'Network',       // TAMBAHAN BARU
            'subcategory' => 'WiFi',       // TAMBAHAN BARU
            'impact' => 'Low',
            'status' => 'draft',
            'created_at' => Carbon::now()->subDays(5),
        ]);
    }
}