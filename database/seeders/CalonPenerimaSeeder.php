<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CalonPenerima;
use App\Models\Periode;
use App\Models\User;
use Carbon\Carbon;

class CalonPenerimaSeeder extends Seeder
{
    // Data wilayah Indonesia
    private $kecamatanData = [
        // Jakarta
        ['Jakarta Pusat', 'Gambir', 'DKI Jakarta'],
        ['Jakarta Pusat', 'Tanah Abang', 'DKI Jakarta'],
        ['Jakarta Pusat', 'Menteng', 'DKI Jakarta'],
        ['Jakarta Utara', 'Tanjung Priok', 'DKI Jakarta'],
        ['Jakarta Utara', 'Koja', 'DKI Jakarta'],
        ['Jakarta Barat', 'Kebon Jeruk', 'DKI Jakarta'],
        ['Jakarta Barat', 'Palmerah', 'DKI Jakarta'],
        ['Jakarta Selatan', 'Kebayoran Baru', 'DKI Jakarta'],
        ['Jakarta Selatan', 'Setiabudi', 'DKI Jakarta'],
        ['Jakarta Timur', 'Cipayung', 'DKI Jakarta'],
        ['Jakarta Timur', 'Kramat Jati', 'DKI Jakarta'],
        
        // Jawa Barat
        ['Bandung', 'Coblong', 'Jawa Barat'],
        ['Bandung', 'Sukajadi', 'Jawa Barat'],
        ['Bogor', 'Bogor Tengah', 'Jawa Barat'],
        ['Bogor', 'Bogor Barat', 'Jawa Barat'],
        ['Depok', 'Sawangan', 'Jawa Barat'],
        ['Depok', 'Beji', 'Jawa Barat'],
        ['Bekasi', 'Bekasi Timur', 'Jawa Barat'],
        ['Bekasi', 'Bekasi Selatan', 'Jawa Barat'],
        ['Cimahi', 'Cimahi Tengah', 'Jawa Barat'],
        
        // Jawa Tengah
        ['Semarang', 'Semarang Tengah', 'Jawa Tengah'],
        ['Semarang', 'Semarang Timur', 'Jawa Tengah'],
        ['Surakarta', 'Laweyan', 'Jawa Tengah'],
        ['Surakarta', 'Serengan', 'Jawa Tengah'],
        ['Magelang', 'Magelang Tengah', 'Jawa Tengah'],
        ['Tegal', 'Tegal Barat', 'Jawa Tengah'],
        ['Pekalongan', 'Pekalongan Barat', 'Jawa Tengah'],
        
        // Jawa Timur
        ['Surabaya', 'Surabaya Pusat', 'Jawa Timur'],
        ['Surabaya', 'Surabaya Barat', 'Jawa Timur'],
        ['Malang', 'Klojen', 'Jawa Timur'],
        ['Malang', 'Blimbing', 'Jawa Timur'],
        ['Sidoarjo', 'Sidoarjo', 'Jawa Timur'],
        ['Mojokerto', 'Mojokerto', 'Jawa Timur'],
        ['Pasuruan', 'Pasuruan', 'Jawa Timur'],
        
        // Sumatera Utara
        ['Medan', 'Medan Polonia', 'Sumatera Utara'],
        ['Medan', 'Medan Barat', 'Sumatera Utara'],
        ['Binjai', 'Binjai Kota', 'Sumatera Utara'],
        ['Pematang Siantar', 'Siantar Barat', 'Sumatera Utara'],
        
        // Bali
        ['Denpasar', 'Denpasar Barat', 'Bali'],
        ['Denpasar', 'Denpasar Timur', 'Bali'],
        ['Badung', 'Kuta', 'Bali'],
        ['Gianyar', 'Gianyar', 'Bali'],
        
        // Kalimantan Timur
        ['Samarinda', 'Samarinda Ulu', 'Kalimantan Timur'],
        ['Samarinda', 'Samarinda Ilir', 'Kalimantan Timur'],
        ['Balikpapan', 'Balikpapan Timur', 'Kalimantan Timur'],
        ['Balikpapan', 'Balikpapan Barat', 'Kalimantan Timur'],
        
        // Sulawesi Selatan
        ['Makassar', 'Makassar', 'Sulawesi Selatan'],
        ['Makassar', 'Ujung Pandang', 'Sulawesi Selatan'],
        ['Gowa', 'Somba Opu', 'Sulawesi Selatan'],
    ];

