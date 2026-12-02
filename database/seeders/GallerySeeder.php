<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the gallery with example albums and photos.
     */
    public function run(): void
    {
        GalleryPhoto::query()->delete();
        GalleryAlbum::query()->delete();

        $albums = [
            [
                'slug' => 'dokumentasi-kegiatan-2026',
                'title' => 'Dokumentasi Kegiatan 2026',
                'category' => 'Kegiatan Sekolah',
                'description' => 'Foto-foto kegiatan SMK TI Dwiguna sepanjang tahun 2026.',
                'cover_image' => '/images/instagram/ig-04.jpg',
                'event_date' => '2026-11-30',
                'sort_order' => 12,
                'is_published' => true,
                'photos' => [
                    ['/images/instagram/ig-04.jpg', 'Keluarga besar SMK TI Dwiguna'],
                    ['/images/instagram/ig-08.jpg', 'Jadwal Dwiguna Fest Competition 2026'],
                    ['/images/instagram/ig-11.jpg', 'Kegiatan Forum GenRe Cipayung'],
                    ['/images/instagram/ig-12.jpg', 'Seminar Kesehatan Mental'],
                ],
            ],
            [
                'slug' => 'pembekalan-praktik-kerja-lapangan',
                'title' => 'Pembekalan Praktik Kerja Lapangan',
                'category' => 'Kegiatan Sekolah',
                'description' => 'Rangkaian dokumentasi kegiatan pembekalan praktik kerja lapangan bagi siswa SMK TI Dwiguna. Geser untuk melihat setiap foto.',
                'cover_image' => '/images/pkl-pembekalan-1.jpg',
                'event_date' => '2026-11-27',
                'sort_order' => 11,
                'is_published' => true,
                'photos' => [
                    ['/images/pkl-pembekalan-1.jpg', 'Dokumentasi Pembekalan Praktik Kerja Lapangan 1'],
                    ['/images/pkl-pembekalan-2.jpg', 'Dokumentasi Pembekalan Praktik Kerja Lapangan 2'],
                    ['/images/pkl-pembekalan-3.jpg', 'Dokumentasi Pembekalan Praktik Kerja Lapangan 3'],
                    ['/images/pkl-pembekalan-4.jpg', 'Dokumentasi Pembekalan Praktik Kerja Lapangan 4'],
                    ['/images/pkl-pembekalan-5.jpg', 'Dokumentasi Pembekalan Praktik Kerja Lapangan 5'],
                    ['/images/pkl-pembekalan-6.jpg', 'Dokumentasi Pembekalan Praktik Kerja Lapangan 6'],
                ],
            ],
            [
                'slug' => 'kegiatan-sekolah',
                'title' => 'Kegiatan Sekolah',
                'category' => 'Kegiatan Sekolah',
                'description' => 'Dokumentasi kegiatan sekolah SMK TI Dwiguna.',
                'cover_image' => '/images/instagram/ig-09.jpg',
                'event_date' => '2026-11-29',
                'sort_order' => 10,
                'is_published' => true,
                'photos' => [
                    ['/images/instagram/ig-09.jpg', 'Upacara Hari Pahlawan'],
                    ['/images/instagram/ig-10.jpg', 'Kunjungan tamu dari Auto Gard'],
                    ['/images/instagram/ig-06.jpg', 'Lomba Tari Kreasi Daerah'],
                    ['/images/instagram/ig-07.jpg', 'Festival Hadroh'],
                ],
            ],
            [
                'slug' => 'ekstrakurikuler-olahraga-dan-musik',
                'title' => 'Ekstrakurikuler Olahraga dan Musik',
                'category' => 'Ekstrakurikuler',
                'description' => 'Beragam bakat siswa tersalurkan melalui kegiatan ekstrakurikuler olahraga, musik, dan seni.',
                'cover_image' => '/images/sports.jpg',
                'event_date' => '2026-05-08',
                'sort_order' => 7,
                'photos' => [
                    ['/images/sports.jpg', 'Pertandingan futsal antar kelas'],
                    ['/images/music.jpg', 'Latihan band sekolah'],
                    ['/images/art.jpg', 'Pameran karya seni siswa'],
                    ['/images/teamwork.jpg', 'Solidarity tim ekstrakurikuler'],
                ],
            ],
            [
                'slug' => 'prestasi-siswa-lomba-teknologi',
                'title' => 'Prestasi Siswa di Lomba Teknologi',
                'category' => 'Prestasi',
                'description' => 'Siswa SMK TI Dwiguna meraih penghargaan pada kompetisi teknologi dan inovasi tingkat kabupaten.',
                'cover_image' => '/images/robotics.jpg',
                'event_date' => '2026-04-22',
                'sort_order' => 6,
                'photos' => [
                    ['/images/robotics.jpg', 'Prototipe robot karya siswa'],
                    ['/images/workshop.jpg', 'Proses perakitan alat'],
                    ['/images/science-lab.jpg', 'Eksperimen pendukung proyek'],
                    ['/images/laptop.jpg', 'Presentasi akhir proyek'],
                ],
            ],
            [
                'slug' => 'perpustakaan-dan-sudut-baca',
                'title' => 'Perpustakaan dan Sudut Baca',
                'category' => 'Fasilitas',
                'description' => 'Fasilitas perpustakaan yang nyaman menjadi tempat siswa menambah wawasan dan literasi.',
                'cover_image' => '/images/library.jpg',
                'event_date' => '2026-03-15',
                'sort_order' => 5,
                'photos' => [
                    ['/images/library.jpg', 'Rak buku perpustakaan'],
                    ['/images/study.jpg', 'Siswa membaca di sudut baca'],
                    ['/images/classroom.jpg', 'Diskusi kecil di perpustakaan'],
                    ['/images/hero-students.jpg', 'Kegiatan literasi kelas'],
                ],
            ],
            [
                'slug' => 'kesiswaan',
                'title' => 'Kesiswaan',
                'category' => 'Kesiswaan',
                'description' => 'Dokumentasi kegiatan kesiswaan dan penerimaan siswa baru SMK TI Dwiguna.',
                'cover_image' => '/images/instagram/ig-02.jpg',
                'event_date' => '2026-11-28',
                'sort_order' => 4,
                'is_published' => true,
                'photos' => [
                    ['/images/instagram/ig-01.jpg', 'Informasi PPDB gelombang 1'],
                    ['/images/instagram/ig-02.jpg', 'Semangat Sumatif Akhir Semester'],
                    ['/images/instagram/ig-03.jpg', 'Tips persiapan ujian'],
                    ['/images/instagram/ig-05.jpg', 'Promo pendaftaran siswa baru'],
                ],
            ],
        ];

        foreach ($albums as $index => $data) {
            $photos = $data['photos'];
            unset($data['photos']);

            $album = GalleryAlbum::create($data);

            foreach ($photos as $photoIndex => [$path, $caption]) {
                GalleryPhoto::create([
                    'gallery_album_id' => $album->id,
                    'image_path' => $path,
                    'caption' => $caption,
                    'sort_order' => $photoIndex,
                ]);
            }
        }
    }
}
