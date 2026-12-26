<!DOCTYPE html>
<html>
<head>
</head>
<body>
<h2>Array Terindeks (Perulangan)</h2>
<?php
    $Listdosen=["Elok Nur Hamdana","Unggul Pamenang", "Bagas Nugraha"];

    // Menampilkan array dengan perulangan for
    for ($i = 0; $i < count($Listdosen); $i++) {
        echo $Listdosen[$i] . "<br>";
    }

    echo "<hr>";

    // Menampilkan array dengan perulangan foreach
    foreach ($Listdosen as $dosen) {
        echo $dosen . "<br>";
    }
?>
</body>
</html>
