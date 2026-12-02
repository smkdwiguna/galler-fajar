<?php
$items = [
    'hero-dwiguna.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/07/Home-Web.jpg',
    'hero-banner.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/10/Banner-Home-Web-1.jpg',
    'pramuka-1.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/08/1-1.jpg',
    'pramuka-2.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/08/2-1.jpg',
    'pramuka-3.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/08/3-1.jpg',
    'pramuka-4.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/08/4-1.jpg',
    'pramuka-5.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/08/5-1.jpg',
    'pramuka-6.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/08/6-1.jpg',
    'pmr-1.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/02/PMRLeuwisadeng_01.jpg',
    'pmr-2.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/02/PMRLeuwisadeng_02.jpg',
    'pmr-3.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/02/PMRLeuwisadeng_03.jpg',
    'pmr-4.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2025/02/PMRLeuwisadeng_04.jpg',
    'taekwondo.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/09/Taekwondo-Win.jpg',
    'jurnalis.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2024/11/Jurnalis-Dwiguna.jpeg',
    'pikr-1.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/1.jpg',
    'pikr-2.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/2.jpg',
    'pikr-3.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/3.jpg',
    'pikr-4.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/4.jpg',
    'pikr-5.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/5.jpg',
    'ldks-1.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/10/15.jpg',
    'ldks-2.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/10/16.jpg',
    'ldks-3.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/10/17.jpg',
    'ldks-4.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/10/18-1.jpg',
    'ldks-5.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/10/19-1.jpg',
    'ldks-6.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/10/2-2.jpg',
    'genre-1.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/3-4.jpg',
    'genre-2.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/4-4.jpg',
    'genre-3.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/5-3.jpg',
    'genre-4.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/6-3.jpg',
    'genre-5.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/7-2.jpg',
    'genre-6.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/9-2.jpg',
    'genre-7.jpg' => 'https://smkdwiguna.sch.id/wp-content/uploads/2026/11/10-2.jpg',
];
$dir = __DIR__.'/public/images/dwiguna';
if (! is_dir($dir)) { mkdir($dir, 0777, true); }
foreach ($items as $name => $url) {
    $target = $dir.'/'.$name;
    if (file_exists($target) && filesize($target) > 10000) { echo "skip $name\n"; continue; }
    $data = @file_get_contents($url);
    if ($data === false || strlen($data) < 10000) { echo "FAIL $name\n"; continue; }
    file_put_contents($target, $data);
    $size = @getimagesize($target);
    echo "ok $name ".strlen($data).' '.($size ? $size[0].'x'.$size[1] : '?')."\n";
}
