<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kos;
use App\Models\Kamar;
use App\Models\PengajuanSewa;
use App\Models\Pembayaran;
use App\Models\MetodePembayaran;
use Illuminate\Support\Facades\Hash;

class ComprehensiveSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Memulai seed data...');

        // ==================== ADMIN ====================
        $this->command->info('Membuat akun Admin...');
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@findkos.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // ==================== PEMILIK KOST ====================
        $this->command->info('Membuat akun Pemilik Kost...');

        $pemilikData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'pemilik1@findkos.com',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 10, Lohbener, Indramayu',
                'tanggal_lahir' => '1985-05-15',
                'status_verifikasi' => 'disetujui',
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'pemilik2@findkos.com',
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Sudirman No. 25, Lohbener, Indramayu',
                'tanggal_lahir' => '1990-08-20',
                'status_verifikasi' => 'disetujui',
            ],
            [
                'name' => 'Ahmad Hidayat',
                'email' => 'pemilik3@findkos.com',
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Ahmad Yani No. 5, Lohbener, Indramayu',
                'tanggal_lahir' => '1988-03-10',
                'status_verifikasi' => 'disetujui',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'pemilik4@findkos.com',
                'no_hp' => '081234567893',
                'alamat' => 'Jl. Diponegoro No. 12, Lohbener, Indramayu',
                'tanggal_lahir' => '1992-11-25',
                'status_verifikasi' => 'pending',
            ],
            [
                'name' => 'Rudi Hermawan',
                'email' => 'pemilik5@findkos.com',
                'no_hp' => '081234567894',
                'alamat' => 'Jl. Gatot Subroto No. 8, Lohbener, Indramayu',
                'tanggal_lahir' => '1987-07-03',
                'status_verifikasi' => 'ditolak',
                'verifikasi_catatan' => 'Foto KTP tidak jelas, silakan upload ulang dengan foto yang lebih jelas.',
            ],
        ];

        $pemilikUsers = collect();
        foreach ($pemilikData as $data) {
            $pemilikUsers->push(User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
                'status' => 'aktif',
                'foto_ktp' => 'ktp/sample-ktp.jpg',
                'selfie_ktp' => 'ktp/sample-selfie.jpg',
                'status_verifikasi' => $data['status_verifikasi'],
                'verifikasi_catatan' => $data['verifikasi_catatan'] ?? null,
            ]));
        }

        // ==================== PENYEWA ====================
        $this->command->info('Membuat akun Penyewa...');

        $penyewaData = [
            ['name' => 'Andi Pratama', 'email' => 'penyewa1@findkos.com', 'no_hp' => '085123456780'],
            ['name' => 'Maya Putri', 'email' => 'penyewa2@findkos.com', 'no_hp' => '085123456781'],
            ['name' => 'Rizki Ramadhan', 'email' => 'penyewa3@findkos.com', 'no_hp' => '085123456782'],
            ['name' => 'Putri Maharani', 'email' => 'penyewa4@findkos.com', 'no_hp' => '085123456783'],
            ['name' => 'Fajar Nugroho', 'email' => 'penyewa5@findkos.com', 'no_hp' => '085123456784'],
            ['name' => 'Lisa Anggraini', 'email' => 'penyewa6@findkos.com', 'no_hp' => '085123456785'],
            ['name' => 'Dimas Saputra', 'email' => 'penyewa7@findkos.com', 'no_hp' => '085123456786'],
            ['name' => 'Rina Wulandari', 'email' => 'penyewa8@findkos.com', 'no_hp' => '085123456787'],
        ];

        $penyewaUsers = collect();
        foreach ($penyewaData as $data) {
            $penyewaUsers->push(User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'],
                'password' => Hash::make('password123'),
                'role' => 'penyewa',
                'status' => 'aktif',
            ]));
        }

        // ==================== KOST & KAMAR ====================
        $this->command->info('Membuat data Kost dan Kamar...');

        $namaKosList = [
            'Kos Putra Harmoni', 'Kos Putri Melati', 'Kos Campur Bahagia',
            'Kos Putra Sejahtera', 'Kos Putri Damai', 'Kos Campur Sentosa',
            'Kos Putra Makmur', 'Kos Putri Lestari', 'Kos Campur Amanah',
        ];

        $tipeKosList = ['Putra', 'Putri', 'Campur'];
        $fasilitasKos = ['Wifi', 'Parkir', 'CCTV', 'Dapur', 'Mushola'];
        $fasilitasKamar = ['Kasur', 'Lemari', 'Meja Belajar', 'Kamar Mandi Dalam', 'AC'];

        $allKos = collect();
        $allKamar = collect();

        // Hanya buat kost untuk pemilik yang terverifikasi
        $verifiedPemilik = $pemilikUsers->where('status_verifikasi', 'disetujui');

        foreach ($verifiedPemilik as $pemilik) {
            $jumlahKos = rand(2, 3);
            for ($i = 1; $i <= $jumlahKos; $i++) {
                $namaKos = $namaKosList[array_rand($namaKosList)] . ' ' . $i;
                $tipeKos = $tipeKosList[array_rand($tipeKosList)];

                $kos = Kos::create([
                    'user_id' => $pemilik->id,
                    'nama_kos' => $namaKos,
                    'lokasi' => 'Jl. ' . fake()->streetName() . ' No. ' . rand(1, 50) . ', Lohbener, Indramayu',
                    'latitude' => '-6.' . rand(300000, 450000),
                    'longitude' => '108.' . rand(200000, 300000),
                    'tipe_kos' => $tipeKos,
                    'deskripsi' => 'Kos ' . $tipeKos . ' yang nyaman dan aman di wilayah Lohbener. Fasilitas lengkap dengan harga terjangkau.',
                    'fasilitas' => collect($fasilitasKos)->shuffle()->take(rand(3, 5))->values()->all(),
                    'foto' => [],
                    'status' => 'disetujui',
                    'tanggal_verifikasi' => now()->subDays(rand(1, 30)),
                    'is_read' => true,
                    'agreed_terms' => true,
                    'edit_request_status' => 'tidak_ada',
                ]);

                $allKos->push($kos);

                // Buat kamar
                $jumlahKamar = rand(3, 5);
                for ($k = 1; $k <= $jumlahKamar; $k++) {
                    $tipeHarga = fake()->randomElement(['bulanan', 'bulanan', 'bulanan', 'tahunan']);
                    $harga = $tipeHarga === 'bulanan'
                        ? fake()->randomElement([450000, 550000, 650000, 750000, 850000])
                        : fake()->randomElement([5400000, 6600000, 7800000, 9000000, 10200000]);

                    $kamar = Kamar::create([
                        'kos_id' => $kos->id,
                        'nama_kamar' => 'Kamar ' . chr(64 + $k),
                        'deskripsi' => 'Kamar nyaman dengan fasilitas lengkap',
                        'harga' => $harga,
                        'tipe_harga' => $tipeHarga,
                        'status' => 'tersedia',
                        'foto' => [],
                        'fasilitas' => collect($fasilitasKamar)->shuffle()->take(rand(2, 4))->values()->all(),
                    ]);

                    $allKamar->push($kamar);
                }
            }
        }

        // ==================== METODE PEMBAYARAN ====================
        $this->command->info('Membuat Metode Pembayaran...');

        $metodeList = [];
        foreach ($verifiedPemilik as $pemilik) {
            $metode = MetodePembayaran::create([
                'user_id' => $pemilik->id,
                'nama_metode' => 'Bank BCA',
                'atas_nama' => $pemilik->name,
                'no_rekening' => '1234' . rand(100000, 999999),
                'gambar' => null,
                'status' => 'aktif',
            ]);
            $metodeList[] = $metode;

            $metode2 = MetodePembayaran::create([
                'user_id' => $pemilik->id,
                'nama_metode' => 'Bank Mandiri',
                'atas_nama' => $pemilik->name,
                'no_rekening' => '5678' . rand(100000, 999999),
                'gambar' => null,
                'status' => 'aktif',
            ]);
            $metodeList[] = $metode2;
        }

        // ==================== PENGAJUAN SEWA ====================
        $this->command->info('Membuat data Pengajuan Sewa...');

        $statusList = ['menunggu', 'disetujui', 'ditolak', 'aktif', 'selesai'];
        $pengajuanList = collect();

        foreach ($penyewaUsers as $penyewa) {
            $jumlahPengajuan = rand(1, 3);
            $usedKamarIds = [];

            for ($p = 0; $p < $jumlahPengajuan; $p++) {
                // Pilih kamar yang belum dipakai
                $availableKamar = $allKamar->filter(function ($kamar) use ($usedKamarIds) {
                    return !in_array($kamar->id, $usedKamarIds);
                });

                if ($availableKamar->isEmpty()) break;

                $kamar = $availableKamar->random();
                $usedKamarIds[] = $kamar->id;
                $kos = $kamar->kos;

                $status = $statusList[array_rand($statusList)];
                $durasi = rand(1, 12);
                $tanggalMulai = fake()->dateTimeBetween('-6 months', '+1 month');
                $totalBayar = $kamar->tipe_harga === 'tahunan'
                    ? ($kamar->harga / 12) * $durasi
                    : $kamar->harga * $durasi;

                $pengajuan = PengajuanSewa::create([
                    'user_id' => $penyewa->id,
                    'kos_id' => $kos->id,
                    'kamar_id' => $kamar->id,
                    'tanggal_mulai' => $tanggalMulai,
                    'durasi' => $durasi,
                    'status' => $status,
                    'jenis_pengajuan' => 'sewa_baru',
                    'total_bayar' => $totalBayar,
                    'alasan' => $status === 'ditolak' ? 'Kamar sudah terisi' : null,
                    'is_read' => true,
                    'status_notif' => 1,
                ]);

                $pengajuanList->push($pengajuan);

                // Update status kamar jika aktif
                if ($status === 'aktif') {
                    $kamar->update(['status' => 'terisi']);
                }
            }
        }

        // ==================== PEMBAYARAN ====================
        $this->command->info('Membuat data Pembayaran...');

        $pembayaranStatusList = ['menunggu', 'dikonfirmasi', 'ditolak'];

        foreach ($pengajuanList as $pengajuan) {
            // Hanya buat pembayaran untuk pengajuan yang disetujui atau aktif
            if (in_array($pengajuan->status, ['disetujui', 'aktif', 'selesai'])) {
                $metode = $metodeList[array_rand($metodeList)];
                $status = $pembayaranStatusList[array_rand($pembayaranStatusList)];

                // Jika pengajuan aktif, pastikan ada pembayaran dikonfirmasi
                if ($pengajuan->status === 'aktif') {
                    $status = 'dikonfirmasi';
                }

                Pembayaran::create([
                    'pengajuan_sewa_id' => $pengajuan->id,
                    'metode_id' => $metode->id,
                    'bukti' => 'bukti/bukti-transfer-' . rand(1, 100) . '.jpg',
                    'durasi_tagihan' => rand(1, 3),
                    'nominal_tagihan' => $pengajuan->total_bayar,
                    'status' => $status,
                    'status_notif' => 1,
                    'is_read' => true,
                    'alasan' => $status === 'ditolak' ? 'Bukti transfer tidak jelas' : null,
                ]);
            }
        }

        // ==================== REKOMENDASI TESTING ====================
        $this->command->info('Menambahkan data testing rekomendasi...');

        $pemilikRekom = User::firstOrCreate(
            ['email' => 'pemilik.rekom@findkos.com'],
            [
                'name' => 'Pemilik Rekomendasi',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
                'status' => 'aktif',
                'status_verifikasi' => 'disetujui',
                'foto_ktp' => 'ktp/sample-ktp.jpg',
                'selfie_ktp' => 'ktp/sample-selfie.jpg',
            ]
        );

        $lokasiList = ['Lohbener', 'Indramayu', 'Karangampel', 'Haurgeulis'];
        $tipeList = ['Putra', 'Putri', 'Campur'];

        for ($i = 1; $i <= 15; $i++) {
            $tipe = $tipeList[array_rand($tipeList)];
            $lokasi = $lokasiList[array_rand($lokasiList)];

            $kosRekom = Kos::create([
                'user_id' => $pemilikRekom->id,
                'nama_kos' => 'Kos Rekomendasi ' . $tipe . ' ' . $i,
                'lokasi' => 'Jl. Rekomendasi No. ' . $i . ', ' . $lokasi,
                'latitude' => '-6.' . rand(300000, 450000),
                'longitude' => '108.' . rand(200000, 300000),
                'tipe_kos' => $tipe,
                'deskripsi' => 'Kos ' . $tipe . ' yang sangat nyaman di ' . $lokasi,
                'fasilitas' => collect($fasilitasKos)->shuffle()->take(rand(3, 5))->values()->all(),
                'foto' => [],
                'status' => 'disetujui',
                'tanggal_verifikasi' => now(),
                'is_read' => true,
                'agreed_terms' => true,
                'edit_request_status' => 'tidak_ada',
            ]);

            for ($k = 1; $k <= rand(2, 4); $k++) {
                $tipeHarga = fake()->randomElement(['bulanan', 'tahunan']);
                $harga = $tipeHarga === 'bulanan'
                    ? fake()->randomElement([500000, 600000, 700000, 800000])
                    : fake()->randomElement([6000000, 7200000, 8400000, 9600000]);

                Kamar::create([
                    'kos_id' => $kosRekom->id,
                    'nama_kamar' => 'Kamar ' . chr(64 + $k),
                    'deskripsi' => 'Kamar nyaman tipe ' . $tipeHarga,
                    'harga' => $harga,
                    'tipe_harga' => $tipeHarga,
                    'status' => 'tersedia',
                    'foto' => [],
                    'fasilitas' => collect($fasilitasKamar)->shuffle()->take(rand(2, 4))->values()->all(),
                ]);
            }
        }

        $this->command->info('Seed data berhasil dibuat!');

        // ==================== RINGKASAN ====================
        $this->command->newLine();
        $this->command->info('=== RINGKASAN DATA ===');
        $this->command->info('Admin: 1 akun (admin@findkos.com)');
        $this->command->info('Pemilik: 5 akun (pemilik1-5@findkos.com)');
        $this->command->info('Penyewa: 8 akun (penyewa1-8@findkos.com)');
        $this->command->info('Kos: ' . Kos::count() . ' data');
        $this->command->info('Kamar: ' . Kamar::count() . ' data');
        $this->command->info('Pengajuan Sewa: ' . PengajuanSewa::count() . ' data');
        $this->command->info('Pembayaran: ' . Pembayaran::count() . ' data');
        $this->command->info('Metode Pembayaran: ' . MetodePembayaran::count() . ' data');
        $this->command->newLine();
        $this->command->info('Password semua akun: password123');
    }
}
