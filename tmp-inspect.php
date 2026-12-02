<?php
$db = new PDO('sqlite:'.__DIR__.'/database/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$albums = $db->query('select id, category, title from gallery_albums order by id')->fetchAll(PDO::FETCH_ASSOC);
foreach ($albums as $a) {
    echo $a['id'].' | '.$a['category'].' | '.$a['title'].PHP_EOL;
    $stmt = $db->prepare('select image_path, caption from gallery_photos where gallery_album_id = ? order by sort_order, id');
    $stmt->execute([$a['id']]);
    foreach ($stmt as $p) {
        echo '   - '.$p['image_path'].' :: '.mb_substr((string)$p['caption'], 0, 70).PHP_EOL;
    }
}
