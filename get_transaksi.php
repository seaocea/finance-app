<?php 
// mengambil file koneksi ke database 
require_once('conn.php'); 
 
// Query untuk mengambil semua transaksi tanpa filter role, id_user, atau id_usaha 
$query = "SELECT u.id_user, u.nama_user, u.level, u.id_usaha, t.tgl_transaksi, 
t.nilai_transaksi, t.keterangan, t.status 
          FROM tbl_transaksi t 
          INNER JOIN tbl_user u ON t.id_user = u.id_user 
          ORDER BY DATE(t.tgl_transaksi) DESC"; 
 
// Eksekusi query 
$result = mysqli_query($connect, $query); 
 
// Cek jika query gagal 
if (!$result) { 
    die(json_encode(['error' => 'Query failed: ' . mysqli_error($connect)])); 
} 
 
// Ambil data dan ubah ke dalam array 
$data = array();
while ($row = mysqli_fetch_assoc($result)) { 
    $row['tgl_transaksi'] = date('Y-m-d', strtotime($row['tgl_transaksi'])); 
    $data[] = $row; 
} 
 
// Ubah ke format JSON 
echo json_encode($data); 
?> 