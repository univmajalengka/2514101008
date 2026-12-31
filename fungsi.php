<?php
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n){ return 'Rp '.number_format((float)$n,0,',','.'); }
function hitungHarga($penginapan,$transportasi,$makanan){ return ($penginapan?1000000:0)+($transportasi?1200000:0)+($makanan?500000:0); }
?>