    // Data nama Indonesia yang umum
    private $namaDepan = [
        'Ahmad', 'Budi', 'Cahyo', 'Dedi', 'Eko', 'Fajar', 'Gunawan', 'Hadi', 'Irwan', 'Joko', 
        'Kurniawan', 'Lukman', 'Mulyadi', 'Nugroho', 'Oman', 'Prasetyo', 'Rahmat', 'Surya', 'Teguh', 'Wahyudi',
        'Yanto', 'Zainal', 'Abdul', 'Bambang', 'Dwi', 'Endang', 'Farhan', 'Hari', 'Imam', 'Junaedi'
    ];

    private $namaBelakang = [
        'Santoso', 'Wijaya', 'Prasetyo', 'Saputra', 'Setiawan', 'Kusuma', 'Hidayat', 'Wibowo', 'Yulianto', 'Siregar',
        'Nasution', 'Simanjuntak', 'Sihombing', 'Situmorang', 'Lubis', 'Harahap', 'Saragih', 'Purba', 'Siahaan', 'Nainggolan',
        'Ginting', 'Tarigan', 'Sembiring', 'Peranginangin', 'Barus', 'Manik', 'Sinaga', 'Sirait', 'Panggabean', 'Hutagalung'
    ];

    // Data nama jalan/kelurahan
    private $jalan = [
        'Jl. Merdeka', 'Jl. Sudirman', 'Jl. Gatot Subroto', 'Jl. Thamrin', 'Jl. Pahlawan', 'Jl. Diponegoro',
        'Jl. A. Yani', 'Jl. Veteran', 'Jl. Kebon Sirih', 'Jl. Gajah Mada', 'Jl. Hayam Wuruk', 'Jl. Mangga Besar',
        'Jl. Cikini', 'Jl. Salemba', 'Jl. Matraman', 'Jl. Tebet', 'Jl. Kuningan', 'Jl. Rasuna Said',
        'Jl. Wolter Monginsidi', 'Jl. S. Parman', 'Jl. Letjen S. Parman', 'Jl. Kyai Tapa', 'Jl. Daan Mogot',
        'Jl. Raya Ciledug', 'Jl. Ciputat Raya', 'Jl. TB Simatupang', 'Jl. Lenteng Agung', 'Jl. Raya Pasar Minggu',
        'Jl. Raya Bogor', 'Jl. Raya Bekasi', 'Jl. Raya Cibubur', 'Jl. Raya Cimanggis', 'Jl. Raya Cileungsi'
    ];

    private $rtList = ['001', '002', '003', '004', '005', '006', '007', '008', '009', '010'];
    private $rwList = ['001', '002', '003', '004', '005'];

    public function run(): void
    {
        // Ambil periode aktif
        $periode = Periode::where('is_active', true)->first();
        if (!$periode) {
            $this->command->error('Tidak ada periode aktif!');
            return;
        }

        // Ambil user untuk user_id
        $users = User::limit(5)->get();
        if ($users->isEmpty()) {
            // Create dummy user jika tidak ada
            $user = User::create([
                'name' => 'Admin Sistem',
                'email' => 'admin@bansos.test',
                'password' => bcrypt('password'),
            ]);
            $users = collect([$user]);
        }

        $totalCalon = 300;
        $calonData = [];

        $this->command->info("Membuat {$totalCalon} calon penerima...");

        for ($i = 1; $i <= $totalCalon; $i++) {
            // Pilih wilayah acak
            $wilayah = $this->kecamatanData[array_rand($this->kecamatanData)];
            
            // Generate nama
            $namaDepan = $this->namaDepan[array_rand($this->namaDepan)];
            $namaBelakang = $this->namaBelakang[array_rand($this->namaBelakang)];
            $namaKepalaKeluarga = $namaDepan . ' ' . $namaBelakang;
            
            // Generate nomor KK (16 digit)
            $noKK = $this->generateNoKK();
            
            // Generate ID PLN (11-12 digit)
            $idPLN = $this->generateIDPLN();
            
            // Generate alamat
            $jalan = $this->jalan[array_rand($this->jalan)];
            $nomorRumah = rand(1, 150);
            $rt = $this->rtList[array_rand($this->rtList)];
            $rw = $this->rwList[array_rand($this->rwList)];
            $kelurahan = 'Kelurahan ' . $this->generateKelurahanName();
            
            $alamat = "{$jalan} No. {$nomorRumah}, RT {$rt}/RW {$rw}, {$kelurahan}, Kec. {$wilayah[1]}, {$wilayah[0]}, {$wilayah[2]}";
            
            // Generate nomor HP
            $noHP = '08' . $this->generatePhoneNumber();
            
            // Status: 70% dinilai, 30% pending
            $status = rand(1, 10) <= 7 ? 'dinilai' : 'pending';
            
            // Keterangan berdasarkan status
            $keterangan = match($status) {
                'dinilai' => 'Sudah dinilai oleh petugas lapangan',
                'pending' => 'Menunggu verifikasi dokumen',
                default => 'Calon penerima bantuan'
            };
            
            // Pilih user acak
            $user = $users->random();
            
            $calonData[] = [
                'user_id' => $user->id,
                'periode_id' => $periode->id,
                'nama_kepala_keluarga' => $namaKepalaKeluarga,
                'no_kk' => $noKK,
                'id_pelanggan_pln' => $idPLN,
                'alamat' => $alamat,
                'rt' => $rt,
                'rw' => $rw,
                'kelurahan' => $kelurahan,
                'kecamatan' => $wilayah[1],
                'no_hp' => $noHP,
                'keterangan' => $keterangan,
                'status' => $status,
                'created_at' => Carbon::now()->subDays(rand(0, 90)),
                'updated_at' => Carbon::now(),
            ];

            // Insert batch setiap 50 record
            if ($i % 50 === 0 || $i === $totalCalon) {
                CalonPenerima::insert($calonData);
                $calonData = [];
                $this->command->info("Progress: {$i}/{$totalCalon} calon dibuat");
            }
        }

        $this->command->info("✓ {$totalCalon} calon penerima berhasil dibuat!");
        
        // Tampilkan statistik
        $this->showStatistics($periode->id);
    }

