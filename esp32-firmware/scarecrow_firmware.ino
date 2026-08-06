/*
 * ============================================================
 * SCARECROW OTOMATIS - ESP32 Firmware v3.0
 * Hardware: ESP32 + PIR HC-SR501 + Servo SG90/MG996R + Buzzer 5V
 * Backend : Laravel API via HTTP POST JSON
 * ============================================================
 *
 * ALUR KERJA:
 *  1. PIR HIGH → Buzzer berbunyi 500ms → Buzzer mati
 *  2. Servo sweep: 90→0→180→90 (beberapa kali)
 *  3. Data dikirim ke server Laravel
 *  4. Cooldown 8 detik, lalu siap deteksi lagi
 * ============================================================
 */

#include <Arduino.h>
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>

// ============================================================
// *** KONFIGURASI — SESUAIKAN ***
// ============================================================
const char* WIFI_SSID     = "Dikunci_2 2";    // nama WiFi
const char* WIFI_PASSWORD = "198765okeoke";    // password WiFi
const char* API_BASE_URL  = "http://10.41.210.121:8000"; // IP laptop
const char* DEVICE_ID     = "scarecrow-01";

// *** PIN — Sesuaikan dengan rangkaian ***
#define PIN_PIR     27    // Output PIR HC-SR501
#define PIN_SERVO   26    // Signal servo
#define PIN_BUZZER  25    // Buzzer +

// *** TIMING ***
#define COOLDOWN_MS   8000   // jeda minimal antar deteksi
#define HEARTBEAT_MS  5000   // heartbeat ke server tiap 5 detik
#define HTTP_TIMEOUT  5000   // timeout request HTTP

// ============================================================
// VARIABEL GLOBAL
// ============================================================
Servo          myServo;
unsigned long  lastTrigger   = 0;
unsigned long  lastHeartbeat = 0;
int            currentAngle  = 90;
bool           isBusy        = false;  // sedang sweep atau tidak

// ============================================================
// DEKLARASI FUNGSI
// ============================================================
void  connectWiFi();
void  doSweepSequence();     // Seluruh aksi: buzzer + servo sweep
void  moveServoPaused(int targetAngle, int holdMs);
void  sendDetection(int angle);
void  sendHeartbeat();
bool  httpPost(const String& endpoint, const String& payload);

// ============================================================
// SETUP
// ============================================================
void setup() {
  Serial.begin(115200);
  delay(300);
  Serial.println("\n===========================================");
  Serial.println("   SCARECROW v3.0  BOOTING...");
  Serial.println("===========================================");

  // --- Init pin ---
  pinMode(PIN_PIR,    INPUT);          // PIR output digital
  pinMode(PIN_BUZZER, OUTPUT);
  digitalWrite(PIN_BUZZER, LOW);       // Buzzer MATI saat boot

  // --- Init servo ---
  // Attach tanpa parameter custom pulse agar lebih kompatibel
  myServo.setPeriodHertz(50);
  myServo.attach(PIN_SERVO);           // Standard attach
  delay(100);
  myServo.write(90);                   // Posisi tengah
  currentAngle = 90;
  delay(800);                          // Beri waktu servo ke posisi tengah

  Serial.println("[SERVO] Inisialisasi - posisi tengah 90°");

  // --- Cek buzzer saat boot (bunyi sebentar sebagai tanda siap) ---
  Serial.println("[BUZZER] Tes startup...");
  digitalWrite(PIN_BUZZER, HIGH);
  delay(200);
  digitalWrite(PIN_BUZZER, LOW);
  delay(200);
  digitalWrite(PIN_BUZZER, HIGH);
  delay(200);
  digitalWrite(PIN_BUZZER, LOW);
  Serial.println("[BUZZER] OK");

  // --- Koneksi WiFi ---
  connectWiFi();

  // --- Heartbeat pertama ---
  if (WiFi.status() == WL_CONNECTED) {
    sendHeartbeat();
  }
  lastHeartbeat = millis();

  Serial.println("\n=========================================");
  Serial.println("   SIAP! Menunggu gerakan dari PIR...");
  Serial.println("=========================================\n");
}

