# 🌾 IoT Automated Scarecrow (Scarecrow Otomatis)

Sistem Pengusir Hama Otomatis (Scarecrow) berbasis Internet of Things (IoT). Proyek ini menggunakan **ESP32** sebagai mikrokontroler utama yang dilengkapi dengan sensor gerak PIR, Motor Servo, dan Buzzer, serta dilengkapi dengan sistem monitoring berbasis web menggunakan **Laravel**.

## 📁 Struktur Repositori

Repositori ini terdiri dari dua bagian utama:

1. **`esp32-firmware/`**: Kode sumber untuk perangkat keras ESP32.
   - Ditulis dalam bahasa C++ menggunakan framework Arduino (PlatformIO).
   - Berfungsi membaca pergerakan dari sensor PIR.
   - Menggerakkan Servo dan membunyikan Buzzer saat mendeteksi gerakan.
   - Mengirimkan data deteksi dan *heartbeat* secara *real-time* ke server backend Laravel melalui HTTP POST (JSON).
   
2. **`scarecrow-monitoring/`**: Sistem backend dan dashboard monitoring.
   - Dibangun menggunakan *framework* **Laravel (PHP)** dan **Vite** untuk *frontend tooling*.
   - Menerima data pergerakan (log) dari ESP32.
   - Menampilkan status perangkat (online/offline) berdasarkan *heartbeat* dan riwayat pergerakan hama di area jangkauan sensor.

## 🛠️ Perangkat Keras yang Digunakan

- **Microcontroller**: ESP32 Development Board
- **Sensor**: PIR HC-SR501 (Sensor Gerak)
- **Aktuator**: Motor Servo SG90 / MG996R
- **Audio**: Buzzer 5V

## 🚀 Alur Kerja Sistem

1. Sensor PIR mendeteksi adanya pergerakan (HIGH).
2. Buzzer berbunyi selama 500ms untuk mengejutkan hama.
3. Motor Servo akan bergerak (sweep) dari 90° -> 0° -> 180° -> 90° beberapa kali untuk menggerakkan fisik orang-orangan sawah.
4. Perangkat ESP32 mengirim data log kejadian tersebut ke server Laravel melalui koneksi WiFi.
5. Sistem melakukan *cooldown* selama 8 detik sebelum siap mendeteksi gerakan kembali.
6. Server web menyimpan log waktu kejadian, yang dapat dipantau oleh pengguna lewat Dashboard Monitoring.

---
*Dibuat untuk keperluan sistem pertanian modern berbasis IoT.*
