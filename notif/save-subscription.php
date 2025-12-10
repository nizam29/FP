<?php
require "../koneksi.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status" => false, "msg" => "Data kosong"]);
    exit;
}

$endpoint = $data['endpoint'] ?? null;
$p256dh = $data['keys']['p256dh'] ?? null;
$auth = $data['keys']['auth'] ?? null;
$contentEncoding = $data['contentEncoding'] ?? 'aes128gcm';

if (!$endpoint || !$p256dh || !$auth) {
    echo json_encode(["status" => false, "msg" => "Data tidak valid"]);
    exit;
}

// Cek apakah endpoint sudah ada
$check = mysqli_query($koneksi, "SELECT id FROM push_subscriptions WHERE endpoint = '".mysqli_real_escape_string($koneksi, $endpoint)."' LIMIT 1");

if (mysqli_num_rows($check) == 0) {
    // Insert baru
    $insert = mysqli_query($koneksi, "
        INSERT INTO push_subscriptions (endpoint, p256dh, auth, content_encoding)
        VALUES (
            '".mysqli_real_escape_string($koneksi, $endpoint)."',
            '".mysqli_real_escape_string($koneksi, $p256dh)."',
            '".mysqli_real_escape_string($koneksi, $auth)."',
            '".mysqli_real_escape_string($koneksi, $contentEncoding)."'
        )
    ");
} else {
    // Update data lama
    $row = mysqli_fetch_assoc($check);
    $id = $row['id'];

    $update = mysqli_query($koneksi, "
        UPDATE push_subscriptions SET
            p256dh = '".mysqli_real_escape_string($koneksi, $p256dh)."',
            auth = '".mysqli_real_escape_string($koneksi, $auth)."',
            content_encoding = '".mysqli_real_escape_string($koneksi, $contentEncoding)."'
        WHERE id = $id
    ");
}

echo json_encode(["status" => true, "msg" => "Subscription tersimpan"]);
