<!DOCTYPE html>
<html>
<head>
    <title>Daftar Bahasa</title>
</head>
<body>
    <h2>Data Tabel Bahasa (Database Academy)</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Level</th>
                <th>Keterangan</th>
                <th>Urutan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bahasa as $row) : ?>
            <tr>
                <td><?= esc($row['nama']) ?></td>
                <td><?= esc($row['level']) ?></td>
                <td><?= esc($row['keterangan']) ?></td>
                <td><?= esc($row['urutan']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>