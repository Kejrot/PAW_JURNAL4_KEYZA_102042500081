<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // TODO 8: Tambahkan minimal 2 mata kuliah lagi dengan semester berbeda, 1 mahasiswa tambahan, 2 tugas, dan contoh data submission
        // 6. Mahasiswa Tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'siti@celoe.test'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 7. Dua Mata Kuliah Tambahan (semester berbeda)
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF302'],
            [
                'nama_mk' => 'Basis Data',
                'deskripsi' => 'Mempelajari perancangan basis data relasional, normalisasi, SQL, dan implementasi menggunakan MySQL.',
                'sks' => 3,
                'semester' => 'Genap 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF303'],
            [
                'nama_mk' => 'Pemrograman Berorientasi Objek',
                'deskripsi' => 'Konsep OOP menggunakan Java: class, object, inheritance, polymorphism, dan encapsulation.',
                'sks' => 3,
                'semester' => 'Ganjil 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        // 8. Pendaftaran Mahasiswa (approved, pending, dan rejected)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);
        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'pending'],
        ]);
        $course3->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'rejected'],
        ]);

        // 9. Dua Tugas
        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Membuat CRUD Sederhana dengan Laravel'],
            [
                'deskripsi' => 'Buatlah aplikasi CRUD sederhana menggunakan Laravel. Jelaskan struktur route, controller, model, dan view yang Anda gunakan.',
                'deadline' => now()->addDays(7),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Normalisasi Basis Data'],
            [
                'deskripsi' => 'Lakukan normalisasi dari bentuk 1NF sampai 3NF pada studi kasus sistem akademik. Sertakan tabel hasil akhir.',
                'deadline' => now()->subDays(2), // sudah lewat, untuk menguji status overdue
            ]
        );

        // 10. Contoh Submission (sudah dinilai, perlu perbaikan, belum dinilai)
        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Saya membuat CRUD data buku. Route memakai Route::resource, controller BukuController menangani store, update, dan destroy, dan validasi dilakukan lewat $request->validate().',
                'submitted_at' => now()->subDay(),
                'nilai' => 85,
                'catatan_dosen' => 'Struktur sudah baik. Tambahkan penjelasan relasi antar model pada pengumpulan berikutnya.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'CRUD saya menggunakan satu tabel produk dengan view Blade sederhana.',
                'submitted_at' => now()->subHours(5),
                'nilai' => 60,
                'catatan_dosen' => 'Penjelasan terlalu singkat. Lengkapi dengan alur request dan validasi.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Tabel awal dipecah menjadi mahasiswa, mata_kuliah, dan krs untuk menghilangkan ketergantungan transitif sampai 3NF.',
                'submitted_at' => now()->subDays(3),
                // nilai dan catatan_dosen sengaja kosong: status "Belum Dinilai"
            ]
        );
    }
}