<?php
$pages = [
    'ldks' => 'https://smkdwiguna.sch.id/membangun-generasi-tangguh-dan-berkarakter-smk-ti-dwiguna-gelar-ldks-2026/',
    'pramuka' => 'https://smkdwiguna.sch.id/64-tahun-mengabdi-menanam-budi-hut-pramuka/',
    'pmr' => 'https://smkdwiguna.sch.id/smk-ti-dwiguna-mengikuti-lomba-pmr-galaxy-season-4-di-smpn-1-leuwisadeng/',
    'taekwondo' => 'https://smkdwiguna.sch.id/tiga-siswa-smk-ti-dwiguna-raih-medali-di-one-pride-future-champ-taekwondo-series/',
    'pikr' => 'https://smkdwiguna.sch.id/sukses-ukir-prestasi-pik-r-smk-ti-dwiguna-raih-juara-di-ajang-duta-genre-kecamatan-cipayung-2026/',
    'jurnalis' => 'https://smkdwiguna.sch.id/asyiknya-jadi-jurnalis-muda-di-smk-ti-dwiguna/',
    'genre' => 'https://smkdwiguna.sch.id/smk-ti-dwiguna-gelar-kegiatan-forum-generasi-berencana-tingkat-kecamatan-cipayung-2026/',
    'pkl' => 'https://smkdwiguna.sch.id/siap-terjun-ke-dunia-industri-smk-ti-dwiguna-gelar-pembekalan-pkl-kelas-xi-tahun-2026/',
];
foreach ($pages as $key => $url) {
    $html = @file_get_contents($url);
    if ($html === false) { echo "$key FAIL\n"; continue; }
    preg_match_all('~(https://smkdwiguna\.sch\.id/wp-content/uploads/[^"\'\s>]+\.(?:jpg|jpeg|png|webp))~i', $html, $m);
    $urls = array_values(array_unique($m[1]));
    $urls = array_values(array_filter($urls, fn ($u) => ! preg_match('~logo|vector|header|footer|brosur|banner|icon|favicon|whatsapp|loading~i', $u) && ! preg_match('~-\d+x\d+\.~', $u)));
    echo "== $key (".count($urls).")\n";
    foreach (array_slice($urls, 0, 12) as $u) { echo "  $u\n"; }
}
