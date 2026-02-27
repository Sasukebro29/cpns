<?php

$lat = $_POST['lat'];
$lon = $_POST['lon'];
$acc = $_POST['acc'];

$link = "https://www.google.com/maps?q=$lat,$lon";

$data = "Lokasi: $link | Akurasi: $acc meter | Waktu: ".date("Y-m-d H:i:s")."\n";

file_put_contents("data.txt", $data, FILE_APPEND);

echo "OK";

?>