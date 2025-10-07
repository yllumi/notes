<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NotesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'Catatan Pertama',
                'content' => 'Ini adalah catatan pertama saya dalam aplikasi notes. Aplikasi ini dibuat menggunakan CodeIgniter 4 dengan pattern MVC.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Daftar Belanja',
                'content' => "Daftar belanja minggu ini:\n- Beras 5kg\n- Minyak goreng 2 botol\n- Gula pasir 1kg\n- Telur 1 kg\n- Sayuran segar\n- Buah-buahan",
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Rencana Liburan',
                'content' => "Rencana liburan akhir tahun:\n\n1. Kunjungi Pantai Parangtritis\n2. Explore Malioboro Street\n3. Wisata kuliner gudeg dan bakpia\n4. Foto-foto di Taman Sari\n\nBudget: Rp 2.000.000\nDurasi: 3 hari 2 malam",
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Tips Programming',
                'content' => "Tips untuk menjadi programmer yang baik:\n\n• Selalu belajar teknologi baru\n• Praktek coding setiap hari\n• Baca dokumentasi dengan teliti\n• Bergabung dengan komunitas developer\n• Jangan takut bertanya dan berbagi ilmu\n• Version control adalah wajib (Git)\n• Clean code is readable code",
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data using model
        $noteModel = new \App\Models\NoteModel();
        foreach ($data as $note) {
            $noteModel->insert($note);
        }
    }
}