// ============================================================
// MAIN LOOP
// ============================================================
void loop() {
  unsigned long now = millis();

  // --------------------------------------------------------
  // Auto-reconnect WiFi jika terputus
  // --------------------------------------------------------
  if (WiFi.status() != WL_CONNECTED) {
    static unsigned long lastReconnectAttempt = 0;
    if (now - lastReconnectAttempt >= 10000) {  // coba reconnect tiap 10 detik
      lastReconnectAttempt = now;
      Serial.println("[WiFi] Koneksi terputus! Mencoba reconnect...");
      WiFi.disconnect();
      delay(500);
      WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
      // Tunggu maks 8 detik
      unsigned long t = millis();
      while (WiFi.status() != WL_CONNECTED && millis() - t < 8000) {
        delay(500);
        Serial.print(".");
      }
      Serial.println();
      if (WiFi.status() == WL_CONNECTED) {
        Serial.printf("[WiFi] ✓ Reconnect berhasil! IP: %s\n", WiFi.localIP().toString().c_str());
      } else {
        Serial.println("[WiFi] ✗ Reconnect gagal, coba lagi nanti...");
      }
    }
    return;  // Skip sisa loop sampai WiFi terhubung kembali
  }

  // --------------------------------------------------------
  // Heartbeat berkala ke server (non-blocking)
  // --------------------------------------------------------
  if (!isBusy && (now - lastHeartbeat >= HEARTBEAT_MS)) {
    lastHeartbeat = now;
    sendHeartbeat();
  }

  // --------------------------------------------------------
  // Baca sensor PIR
  // --------------------------------------------------------
  bool pirHigh = (digitalRead(PIN_PIR) == HIGH);

  // Debug PIR terus menerus (hapus komentar jika ingin debug)
  // Serial.printf("[PIR] = %s\n", pirHigh ? "HIGH" : "LOW");

  // --------------------------------------------------------
  // Trigger deteksi — hanya jika:
  //   1. Tidak sedang sweep (isBusy == false)
  //   2. PIR HIGH
  //   3. Cooldown sudah habis
  // --------------------------------------------------------
  if (!isBusy && pirHigh) {
    unsigned long elapsed = now - lastTrigger;
    bool  cooldownOk = (lastTrigger == 0) || (elapsed >= COOLDOWN_MS);

    if (cooldownOk) {
      // ====== DETEKSI VALID! ======
      Serial.println("============================================");
      Serial.println("[PIR] *** GERAKAN TERDETEKSI! ***");
      Serial.println("============================================");

      lastTrigger = now;
      isBusy      = true;

      // Kirim data ke server DULU dengan angle 180 (posisi sweep)
      if (WiFi.status() == WL_CONNECTED) {
        sendDetection(180);
      }

      // Jalankan seluruh urutan aksi (blocking ~7 detik)
      doSweepSequence();

      isBusy        = false;
      lastHeartbeat = millis();  // reset timer heartbeat

      // Kirim heartbeat setelah selesai sweep supaya status langsung ONLINE lagi
      if (WiFi.status() == WL_CONNECTED) {
        sendHeartbeat();
      }

      Serial.println("[PIR] Cooldown 8 detik...\n");

    } else {
      // Masih cooldown — tampilkan setiap 2 detik saja
      static unsigned long lastCooldownPrint = 0;
      if (now - lastCooldownPrint >= 2000) {
        lastCooldownPrint = now;
        long sisa = (long)(COOLDOWN_MS - elapsed) / 1000;
        if (sisa < 0) sisa = 0;
        Serial.printf("[PIR] Cooldown... sisa %ld detik\n", sisa);
      }
    }
  }

  // --------------------------------------------------------
  // Status debug tiap 5 detik saat idle
  // --------------------------------------------------------
  if (!isBusy) {
    static unsigned long lastStatus = 0;
    if (now - lastStatus >= 5000) {
      lastStatus = now;
      Serial.printf("[STATUS] WiFi:%s | PIR:%s | Servo:%d°\n",
        (WiFi.status() == WL_CONNECTED) ? "OK" : "PUTUS",
        pirHigh ? "HIGH" : "LOW",
        currentAngle);
    }
  }

  delay(50);  // sampling rate 20Hz
}

