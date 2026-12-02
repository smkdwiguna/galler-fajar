<?php

$address = 'Jl. Raya Citayam Jl. H. Dul No.100, Bojong Pd. Terong, Kec. Cipayung, Kota Depok, Jawa Barat 16444';

return [
    'name' => 'SMK TI Dwiguna',
    'short_name' => 'SMK TI Dwiguna',
    'tagline' => 'Membangun Generasi Teknologi yang Kompeten, Kreatif, dan Berkarakter.',
    'description' => 'SMK TI Dwiguna adalah sekolah menengah kejuruan di Depok yang menyelenggarakan empat program keahlian: MPLB, TKRO, TBSM, dan PPLG. Kami berkomitmen menghasilkan lulusan yang siap kerja, adaptif, dan memiliki integritas tinggi.',
    'address' => $address,
    'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address),
    'maps_embed_url' => 'https://www.google.com/maps?q='.rawurlencode($address).'&output=embed',
    'phone' => '(021) 8901 2345',
    'whatsapp' => '6281234567890',
    'email' => 'info@smktidwiguna.sch.id',
    'founded' => 2012,
    'students' => 1200,
    'teachers' => 78,
    'alumni' => 3500,
    'hours' => 'Senin - Jumat, 07.00 - 16.00 WIB',
    'majors' => [
        [
            'code' => 'MPLB',
            'name' => 'Manajemen Perkantoran dan Layanan Bisnis',
            'description' => 'Belajar mengelola administrasi perkantoran, layanan pelanggan, dan kegiatan bisnis modern.',
        ],
        [
            'code' => 'TKRO',
            'name' => 'Teknik Kendaraan Ringan Otomotif',
            'description' => 'Menguasai perawatan dan perbaikan sistem kendaraan ringan serta diagnostik otomotif.',
        ],
        [
            'code' => 'TBSM',
            'name' => 'Teknik dan Bisnis Sepeda Motor',
            'description' => 'Mempelajari teknik sepeda motor, servis, dan pengelolaan usaha otomotif.',
        ],
        [
            'code' => 'PPLG',
            'name' => 'Pengembangan Perangkat Lunak dan Gim',
            'description' => 'Mengembangkan aplikasi, website, dan gim mulai dari perancangan hingga deployment.',
        ],
    ],
    'achievements' => [
        [
            'title' => 'Dwiguna Festival Competition 2026',
            'detail' => 'Menyelenggarakan festival kompetisi seni dan budaya untuk jenjang SD/MI dan SMP/MTs sederajat. Salah satu mata lomba, Lomba Tari Kreasi Daerah, digelar pada 17 November 2026.',
            'image' => '/images/instagram/ig-06.jpg',
        ],
        [
            'title' => 'Festival Hadroh 2026',
            'detail' => 'Rangkaian Dwiguna Festival Competition 2026 yang sukses digelar dengan lantunan shalawat dari para peserta. Juara Favorit diraih oleh SD Al-Ishlah Jakarta Barat.',
            'image' => '/images/instagram/ig-07.jpg',
        ],
    ],
    'achievement_highlight_url' => 'https://www.instagram.com/stories/highlights/18007320464658530/',
    'social' => [
        'facebook' => 'https://facebook.com/',
        'youtube' => 'https://youtube.com/',
    ],
];
