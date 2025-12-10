<?php
require "koneksi.php";

// lokasi file penyimpanan status notifikasi
$stateFile = "last_notif.json";

// Jika file belum ada → buat default
if (!file_exists($stateFile)) {
    file_put_contents($stateFile, json_encode([
        "last_time" => 0
    ]));
}

$state = json_decode(file_get_contents($stateFile), true);

// ambil data terbaru
$q = mysqli_query($koneksi, "SELECT * FROM data_udara ORDER BY id_udara DESC LIMIT 1");
$data = mysqli_fetch_assoc($q);

$kategori = $data['kategori_udara'];
$pm25     = $data['kualitas_udara'];
$lokasi   = $data['lokasi'];
$waktu    = $data['timestamp'];

$token = "ukgLQtM7ecHc7iVokpYQ"; // token device Fonnte
$target = "081225400649"; // nomor tujuan

// ==========================
//  ANTI SPAM 1 MENIT
// ==========================

$terakhir_kirim = $state["last_time"];
$sekarang = time();

// boleh kirim jika sudah lewat 60 detik (1 menit)
$boleh_kirim_waktu = ($sekarang - $terakhir_kirim) >= 60;

if ($boleh_kirim_waktu) {

    $pesan = "INFO KUALITAS UDARA\n".
             "Kategori: $kategori\n".
             "PM2.5: $pm25 µg/m³\n".
             "Lokasi: $lokasi\n".
             "Waktu: $waktu\n\n".
             "Pesan otomatis.";

    // FONNTE API
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'target' => $target,
            'message' => $pesan
        ],
        CURLOPT_HTTPHEADER => ["Authorization: $token"],
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    echo "Notifikasi dikirim: $response";

    // update waktu terakhir kirim
    file_put_contents($stateFile, json_encode([
        "last_time" => time()
    ]));

} else {
    echo "Tidak dikirim. (Anti spam 1 menit aktif)";
}

?>
