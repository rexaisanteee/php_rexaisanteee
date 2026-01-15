<?php
$conn = mysqli_connect("localhost", "root", "", "dbtes");

$nama   = $_GET['nama']   ?? '';
$alamat = $_GET['alamat'] ?? '';
$hobi   = $_GET['hobi']   ?? '';

$sql = "
SELECT person.nama, person.alamat, hobi.hobi
FROM person
LEFT JOIN hobi ON person.id = hobi.person_id
WHERE 1=1
";

if ($nama != '') {
    $sql .= " AND person.nama LIKE '%$nama%'";
}
if ($alamat != '') {
    $sql .= " AND person.alamat LIKE '%$alamat%'";
}
if ($hobi != '') {
    $sql .= " AND hobi.hobi LIKE '%$hobi%'";
}

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Soal 3</title>
    <style>
        table { border-collapse: collapse; width: 400px; margin-bottom: 20px; }
        td, th { border: 1px solid #000; padding: 5px; }
        .box { border: 1px solid #000; padding: 15px; width: 300px; }
    </style>
</head>
<body>

<!-- TABEL DI ATAS -->
<table>
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Hobi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['alamat']; ?></td>
        <td><?= $row['hobi']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- FORM SEARCH DI BAWAH -->
<div class="box">
    <form method="get">
        Nama :
        <input type="text" name="nama" value="<?= $nama ?>"><br><br>
        Alamat :
        <input type="text" name="alamat" value="<?= $alamat ?>"><br><br>
        <button type="submit">SEARCH</button>
    </form>
</div>

</body>
</html>
