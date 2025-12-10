<?php
// send_push.php
require __DIR__ . '/vendor/autoload.php';
require "koneksi.php";

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

$publicKey  = "BNjQAYjndHgnLgOBghrnaZJgMX3XUCoO4HhxR9ZGvl5PLYXYfkJW1lNwVospLvRrSkjsAIS_S2GyMtZDc9ztwRA";
$privateKey = "S9LutjNkiAnS5BkillYzv0HhGuD_uEHNyfoPxoCrGL8";
$subject    = "mailto:rezaaopo12@gmail.com";

$auth = [
    'VAPID' => [
        'subject' => $subject,
        'publicKey' => $publicKey,
        'privateKey' => $privateKey
    ],
];

$webPush = new WebPush($auth);

// Ambil semua subscriptions
$res = mysqli_query($koneksi, "SELECT * FROM push_subscriptions");

$payload = json_encode([
    "title" => "Kualitas Udara Buruk!",
    "body"  => "PM2.5 melebihi ambang. Cek dashboard sekarang.",
    "icon"  => "/Login/icon.png",
    "url"   => "/Login/kualitas_udara.php"
]);

$reports = [];
while ($row = mysqli_fetch_assoc($res)) {
    $subscription = Subscription::create([
        'endpoint' => $row['endpoint'],
        'keys' => [
            'p256dh' => $row['p256dh'],
            'auth' => $row['auth']
        ]
    ]);

    $webPush->queueNotification($subscription, $payload);
}

// flush and collect reports
foreach ($webPush->flush() as $report) {
    $endpoint = $report->getRequest()->getUri()->__toString();
    if ($report->isSuccess()) {
        // success
    } else {
        // gagal => mungkin endpoint kadaluarsa, bisa hapus dari DB
        $reason = $report->getReason();
        // optional: hapus endpoint yang invalid
        mysqli_query($koneksi, "DELETE FROM push_subscriptions WHERE endpoint = '" . mysqli_real_escape_string($koneksi, $endpoint) . "'");
    }
}

echo "done";
