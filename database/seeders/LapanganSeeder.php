<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lapangan;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $lapangans = [
            [
                'gambar' => 'pakansari.jpg',
                'nama_lapangan' => 'Stadion Pakansari',
                'jenis' => 'Sepak Bola',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Stadion olahraga untuk kegiatan sepak bola dan berbagai pertandingan olahraga.',
            ],
            [
                'gambar' => 'atletik.jpg',
                'nama_lapangan' => 'Lintasan Atletik Pakansari',
                'jenis' => 'Atletik',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lintasan olahraga untuk aktivitas lari, latihan atletik, dan peningkatan kebugaran.',
            ],
            [
                'gambar' => 'laga-satria.jpg',
                'nama_lapangan' => 'GOR Laga Satria',
                'jenis' => 'Bela Diri',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Gedung olahraga indoor untuk mendukung kegiatan latihan dan kompetisi olahraga.',
            ],
            [
                'gambar' => 'laga-tangkas.jpg',
                'nama_lapangan' => 'GOR Laga Tangkas',
                'jenis' => 'Indoor Multisport',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Fasilitas olahraga dalam ruangan untuk berbagai aktivitas olahraga.',
            ],
            [
                'gambar' => 'tenis-indoor.jpg',
                'nama_lapangan' => 'Tenis Indoor Kapten Muslihat',
                'jenis' => 'Tenis',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan tenis dalam ruangan untuk kegiatan latihan dan permainan tenis.',
            ],
            [
                'gambar' => 'tenis-outdoor.jpg',
                'nama_lapangan' => 'Tenis Outdoor Kapten Muslihat',
                'jenis' => 'Tenis',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan tenis terbuka untuk aktivitas olahraga di luar ruangan.',
            ],
            [
                'gambar' => 'padel.jpg',
                'nama_lapangan' => 'Padel Hall Pakansari',
                'jenis' => 'Padel',
                'lokasi' => 'Pakansari, Cibinong',
                'kondisi' => 'Baik',
                'deskripsi' => 'Arena untuk bermain padel, olahraga raket yang menggabungkan unsur tenis dan squash.',
            ],
            [
                'gambar' => 'berkuda.jpg',
                'nama_lapangan' => 'Arena Berkuda',
                'jenis' => 'Berkuda',
                'lokasi' => 'Kawasan Pakansari',
                'kondisi' => 'Baik',
                'deskripsi' => 'Area olahraga untuk aktivitas dan latihan berkuda.',
            ],
            [
                'gambar' => 'minisoccer.jpg',
                'nama_lapangan' => 'Juara Sport Arena',
                'jenis' => 'Mini Soccer',
                'lokasi' => 'Kawasan Pakansari',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan untuk permainan sepak bola dengan ukuran dan jumlah pemain yang lebih kecil.',
            ],
            [
                'gambar' => 'panjat-tebing.jpg',
                'nama_lapangan' => 'Venue Panjat Tebing',
                'jenis' => 'Panjat Tebing',
                'lokasi' => 'Kawasan Pakansari',
                'kondisi' => 'Baik',
                'deskripsi' => 'Arena olahraga panjat tebing untuk melatih kekuatan, keseimbangan, dan ketangkasan.',
            ],
            [
                'gambar' => 'sepatu-roda.jpg',
                'nama_lapangan' => 'Arena Sepatu Roda',
                'jenis' => 'Sepatu Roda',
                'lokasi' => 'Kawasan Pakansari',
                'kondisi' => 'Perlu Perawatan',
                'deskripsi' => 'Area untuk aktivitas dan latihan olahraga sepatu roda.',
            ],
            [
                'gambar' => 'motor-trail.jpg',
                'nama_lapangan' => 'Sirkuit Motor Trail',
                'jenis' => 'Motor Trail',
                'lokasi' => 'Kawasan Pakansari',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lintasan olahraga otomotif untuk aktivitas berkendara motor trail.',
            ],
            [
                'gambar' => 'panahan.jpg',
                'nama_lapangan' => 'Lapangan Panahan',
                'jenis' => 'Panahan',
                'lokasi' => 'Kawasan Pakansari',
                'kondisi' => 'Baik',
                'deskripsi' => 'Area olahraga panahan untuk melatih konsentrasi dan ketepatan sasaran.',
            ],
            [
                'gambar' => 'mtb.jpg',
                'nama_lapangan' => 'Track MTB Sentul City',
                'jenis' => 'Balap Sepeda',
                'lokasi' => 'Sentul, Babakan Madang',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lintasan sepeda gunung untuk aktivitas olahraga bersepeda di luar ruangan.',
            ],
        ];

        foreach ($lapangans as $lapangan) {
            Lapangan::firstOrCreate(
                ['nama_lapangan' => $lapangan['nama_lapangan']],
                $lapangan
            );
        }
    }
}