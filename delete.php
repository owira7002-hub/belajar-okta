<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods:GET, POST, OPTIONS ");
header("Access-Control-Allow-Headsres:X-Requested-with,Content-Type ");
header("Content-Type:application/json; charshet=UTF-8");


$koneksi= new mysqli(hostname:'localhost',username:'root',database:'api_okta');
if($koneksi->connect_error){
    echo json_encode(['pesan'=>'gagal',
    'eror'=>$koneksi->connect_error]);
    exit;
}
$id_produk=$_POST['id_produk'];
$query=mysqli_query($koneksi,"delete from tb_produk 
where id_produk='$id_produk'");

if ($query){
    echo json_encode([
        'pesan'=>'sukses'
    ]);

    }else{
    echo json_encode([
        'pesan'=>'gagal'
    ]);
}
$koneksi->close();
?>
