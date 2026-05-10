# Enterprise IoT Temperature & Humidity Monitor

Aplikasi berbasis web modern (Single Page Application) untuk memonitoring suhu dan kelembapan dari banyak perangkat sensor secara *real-time* melalui protokol MQTT over WebSockets. Dibangun dengan fokus pada kecepatan, pengalaman pengguna (UX), dan keandalan tingkat industri.

## ✨ Fitur Unggulan

1. **SPA Architecture (Single Page Application)**
   Navigasi antar menu (Dashboard, Devices, Settings) secepat kilat tanpa *page reload* sama sekali. Didukung oleh teknologi **Livewire 3** (`wire:navigate`).
   
2. **Persistent MQTT Connection**
   Koneksi WebSocket MQTT berjalan secara "abadi" di *background* menggunakan **Alpine Global Store** dan direktif `@persist`. Koneksi tidak akan terputus meskipun Anda berpindah-pindah menu.

3. **Multi-Device Grid Management**
   Mendukung pemantauan banyak alat (ESP32/NodeMCU) sekaligus. Anda dapat mendaftarkan alat baru melalui menu **Devices**, dan Dashboard akan otomatis memunculkan kartu (*grid card*) untuk alat tersebut.

4. **Threshold Alerts (Sistem Peringatan Dini)**
   Tentukan batas maksimal suhu dan kelembapan untuk masing-masing alat. Jika alat mengirimkan data yang melampaui batas, kartu di Dashboard akan **berkedip merah menyala** secara *real-time*.

5. **Auto Offline Detection**
   Sistem cerdas yang melacak waktu (*last seen*) setiap perangkat. Jika alat gagal mengirim data selama **60 detik** (misal: listrik mati / WiFi putus), status alat akan otomatis berubah menjadi abu-abu (**Offline**).

6. **Dynamic Broker Configuration**
   Pengaturan Broker MQTT (Host, Port, Topic, SSL/WSS) dapat dikonfigurasi langsung dari antarmuka Web tanpa perlu mengedit *source code*. Mendukung broker publik seperti HiveMQ Cloud.

7. **Real-Time Data Visualization (Charts)**
   Melihat tren data tidak lagi membosankan. Dilengkapi dengan grafik garis (*Line Chart*) interaktif menggunakan **Chart.js** yang memperlihatkan sejarah pergerakan suhu dan kelembapan secara langsung.

8. **Database Persistence & History**
   Data tidak hanya "lewat" di layar. Sistem kini mendukung penyimpanan data historis ke database (MySQL/SQLite). Data terakhir akan otomatis dimuat saat Anda membuka Dashboard, sehingga grafik tidak pernah kosong.

9. **Open API Logging Endpoint**
   Dilengkapi dengan API khusus (`/api/sensor-log`) yang memungkinkan perangkat keras (ESP32) untuk mencatat log secara permanen ke server melalui jalur HTTP POST, sangat andal untuk penggunaan pada *Shared Hosting*.

10. **Dark Mode Persisten**
    Tema UI Gelap/Terang yang mulus, dilindungi oleh *Global Store* agar tidak *flicker* (berkedip) saat berpindah halaman SPA.

---

## 🛠️ Tech Stack

- **Backend:** Laravel 11/13, PHP 8.3+
- **Frontend SPA:** Livewire v3
- **Reactivity & State:** Alpine.js
- **Styling:** Tailwind CSS v4
- **Real-Time Data:** MQTT.js (Browser-side WebSocket)

---

## 🚀 Cara Instalasi & Menjalankan Aplikasi

1. **Clone repository ini** (jika menggunakan Git) atau masuk ke direktori proyek:
   ```bash
   cd monotor-suhu-kelembapan
   ```

2. **Install dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment:**
   Salin file `.env.example` menjadi `.env` lalu sesuaikan konfigurasi database Anda.
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi Database dan Seeder:**
   ```bash
   php artisan migrate --seed
   ```
   *Catatan: Seeder akan membuat akun admin default (`test@example.com` / `password`).*

6. **Jalankan Server Development:**
   Buka dua jendela terminal dan jalankan perintah berikut:
   ```bash
   # Terminal 1 (Kompilasi Frontend)
   npm run dev
   
   # Terminal 2 (Backend Server)
   php artisan serve
   ```

7. **Akses Aplikasi:**
   Buka web browser dan kunjungi `http://localhost:8000`. Login menggunakan kredensial default yang telah dibuat oleh seeder.

---

## 📡 Panduan Pengaturan ESP32 / Mikrokontroler

Agar perangkat keras Anda (ESP32 / Arduino / NodeMCU) dapat terbaca dengan sempurna oleh Dashboard, ikuti konvensi penamaan topik berikut:

1. **Base Topic:**
   Misalnya Base Topic di menu *MQTT Settings* Anda adalah `sensor/#`.
   
2. **Topic Identifier:**
   Daftarkan alat Anda di menu **Devices** dan berikan sebuah `Topic Identifier` (contoh: `gudang_1`).

3. **Payload (Publish dari ESP32):**
   Program ESP32 Anda untuk melakukan *publish* angka suhu dan kelembapan ke topik yang memuat *Base Topic* dan *Identifier* tersebut:
   - Untuk Suhu: `sensor/gudang_1/suhu` atau `sensor/gudang_1/temp`
   - Untuk Kelembapan: `sensor/gudang_1/kelembapan` atau `sensor/gudang_1/humid`

Dashboard akan membaca setiap pesan yang lewat secara *wildcard*, mencocokkannya dengan Identifier `gudang_1`, dan memperbarui angka pada kartu yang tepat tanpa memengaruhi kartu lain.

### 💾 Menyimpan Data ke MySQL (Data Logging)

Agar data Anda tersimpan permanen di database server, program ESP32 Anda untuk mengirimkan data ke API berikut:

- **URL:** `http://alamat-ip-anda/api/sensor-log`
- **Method:** `POST`
- **Content-Type:** `application/json`
- **Payload:**
  ```json
  {
    "topic_identifier": "gudang_1",
    "temperature": 28.5,
    "humidity": 60.2
  }
  ```

*Catatan: Anda dapat mengirimkan HTTP POST ini setiap 5 atau 10 menit sekali untuk menghemat ruang penyimpanan database.*

---
*Dibangun dengan dedikasi tinggi menggunakan Laravel & Tailwind.*
