<?php

namespace Database\Seeders;

use App\Models\Sarana;
use Illuminate\Database\Seeder;

/** Data contoh sarana prasarana kantin yayasan Al Hasra (ilustrasi; ganti dengan data asli lewat halaman admin). */
class SaranaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Meja Makan Panjang', 'Furnitur', 'Baik', 'Area Makan Utama', 12, 'Meja kayu untuk 6 orang per unit, dilapisi taplak plastik.', 'meja-makan-panjang.jpg'],
            ['Kursi Plastik Pelanggan', 'Furnitur', 'Rusak Ringan', 'Area Makan Utama', 48, 'Beberapa kursi kakinya goyang dan perlu dikencangkan.', 'kursi-plastik-pelanggan.jpg'],
            ['Bangku Kayu Panjang', 'Furnitur', 'Baik', 'Area Makan Luar', 10, 'Bangku untuk pelanggan di teras kedai.', 'bangku-kayu-panjang.jpg'],
            ['Meja Kasir', 'Furnitur', 'Baik', 'Area Kasir', 1, 'Meja kasir dengan laci uang dan rak nota.', 'meja-kasir.jpg'],
            ['Rak Display Minuman', 'Furnitur', 'Baik', 'Area Kasir', 2, 'Rak untuk kerupuk, kecap, saus, dan minuman kemasan.', 'rak-display-minuman.jpg'],
            ['Kompor Gas 2 Tungku', 'Peralatan Dapur', 'Baik', 'Dapur Utama', 3, 'Untuk merebus mie dan memanaskan kuah.', 'kompor-gas-2-tungku.jpg'],
            ['Kompor Gas Tekanan Tinggi', 'Peralatan Dapur', 'Rusak Ringan', 'Dapur Utama', 1, 'Api tungku kiri kurang stabil, perlu servis selang.', 'kompor-gas-tekanan-tinggi.jpg'],
            ['Panci Kuah Bakso Besar', 'Peralatan Dapur', 'Baik', 'Dapur Utama', 4, 'Kapasitas sekitar 25 liter, bahan stainless.', 'panci-kuah-bakso-besar.jpg'],
            ['Dandang Rebusan Mie', 'Peralatan Dapur', 'Baik', 'Dapur Utama', 2, 'Dandang aluminium untuk merebus mie ayam.', 'dandang-rebusan-mie.jpg'],
            ['Wajan Penggorengan', 'Peralatan Dapur', 'Rusak Ringan', 'Dapur Utama', 2, 'Lapisan anti lengket mulai terkelupas.', 'wajan-penggorengan.jpg'],
            ['Set Mangkok dan Sendok', 'Peralatan Dapur', 'Baik', 'Dapur Utama', 80, 'Mangkok melamin lengkap dengan sendok garpu.', 'set-mangkok-dan-sendok.jpg'],
            ['Talenan dan Pisau Dapur', 'Peralatan Dapur', 'Baik', 'Dapur Utama', 6, 'Talenan kayu dan pisau untuk memotong ayam dan sayur.', 'talenan-dan-pisau-dapur.jpg'],
            ['Freezer Box Bahan Baku', 'Pendingin', 'Baik', 'Gudang Bahan', 2, 'Untuk menyimpan daging, ayam, dan bakso mentah.', 'freezer-box-bahan-baku.jpg'],
            ['Kulkas Display Minuman', 'Pendingin', 'Rusak Ringan', 'Area Kasir', 1, 'Pintu kaca perlu diganti karet sealnya agar dingin tidak bocor.', 'kulkas-display-minuman.jpg'],
            ['Kulkas Dua Pintu', 'Pendingin', 'Baik', 'Dapur Utama', 1, 'Menyimpan sayur, sambal, dan bahan segar.', 'kulkas-dua-pintu.jpg'],
            ['Dispenser Air Galon', 'Pendingin', 'Baik', 'Area Makan Utama', 2, 'Air minum gratis untuk pelanggan, panas dan dingin.', 'dispenser-air-galon.jpg'],
            ['Wastafel Cuci Tangan', 'Kebersihan', 'Baik', 'Area Makan Utama', 2, 'Dilengkapi sabun cuci tangan dan tisu.', 'wastafel-cuci-tangan.jpg'],
            ['Bak Cuci Piring', 'Kebersihan', 'Rusak Ringan', 'Dapur Utama', 2, 'Saluran pembuangan sering mampet dan perlu dibersihkan rutin.', 'bak-cuci-piring.jpg'],
            ['Tempat Sampah Terpilah', 'Kebersihan', 'Baik', 'Area Makan Luar', 3, 'Tiga warna untuk organik, anorganik, dan residu.', 'tempat-sampah-terpilah.jpg'],
            ['Kipas Angin Gantung', 'Utilitas', 'Baik', 'Area Makan Utama', 6, 'Kipas dinding untuk sirkulasi udara area makan.', 'kipas-angin-gantung.jpg'],
            ['Exhaust Fan Dapur', 'Utilitas', 'Rusak Berat', 'Dapur Utama', 1, 'Motor mati total, perlu diganti baru.', 'exhaust-fan-dapur.jpg'],
            ['Lampu LED Ruangan', 'Utilitas', 'Baik', 'Area Makan Utama', 14, 'Lampu LED 12 watt untuk penerangan area makan dan dapur.', 'lampu-led-ruangan.jpg'],
            ['Tabung Gas LPG 12 Kg', 'Utilitas', 'Baik', 'Dapur Utama', 4, 'Cadangan gas untuk kompor, disimpan berdiri dan berventilasi.', 'tabung-gas-lpg-12-kg.jpg'],
            ['Bangunan Kedai Utama', 'Utilitas', 'Baik', 'Area Makan Utama', 1, 'Bangunan kedai Mie Ayam dan Bakso Al Hasra milik yayasan.', 'bangunan-kedai-utama.jpg'],
        ];

        foreach ($data as [$nama, $jenis, $kondisi, $lokasi, $jumlah, $ket, $gambar]) {
            Sarana::updateOrCreate(
                ['nama_sarana' => $nama],
                compact('jenis', 'kondisi', 'lokasi', 'jumlah', 'gambar') + ['keterangan' => $ket]
            );
        }
    }
}
