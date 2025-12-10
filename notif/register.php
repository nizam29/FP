<?php
// /login/notif/register.php
header('Content-Type: application/json');

require_once __DIR__ . '/../koneksi.php'; // pastikan path benar

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || !isset($data['endpoint'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid subscription']);
    exit;
}

$endpoint = mysqli_real_escape_string($koneksi, $data['endpoint']);
$p256dh = isset($data['keys']['p256dh']) ? mysqli_real_escape_string($koneksi, $data['keys']['p256dh']) : '';
$auth = isset($data['keys']['auth']) ? mysqli_real_escape_string($koneksi, $data['keys']['auth']) : '';

// Cek apakah endpoint sudah ada -> update atau abaikan
$cek = mysqli_query($koneksi, "SELECT id FROM subscriptions WHERE endpoint = '$endpoint' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    // update keys
    $row = mysqli_fetch_assoc($cek);
    mysqli_query($koneksi, "UPDATE subscriptions SET p256dh='$p256dh', auth='$auth' WHERE id=" . intval($row['id']));
} else {
    mysqli_query($koneksi, "INSERT INTO subscriptions (endpoint, p256dh, auth) VALUES ('$endpoint','$p256dh','$auth')");
}

if (mysqli_error($koneksi)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
} else {
    echo json_encode(['status' => 'ok']);
}