// ============================================================
// URUTAN AKSI LENGKAP: Buzzer → Servo Sweep → Kembali
// Fungsi ini BLOCKING (~7 detik total)
// ============================================================
void doSweepSequence() {

  // ---- FASE 1: Buzzer bunyi 500ms ----
  Serial.println("[BUZZER] ON - 4000ms");
  digitalWrite(PIN_BUZZER, HIGH);
  delay(4000);
  digitalWrite(PIN_BUZZER, LOW);
  Serial.println("[BUZZER] OFF");
  delay(200);

  // ---- FASE 2: Sweep Servo ----
  Serial.println("[SERVO] Mulai sweep...");

  // Sweep ke kanan (180°)
  moveServoPaused(180, 700);

  // Sweep ke kiri (0°)
  moveServoPaused(0, 700);

  // Sweep kanan lagi (160°)
  moveServoPaused(160, 600);

  // Sweep kiri lagi (20°)
  moveServoPaused(20, 600);

  // Sweep kanan (160°)
  moveServoPaused(160, 600);

  // Sweep kiri (20°)
  moveServoPaused(20, 600);

  // ---- FASE 3: Kembali ke tengah ----
  moveServoPaused(90, 600);

  Serial.println("[SERVO] Kembali tengah. SELESAI.");
}

// ============================================================
// GERAKKAN SERVO ke targetAngle, tunggu holdMs milidetik
// ============================================================
void moveServoPaused(int targetAngle, int holdMs) {
  currentAngle = targetAngle;
  myServo.write(targetAngle);
  Serial.printf("[SERVO] → %d°\n", targetAngle);
  // TIDAK kirim HTTP di sini — bisa menyebabkan hang karena blocking
  delay(holdMs);
}

// ============================================================
// KIRIM DATA DETEKSI
// ============================================================
void sendDetection(int angle) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("[HTTP] Skip kirim deteksi - WiFi tidak terhubung");
    return;
  }
  Serial.println("[HTTP] Mengirim data deteksi...");

  StaticJsonDocument<256> doc;
  doc["device_id"]   = DEVICE_ID;
  doc["event"]       = "motion_detected";
  doc["servo_angle"] = angle;
  doc["timestamp"]   = millis();

  String payload;
  serializeJson(doc, payload);

  if (httpPost("/api/detections", payload)) {
    Serial.println("[HTTP] ✓ Deteksi berhasil dikirim");
  } else {
    Serial.println("[HTTP] ✗ Gagal kirim deteksi");
  }
}

// ============================================================
// KIRIM HEARTBEAT
// ============================================================
void sendHeartbeat() {
  if (WiFi.status() != WL_CONNECTED) return;

  StaticJsonDocument<256> doc;
  doc["device_id"]  = DEVICE_ID;
  doc["status"]     = "online";
  doc["uptime_ms"]  = millis();
  doc["last_angle"] = currentAngle;
  doc["free_heap"]  = ESP.getFreeHeap();

  String payload;
  serializeJson(doc, payload);

  httpPost("/api/heartbeat", payload);
}

// ============================================================
// HTTP POST
// ============================================================
bool httpPost(const String& endpoint, const String& payload) {
  String url = String(API_BASE_URL) + endpoint;

  HTTPClient http;
  http.begin(url);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept",       "application/json");
  http.setTimeout(HTTP_TIMEOUT);

  int code = http.POST(payload);
  http.end();

  Serial.printf("[HTTP] POST %s → %d\n", endpoint.c_str(), code);
  return (code >= 200 && code < 300);
}

// ============================================================
// KONEKSI WIFI
// ============================================================
void connectWiFi() {
  Serial.printf("[WiFi] Menghubungkan ke \"%s\"", WIFI_SSID);
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  unsigned long start = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - start < 15000) {
    delay(500);
    Serial.print(".");
  }
  Serial.println();

  if (WiFi.status() == WL_CONNECTED) {
    Serial.printf("[WiFi] ✓ Terhubung! IP: %s\n", WiFi.localIP().toString().c_str());
  } else {
    Serial.println("[WiFi] ✗ Tidak bisa konek. Lanjut tanpa WiFi.");
  }
}
