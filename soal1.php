<?php
$jml = $_GET['jml'];

echo "<table border='1' cellpadding='5' cellspacing='0'>";

for ($a = $jml; $a > 0; $a--) {

    // hitung total
    $total = 0;
    for ($b = $a; $b > 0; $b--) {
        $total += $b;
    }

    // baris TOTAL
    echo "<tr>";
    echo "<td colspan='$a'><strong>TOTAL: $total</strong></td>";
    echo "</tr>";

    // baris angka
    echo "<tr>";
    for ($b = $a; $b > 0; $b--) {
        echo "<td>$b</td>";
    }
    echo "</tr>";
}
?>
