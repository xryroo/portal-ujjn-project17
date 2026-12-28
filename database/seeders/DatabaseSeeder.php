<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Default (aman dijalankan berulang)
        User::updateOrCreate(
            ['email' => 'admin@ujjn.ac.id'],
            [
                'name' => 'Admin UJJN',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. 4 Kategori FAQ Utama
        $categoriesData = [
            [
                'name' => 'Pendaftaran',
                'slug' => 'pendaftaran',
                'description' => 'Informasi jalur masuk, dokumen persyaratan, RPL/alih kredit, dan pengakuan ijazah.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Pembayaran UKT',
                'slug' => 'pembayaran-ukt',
                'description' => 'Rincian UKT per semester, metode pembayaran resmi, tenggat waktu, dan beasiswa.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Perkuliahan & LMS',
                'slug' => 'perkuliahan-lms',
                'description' => 'Fleksibilitas kuliah sambil bekerja, akses LMS 24/7, dan jadwal Tutorial Online.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Ujian Daring',
                'slug' => 'ujian-daring',
                'description' => 'Teknis pelaksanaan UTS/UAS daring, penanganan gangguan internet, dan ujian susulan.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cat) {
            $record = FaqCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'sort_order' => $cat['sort_order'],
                    'is_active' => $cat['is_active'],
                ]
            );
            $categoryMap[$cat['slug']] = $record->id;
        }

        // 3. 12 Pertanyaan FAQ Realistis (sesuai index.html)
        $faqsData = [
            [
                'category_slug' => 'pendaftaran',
                'question' => 'Bagaimana alur pendaftaran mahasiswa baru di UJJN?',
                'answer' => 'Pendaftaran dilakukan 100% secara daring melalui portal admisi UJJN. Calon mahasiswa cukup membuat akun, mengunggah pindaian ijazah SMA/SMK/MA sederajat dan KTP, memilih program studi yang diminati, lalu menyelesaikan registrasi tanpa perlu tes tulis tatap muka atau datang ke kampus.',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'category_slug' => 'pendaftaran',
                'question' => 'Apakah lulusan D3 atau mahasiswa pindahan dapat mengajukan alih kredit (RPL)?',
                'answer' => 'Ya, UJJN menerima jalur Rekognisi Pembelajaran Lampau (RPL) dan alih kredit dari perguruan tinggi terakreditasi. Calon mahasiswa cukup melampirkan transkrip nilai resmi dan ijazah/surat keterangan pindah saat pendaftaran agar tim akademik dapat memetakan mata kuliah yang diakui.',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'category_slug' => 'pendaftaran',
                'question' => 'Apakah ijazah lulusan UJJN diakui secara nasional dan terdaftar di PDDikti?',
                'answer' => 'Benar. Seluruh program studi di UJJN terdaftar resmi di Pangkalan Data Pendidikan Tinggi (PDDikti) dan terakreditasi nasional. Ijazah yang diterbitkan memiliki kedudukan hukum yang setara dengan perguruan tinggi tatap muka untuk melamar pekerjaan, CPNS, maupun studi lanjut.',
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'category_slug' => 'pembayaran-ukt',
                'question' => 'Berapa besaran UKT per semester dan metode pembayaran apa saja yang tersedia?',
                'answer' => 'Biaya UKT bersifat tetap per semester mulai dari Rp1.850.000 untuk jenjang D3/S1 tanpa uang pangkal dan tanpa biaya gedung. Pembayaran dapat dilakukan melalui Virtual Account bank nasional (BRI, BNI, Mandiri, BCA), transfer antarbank, maupun gerai ritel mitra resmi UJJN.',
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'category_slug' => 'pembayaran-ukt',
                'question' => 'Kapan batas akhir pembayaran UKT dan apakah tersedia skema cicilan?',
                'answer' => 'Pembayaran UKT dibuka hingga dua minggu sebelum masa perkuliahan dimulai sesuai kalender akademik. Mahasiswa aktif yang membutuhkan keringanan dapat mengajukan skema cicilan 2 tahap melalui menu Layanan Keuangan sebelum masa registrasi berakhir.',
                'sort_order' => 5,
                'is_published' => true,
            ],
            [
                'category_slug' => 'pembayaran-ukt',
                'question' => 'Apakah UJJN menyediakan program beasiswa bagi mahasiswa baru maupun aktif?',
                'answer' => 'Ya, UJJN menyediakan Beasiswa Prestasi Daerah 3T, Beasiswa KIP Kuliah, serta potongan UKT bagi mahasiswa berprestasi akademik dengan IPK minimal 3,75. Informasi jadwal pembukaan beasiswa diumumkan secara rutin pada bagian Berita & Pengumuman.',
                'sort_order' => 6,
                'is_published' => true,
            ],
            [
                'category_slug' => 'perkuliahan-lms',
                'question' => 'Apakah perkuliahan di LMS bisa diikuti sambil bekerja penuh waktu?',
                'answer' => 'Sangat bisa. Seluruh modul ajar, video materi, dan forum diskusi tersedia 24/7 di LMS sehingga Anda bebas mengatur jam belajar sendiri. Sesi Tutorial Online langsung bersama dosen umumnya dijadwalkan pada malam hari (pukul 19.00 WIB) atau akhir pekan dan selalu tersedia rekamannya.',
                'sort_order' => 7,
                'is_published' => true,
            ],
            [
                'category_slug' => 'perkuliahan-lms',
                'question' => 'Bagaimana jika saya mengalami kendala login atau lupa kata sandi akun LMS?',
                'answer' => 'Anda dapat mengeklik tautan "Lupa Kata Sandi" pada halaman masuk LMS untuk menerima tautan pengaturan ulang ke email mahasiswa resmi (@student.ujjn.ac.id). Jika masih terkendala, hubungi Helpdesk UJJN dengan menyertakan NIM dan tangkapan layar pesan galat.',
                'sort_order' => 8,
                'is_published' => true,
            ],
            [
                'category_slug' => 'perkuliahan-lms',
                'question' => 'Apakah kehadiran pada sesi Tutorial Online (Tuton) bersifat wajib?',
                'answer' => 'Partisipasi aktif dalam diskusi mingguan dan pengumpulan tugas di LMS memiliki bobot penilaian hingga 40% dari nilai akhir mata kuliah. Apabila berhalangan hadir pada sesi tatap muka virtual langsung, mahasiswa tetap dapat menyimak rekaman kelas dan menanggapi topik diskusi pada pekan yang sama.',
                'sort_order' => 9,
                'is_published' => true,
            ],
            [
                'category_slug' => 'ujian-daring',
                'question' => 'Bagaimana teknis pelaksanaan Ujian Tengah & Akhir Semester (UTS/UAS) secara daring?',
                'answer' => 'Ujian dilaksanakan melalui sistem ujian daring terenkripsi UJJN dengan verifikasi identitas menggunakan kamera perangkat dan penjadwalan sesi fleksibel selama masa ujian berlangsung. Mahasiswa cukup menyiapkan laptop/komputer dengan peramban terbaru serta koneksi internet yang stabil.',
                'sort_order' => 10,
                'is_published' => true,
            ],
            [
                'category_slug' => 'ujian-daring',
                'question' => 'Apa yang harus dilakukan jika koneksi internet terputus saat ujian berlangsung?',
                'answer' => 'Sistem ujian UJJN menyimpan setiap jawaban secara otomatis setiap 15 detik. Jika koneksi terputus sementara, Anda dapat masuk kembali selama sisa waktu sesi ujian masih tersedia dan melanjutkan soal terakhir tanpa kehilangan jawaban sebelumnya. Segera laporkan ke pengawas daring bila gangguan melebihi 10 menit.',
                'sort_order' => 11,
                'is_published' => true,
            ],
            [
                'category_slug' => 'ujian-daring',
                'question' => 'Apakah tersedia jadwal ujian susulan bagi mahasiswa yang berhalangan darurat?',
                'answer' => 'Ya, mahasiswa yang tidak dapat mengikuti ujian utama karena sakit (dengan surat keterangan dokter), tugas dinas mendesak, atau bencana alam dapat mengajukan ujian susulan melalui portal akademik paling lambat 3 hari kerja setelah jadwal ujian mata kuliah terkait.',
                'sort_order' => 12,
                'is_published' => true,
            ],
        ];

        foreach ($faqsData as $faq) {
            $categoryId = $categoryMap[$faq['category_slug']];

            Faq::updateOrCreate(
                [
                    'faq_category_id' => $categoryId,
                    'question' => $faq['question'],
                ],
                [
                    'answer' => $faq['answer'],
                    'sort_order' => $faq['sort_order'],
                    'is_published' => $faq['is_published'],
                ]
            );
        }
    }
}
