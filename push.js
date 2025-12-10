// /login/push.js

// Convert VAPID public key ke Uint8Array
function urlBase64ToUint8Array(base64String) {
  const padding = '='.repeat((4 - base64String.length % 4) % 4);
  const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
  const rawData = atob(base64);
  const outputArray = new Uint8Array(rawData.length);
  for (let i = 0; i < rawData.length; i++) {
    outputArray[i] = rawData.charCodeAt(i);
  }
  return outputArray;
}

// REGISTER SERVICE WORKER
if ("serviceWorker" in navigator) {
  navigator.serviceWorker.register("/login/service-worker.js")
    .then(() => console.log("Service Worker berhasil terdaftar"))
    .catch((err) => console.error("Gagal mendaftar SW:", err));
}

// FUNGSI UNTUK SUBSCRIBE USER
async function subscribeUser() {
  try {

    // Minta izin notifikasi
    const permission = await Notification.requestPermission();
    if (permission !== "granted") {
      alert("Izin notifikasi ditolak oleh pengguna.");
      return;
    }

    const vapidPublicKey = "BNjQAYjndHgnLgOBghrnaZJgMX3XUCoO4HhxR9ZGvl5PLYXYfkJW1lNwVospLvRrSkjsAIS_S2GyMtZDc9ztwRA"; // ganti dengan public key kamu

    // Tunggu SW siap
    const sw = await navigator.serviceWorker.ready;

    // SUBSCRIBE
    const subscription = await sw.pushManager.subscribe({
      userVisibleOnly: true,
      applicationServerKey: urlBase64ToUint8Array(vapidPublicKey)
    });

    console.log("Subscription berhasil:", subscription);

    // KIRIM KE SERVER UNTUK DISIMPAN
    const response = await fetch("/login/notif/save-subscription.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(subscription)
    });

    const result = await response.json();
    console.log(result);

    if (result.status) {
      alert("Berhasil subscribe notifikasi!");
    } else {
      alert("Gagal menyimpan subscription.");
    }

  } catch (error) {
    console.error("Gagal subscribe:", error);
    alert("Gagal subscribe: " + error);
  }
}
