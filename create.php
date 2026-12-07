<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods:GET, POST, OPTIONS ");
header("Access-Control-Allow-Headsres:X-Requested-with,Content-Type ");
header("Content-Type:application/json; charshet=UTF-8");


$koneksi= new mysqli(hostname:'localhost',username:'root',database:'api_okta');
$nama_produk=$_POST['nama_produk'];
$harga_produk=$_POST['harga_produk'];
$query=mysqli_query($koneksi,"insert into tb_produk set nama_produk='$nama_produk',harga_produk='$harga_produk'");

if ($query){
    echo json_encode([
        'pesan'=>'sukses'
    ]);

    }else{
    echo json_encode([
        'pesan'=>'gagal'
    ]);
}
