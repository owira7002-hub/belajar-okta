<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods:GET, POST, OPTIONS ");
header("Access-Control-Allow-Headres:X-Requested-with,Content-Type ");
header("Content-Type:application/json; charshet=UTF-8");


$koneksi= new mysqli(hostname:'localhost',username:'root',database:'api_okta');
$query=mysqli_query($koneksi,"select * from tb_produk");
$data=mysqli_fetch_all($query,MYSQLI_ASSOC);
echo json_encode($data);
?>