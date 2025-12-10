<?php
require "../vendor/autoload.php";
require "../koneksi.php";

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

$vapid = [
    'subject' => 'mailto:rezaaopo12@gmail.com',
    'publicKey' => 'BNjQAYjndHgnLgOBghrnaZJgMX3XUCoO4HhxR9ZGvl5PLYXYfkJW1lNwVospLvRrSkjsAIS_S2GyMtZDc9ztwRA',
    'privateKey' => 'S9LutjNkiAnS5BkillYzv0HhGuD_uEHNyfoPxoCrGL8',
];

$webPush = new WebPush($vapid, [
    "automaticPadding" => false // WAJIB untuk Windows XAMPP
]);

$result = mysqli_query($koneksi, "SELECT * FROM push_subscriptions");

while ($row = mysqli_fetch_assoc($result)) {

    $subscription = Subscription::create([
        'endpoint' => $row['endpoint'],
        'publicKey' => $row['p256dh'],
        'authToken' => $row['auth'],
        'contentEncoding' => $row['content_encoding'] ?? 'aes128gcm'
    ]);

    $payload = json_encode([
        'title' => "Notifikasi Baru!",
        'body' => "Halo, ini push notification dari server!",
        'icon' => "/Login/icon.png",
    ]);

    $webPush->sendOneNotification($subscription, $payload);
}

echo "Notifikasi terkirim!";
