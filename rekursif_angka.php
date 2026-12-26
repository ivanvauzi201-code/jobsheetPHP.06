<?php
// Menampilkan angka 1 sampai 25 dengan perulangan for
for ($i=1; $i <=25; $i++){
    echo "Perulangan ke-{$i} <br>";
}

echo "<hr>";

// Dengan fungsi rekursif
function tampilkanAngka (int $jumlah, int $indeks = 1) {
  echo "Perulangan ke-{$indeks} <br>";

  //panggil diri sendiri selama $indeks <= $jumlah
  if ($indeks < $jumlah) {
    tampilkanAngka($jumlah, $indeks + 1);
  }
}
tampilkanAngka(20);
?>
