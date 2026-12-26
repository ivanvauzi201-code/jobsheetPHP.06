<?php
// PERHATIAN: fungsi ini memanggil dirinya sendiri tanpa henti.
// Browser bisa menjadi berat / PHP berhenti dengan fatal error.
function tampilkanHaloDunia(){
    echo "Halo dunia! <br>";

    tampilkanHaloDunia();

}

tampilkanHaloDunia();
?>
