<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT MONTH(tanggal) AS bulan, SUM(total) AS total FROM transaksi GROUP BY bulan");
$data = array();

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode($data);
?>
