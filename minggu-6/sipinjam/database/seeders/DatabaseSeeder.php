<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo (semua password: password123)
        $admin = User::create([
            'name' => 'Afif Admin',
            'email' => 'admin@udacoding.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
            'department' => 'Operasional & Inventaris',
            'phone' => '0812-7000-0001',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $rani = User::create([
            'name' => 'Rani Staf',
            'email' => 'staf@udacoding.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMINJAM,
            'department' => 'Web Development',
            'phone' => '0812-7000-0002',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@udacoding.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMINJAM,
            'department' => 'UI/UX Design',
            'phone' => '0812-7000-0003',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $sinta = User::create([
            'name' => 'Sinta Rahmawati',
            'email' => 'sinta@udacoding.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_PEMINJAM,
            'department' => 'Multimedia & Event',
            'phone' => '0812-7000-0004',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // 2. Kategori Inventaris Kantor Udacoding
        $categoriesData = [
            ['name' => 'Laptop & Komputer', 'slug' => 'laptop-komputer', 'description' => 'Perangkat laptop kerja, monitor eksternal, dan workstation kantor.'],
            ['name' => 'Proyektor & Presentasi', 'slug' => 'proyektor-presentasi', 'description' => 'Proyektor ruang kelas, layar portable, dan pointer presentasi.'],
            ['name' => 'Kamera & Video', 'slug' => 'kamera-video', 'description' => 'Kamera mirrorless, lensa, tripod, dan lighting dokumentasi event.'],
            ['name' => 'Audio & Streaming', 'slug' => 'audio-streaming', 'description' => 'Mikrofon wireless, audio interface, dan perlengkapan webinar.'],
            ['name' => 'Aksesoris & Jaringan', 'slug' => 'aksesoris-jaringan', 'description' => 'Router portable, USB-C hub, kabel HDMI, dan perangkat pendukung.'],
        ];

        $categories = collect($categoriesData)->mapWithKeys(function (array $row) {
            $category = Category::create($row);

            return [$row['slug'] => $category];
        });

        // 3. 12 Barang Inventaris Realistis
        $itemsData = [
            ['cat' => 'laptop-komputer', 'name' => 'MacBook Pro M3 14"', 'condition' => 'baik', 'stock' => 4, 'description' => 'RAM 16GB, SSD 512GB, lengkap dengan charger MagSafe 70W.'],
            ['cat' => 'laptop-komputer', 'name' => 'Lenovo ThinkPad X1 Carbon Gen 11', 'condition' => 'baik', 'stock' => 5, 'description' => 'Core i7, RAM 16GB, cocok untuk pelatihan bootcamp dan presentasi klien.'],
            ['cat' => 'laptop-komputer', 'name' => 'Monitor Dell UltraSharp 27" 4K', 'condition' => 'baik', 'stock' => 3, 'description' => 'Monitor IPS USB-C untuk kebutuhan desain UI/UX dan coding.'],
            ['cat' => 'proyektor-presentasi', 'name' => 'Proyektor Epson EB-X500', 'condition' => 'baik', 'stock' => 3, 'description' => '3600 Lumens XGA, termasuk kabel HDMI 5 meter dan tas proyektor.'],
            ['cat' => 'proyektor-presentasi', 'name' => 'Logitech R500s Laser Presenter', 'condition' => 'baik', 'stock' => 6, 'description' => 'Clicker wireless Bluetooth + USB receiver untuk presentasi kelas.'],
            ['cat' => 'kamera-video', 'name' => 'Kamera Sony Alpha A7 IV + Kit 28-70mm', 'condition' => 'baik', 'stock' => 2, 'description' => 'Kamera full-frame untuk dokumentasi seminar, podcast, dan konten YouTube.'],
            ['cat' => 'kamera-video', 'name' => 'Tripod Manfrotto Compact Action', 'condition' => 'baik', 'stock' => 4, 'description' => 'Tripod aluminium ringan dengan quick-release plate.'],
            ['cat' => 'kamera-video', 'name' => 'Lighting LED Godox SL60W + Softbox', 'condition' => 'rusak_ringan', 'stock' => 2, 'description' => 'Lampu studio 60W daylight; pengunci stand agak longgar namun berfungsi normal.'],
            ['cat' => 'audio-streaming', 'name' => 'Mic Wireless Rode Wireless GO II', 'condition' => 'baik', 'stock' => 4, 'description' => 'Dual-channel wireless microphone lengkap dengan windscreen dan kabel TRS/USB-C.'],
            ['cat' => 'audio-streaming', 'name' => 'Audio Interface Focusrite Scarlett 2i2', 'condition' => 'baik', 'stock' => 2, 'description' => 'Interface rekaman podcast & live streaming 2 input XLR.'],
            ['cat' => 'aksesoris-jaringan', 'name' => 'Modem MiFi TP-Link M7350 4G', 'condition' => 'baik', 'stock' => 3, 'description' => 'Router Wi-Fi portable untuk backup koneksi internet saat acara luar kantor.'],
            ['cat' => 'aksesoris-jaringan', 'name' => 'USB-C Hub Anker 7-in-1 HDMI', 'condition' => 'baik', 'stock' => 8, 'description' => 'Adapter USB-C ke HDMI 4K, USB 3.0, SD Card, dan Power Delivery.'],
        ];

        $items = [];
        foreach ($itemsData as $index => $row) {
            $items[$index] = Item::create([
                'category_id' => $categories[$row['cat']]->id,
                'code' => Item::generateCode(),
                'name' => $row['name'],
                'condition' => $row['condition'],
                'stock' => $row['stock'],
                'description' => $row['description'],
            ]);
        }

        // Helper ringkas untuk membuat data peminjaman + detail barang
        $createLoan = function (array $attrs, array $borrowedItems) {
            $loan = Loan::create(array_merge([
                'loan_code' => Loan::generateLoanCode(),
            ], $attrs));

            foreach ($borrowedItems as [$itemIndex, $qty, $returnCond]) {
                LoanItem::create([
                    'loan_id' => $loan->id,
                    'item_id' => $itemIndex->id,
                    'quantity' => $qty,
                    'return_condition' => $returnCond,
                ]);
            }

            return $loan;
        };

        // 4. Transaksi 1: Dikembalikan tepat waktu (2 minggu lalu)
        $createLoan([
            'user_id' => $rani->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(18)->toDateString(),
            'planned_return_date' => now()->subDays(14)->toDateString(),
            'returned_at' => now()->subDays(14)->toDateString(),
            'status' => Loan::STATUS_DIKEMBALIKAN,
            'purpose' => 'Workshop Laravel Batch 15 di ruang kelas utama.',
            'admin_note' => 'Disetujui untuk kegiatan workshop.',
            'return_note' => 'Semua perangkat kembali lengkap dan bersih.',
        ], [
            [$items[3], 1, 'baik'], // Proyektor Epson
            [$items[4], 1, 'baik'], // Clicker Logitech
            [$items[11], 2, 'baik'], // USB-C Hub Anker
        ]);

        // 5. Transaksi 2: Dikembalikan (10 hari lalu)
        $createLoan([
            'user_id' => $sinta->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(12)->toDateString(),
            'planned_return_date' => now()->subDays(9)->toDateString(),
            'returned_at' => now()->subDays(9)->toDateString(),
            'status' => Loan::STATUS_DIKEMBALIKAN,
            'purpose' => 'Rekaman podcast Alumni Udacoding Episode 12.',
            'admin_note' => 'Pastikan baterai kamera diisi penuh sebelum dikembalikan.',
            'return_note' => 'Kamera dan mic kembali normal.',
        ], [
            [$items[5], 1, 'baik'], // Sony A7 IV
            [$items[6], 1, 'baik'], // Tripod Manfrotto
            [$items[8], 1, 'baik'], // Rode Wireless GO II
        ]);

        // 6. Transaksi 3: Dikembalikan (6 hari lalu)
        $createLoan([
            'user_id' => $budi->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(9)->toDateString(),
            'planned_return_date' => now()->subDays(6)->toDateString(),
            'returned_at' => now()->subDays(5)->toDateString(),
            'status' => Loan::STATUS_DIKEMBALIKAN,
            'purpose' => 'Presentasi prototipe desain ke klien di Batam Center.',
            'admin_note' => 'Disetujui.',
            'return_note' => 'Kembali dalam kondisi baik (terlambat 1 hari, sudah konfirmasi).',
        ], [
            [$items[0], 1, 'baik'], // MacBook Pro M3
            [$items[3], 1, 'baik'], // Proyektor Epson
            [$items[11], 1, 'baik'], // USB-C Hub
        ]);

        // 7. Transaksi 4: SEDANG DIPINJAM & TERLAMBAT 4 HARI (badge merah!)
        $createLoan([
            'user_id' => $sinta->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(8)->toDateString(),
            'planned_return_date' => now()->subDays(4)->toDateString(),
            'returned_at' => null,
            'status' => Loan::STATUS_DIPINJAM,
            'purpose' => 'Liputan video kunjungan industri dan wawancara mentor.',
            'admin_note' => 'Disetujui, harap kembalikan sebelum akhir pekan.',
        ], [
            [$items[5], 1, null], // Sony A7 IV
            [$items[8], 1, null], // Rode Wireless GO II
            [$items[6], 1, null], // Tripod
        ]);

        // 8. Transaksi 5: SEDANG DIPINJAM & TERLAMBAT 2 HARI (badge merah!)
        $createLoan([
            'user_id' => $budi->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(5)->toDateString(),
            'planned_return_date' => now()->subDays(2)->toDateString(),
            'returned_at' => null,
            'status' => Loan::STATUS_DIPINJAM,
            'purpose' => 'Sesi mentoring UI/UX dan usability testing peserta.',
            'admin_note' => 'Disetujui.',
        ], [
            [$items[0], 1, null], // MacBook Pro M3
            [$items[11], 1, null], // USB-C Hub
        ]);

        // 9. Transaksi 6: SEDANG DIPINJAM (aktif & belum terlambat)
        $createLoan([
            'user_id' => $rani->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDay()->toDateString(),
            'planned_return_date' => now()->addDays(3)->toDateString(),
            'returned_at' => null,
            'status' => Loan::STATUS_DIPINJAM,
            'purpose' => 'Demo aplikasi magang dan pelatihan internal tim web.',
            'admin_note' => 'Disetujui, stok proyektor masih tersedia.',
        ], [
            [$items[3], 1, null], // Proyektor Epson
            [$items[4], 1, null], // Clicker Logitech
        ]);

        // 10. Transaksi 7: MENUNGGU PERSETUJUAN (siap didemokan Setujui oleh Admin!)
        $createLoan([
            'user_id' => $rani->id,
            'approved_by' => null,
            'loan_date' => now()->toDateString(),
            'planned_return_date' => now()->addDays(4)->toDateString(),
            'returned_at' => null,
            'status' => Loan::STATUS_MENUNGGU,
            'purpose' => 'Kebutuhan live coding kelas PHP & Laravel di ruang training B.',
        ], [
            [$items[1], 1, null], // ThinkPad X1
            [$items[11], 1, null], // USB-C Hub
        ]);

        // 11. Transaksi 8: MENUNGGU PERSETUJUAN (siap didemokan Tolak / Setujui)
        $createLoan([
            'user_id' => $budi->id,
            'approved_by' => null,
            'loan_date' => now()->toDateString(),
            'planned_return_date' => now()->addDays(2)->toDateString(),
            'returned_at' => null,
            'status' => Loan::STATUS_MENUNGGU,
            'purpose' => 'Backup koneksi dan audio saat webinar publik Udacoding.',
        ], [
            [$items[10], 1, null], // MiFi TP-Link
            [$items[9], 1, null], // Focusrite Scarlett
        ]);

        // 12. Transaksi 9: DITOLAK
        $createLoan([
            'user_id' => $sinta->id,
            'approved_by' => $admin->id,
            'loan_date' => now()->subDays(7)->toDateString(),
            'planned_return_date' => now()->subDays(5)->toDateString(),
            'returned_at' => null,
            'status' => Loan::STATUS_DITOLAK,
            'purpose' => 'Pinjam monitor untuk kegiatan luar kota.',
            'admin_note' => 'Monitor 27 inci hanya diperbolehkan untuk pemakaian di lingkungan kantor.',
        ], [
            [$items[2], 1, null], // Monitor Dell
        ]);
    }
}
