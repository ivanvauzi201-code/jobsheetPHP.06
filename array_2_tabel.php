<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Dosen</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6fa; padding: 30px; }
        table { width: 400px; border-collapse: collapse; background: #fff;
                box-shadow: 0 2px 6px rgba(0,0,0,.15); }
        th { background: #1e3a8a; color: #fff; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
        td:first-child { font-weight: bold; width: 140px; }
    </style>
</head>
<body>
    <?php
        $Dosen = [
            'nama' => 'Elok Nur Hamdana',
            'domisili' => 'Malang',
            'jenis_kelamin' => 'Perempuan' ];
    ?>
    <table>
        <tr><th colspan="2">Informasi Dosen</th></tr>
        <tr><td>Nama</td><td><?php echo $Dosen['nama']; ?></td></tr>
        <tr><td>Domisili</td><td><?php echo $Dosen['domisili']; ?></td></tr>
        <tr><td>Jenis Kelamin</td><td><?php echo $Dosen['jenis_kelamin']; ?></td></tr>
    </table>
</body>
</html>
