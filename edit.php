<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$koneksi = new mysqli('localhost', 'root', '', 'api_okta'); 

$id_produk = $_POST['id_produk'];
$nama_produk = $_POST['nama_produk'];
$harga_produk = $_POST['harga_produk'];


$query = mysqli_query($koneksi, "UPDATE tb_produk SET 
    nama_produk = '$nama_produk',
    harga_produk = '$harga_produk'
    WHERE id_produk = '$id_produk'
");

if ($query) {
    echo json_encode([
        'pesan' => 'sukses'
    ]);
} else {
    echo json_encode([
        'pesan' => 'gagal',
        'error' => mysqli_error($koneksi) 
    ]);
}
?>