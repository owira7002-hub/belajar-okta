<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}


$koneksi = new mysqli('localhost', 'root', '', 'api_okta'); 

if ($koneksi->connect_error) {
    echo json_encode([
        "status" => false,
        "pesan" => "Koneksi database gagal: " . $koneksi->connect_error
    ]);
    exit;
}


$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? $_POST['username'] ?? '');
$password = trim($input['password'] ?? $_POST['password'] ?? '');

// 3. Validasi input tidak boleh kosong
if (empty($username) || empty($password)) {
    echo json_encode([
        "status" => false,
        "pesan" => "Username dan password wajib diisi"
    ]);
    exit;
}


$stm = $koneksi->prepare("SELECT id, nama, username, password FROM tb_user WHERE username = ?");
$stm->bind_param("s", $username);
$stm->execute();
$hasil = $stm->get_result();

if ($user = $hasil->fetch_assoc()) {
   
    if (md5($password) === $user['password']) {
        echo json_encode([
            "status" => true,
            "pesan" => "Login berhasil",
            "data" => [
                "id" => $user['id'],
                "nama" => $user['nama'],
                "username" => $user['username']
            ]
        ]);
    } else {
        echo json_encode([
            "status" => false,
            "pesan" => "Password salah"
        ]);
    }
} else {
    echo json_encode([
        "status" => false,
        "pesan" => "Username tidak ditemukan"
    ]);
}


$stm->close();
$koneksi->close();
?>