    /**
     * Generate nomor KK (16 digit)
     */
    private function generateNoKK(): string
    {
        // Format: 32 (kode provinsi) + 6 digit random + 8 digit random
        $kk = '32' . sprintf('%06d', rand(1, 999999)) . sprintf('%08d', rand(1, 99999999));
        return $kk;
    }

    /**
     * Generate ID PLN (11-12 digit)
     */
    private function generateIDPLN(): string
    {
        // Format: 5 digit area + 6-7 digit nomor pelanggan
        $areaCodes = ['52000', '53000', '54000', '55000', '56000', '57000'];
        $area = $areaCodes[array_rand($areaCodes)];
        $customerNumber = sprintf('%07d', rand(1, 9999999));
        return $area . $customerNumber;
    }

    /**
     * Generate nomor HP (10 digit setelah 08)
     */
    private function generatePhoneNumber(): string
    {
        $prefixes = ['11', '12', '13', '14', '15', '16', '17', '18', '19', '21', '22', '23', '31', '32', '33', '38'];
        $prefix = $prefixes[array_rand($prefixes)];
        $suffix = sprintf('%08d', rand(1, 99999999));
        return $prefix . substr($suffix, 0, 8);
    }

    /**
     * Generate nama kelurahan
     */
    private function generateKelurahanName(): string
    {
        $prefixes = ['Menteng', 'Kebon', 'Cempaka', 'Melati', 'Anggrek', 'Kemuning', 'Kenanga', 'Sawah', 'Rawa', 'Pasar', 'Kampung'];
        $suffixes = ['Baru', 'Lama', 'Indah', 'Mulia', 'Jaya', 'Mekar', 'Sejahtera', 'Makmur', 'Asri', 'Permai'];
        
        $prefix = $prefixes[array_rand($prefixes)];
        $suffix = $suffixes[array_rand($suffixes)];
        
        return $prefix . ' ' . $suffix;
    }

    /**
     * Tampilkan statistik data
     */
    private function showStatistics($periodeId): void
    {
        $total = CalonPenerima::where('periode_id', $periodeId)->count();
        $dinilai = CalonPenerima::where('periode_id', $periodeId)->where('status', 'dinilai')->count();
        $pending = CalonPenerima::where('periode_id', $periodeId)->where('status', 'pending')->count();
        $final = CalonPenerima::where('periode_id', $periodeId)->where('status', 'final')->count();
        
        $this->command->info("\nSTATISTIK DATA:");
        $this->command->info("========================");
        $this->command->info("Total Calon: {$total}");
        $this->command->info("Status Dinilai: {$dinilai}");
        $this->command->info("Status Pending: {$pending}");
        $this->command->info("Status Final: {$final}");
        $this->command->info("========================");
        
        // Tampilkan sample data
        $this->command->info("\nSAMPLE DATA (5 calon):");
        $sample = CalonPenerima::where('periode_id', $periodeId)
            ->limit(5)
            ->get(['nama_kepala_keluarga', 'no_kk', 'alamat', 'status']);
        
        foreach ($sample as $index => $calon) {
            $this->command->info(($index + 1) . ". {$calon->nama_kepala_keluarga}");
            $this->command->info("   KK: {$calon->no_kk}");
            $this->command->info("   Alamat: " . substr($calon->alamat, 0, 50) . "...");
            $this->command->info("   Status: {$calon->status}");
            $this->command->info("");
        }
    }
}