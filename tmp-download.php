<?php
$base = 'https://smkdwiguna.sch.id/wp-content/uploads/2025/03/';
$names = ['MPLB_01','MPLB_02','MPLB_03','MPLB_04','MPLB_05','MPLB_06','MPLB_07','PPLG_01','PPLG_02','PPLG_03','PPLG_04','PPLG_05','PPLG_06','TBSM_01','TBSM_02','TBSM_03','TBSM_04','TBSM_05','TBSM_06','TBSM_07','TBSM_08','TBSM_09','TBSM_10','TKRO_01','TKRO_02','TKRO_03','TKRO_04','TKRO_05','TKRO_06'];
$dir = __DIR__.'/public/images/dwiguna';
if (! is_dir($dir)) { mkdir($dir, 0777, true); }
foreach ($names as $name) {
    $target = $dir.'/'.strtolower($name).'.jpg';
    if (file_exists($target) && filesize($target) > 10000) { echo "skip $name\n"; continue; }
    $data = @file_get_contents($base.$name.'.jpg');
    if ($data === false || strlen($data) < 10000) { echo "FAIL $name\n"; continue; }
    file_put_contents($target, $data);
    echo "ok $name ".strlen($data)."\n";
}
