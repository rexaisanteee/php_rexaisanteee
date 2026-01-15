<?php
session_start();

// tentukan step
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 1) {
        $_SESSION['nama'] = $_POST['nama'];
        header("Location: ?step=2");
        exit;
    }
    if ($step == 2) {
        $_SESSION['umur'] = $_POST['umur'];
        header("Location: ?step=3");
        exit;
    }
    if ($step == 3) {
        $_SESSION['hobi'] = $_POST['hobi'];
        header("Location: ?step=4");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Soal No 2</title>
    <style>
        .box {
            width: 300px;
            border: 1px solid #000;
            padding: 20px;
            margin: 20px;
        }
    </style>
</head>
<body>

<div class="box">

<?php if ($step == 1): ?>
    <form method="post">
        Nama Anda :
        <input type="text" name="nama" required><br><br>
        <button type="submit">SUBMIT</button>
    </form>

<?php elseif ($step == 2): ?>
    <form method="post">
        Umur Anda :
        <input type="number" name="umur" required><br><br>
        <button type="submit">SUBMIT</button>
    </form>

<?php elseif ($step == 3): ?>
    <form method="post">
        Hobi Anda :
        <input type="text" name="hobi" required><br><br>
        <button type="submit">SUBMIT</button>
    </form>

<?php elseif ($step == 4): ?>
    <strong>Nama:</strong> <?= $_SESSION['nama']; ?><br>
    <strong>Umur:</strong> <?= $_SESSION['umur']; ?><br>
    <strong>Hobi:</strong> <?= $_SESSION['hobi']; ?><br>
<?php endif; ?>

</div>

</body>
</html>