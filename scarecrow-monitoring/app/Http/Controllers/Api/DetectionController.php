<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Detection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DetectionController extends Controller
{
    /**
     * Simpan data deteksi dari ESP32 dan broadcast ke dashboard.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id'   => 'required|string|max:100',
            'event'       => 'required|string|max:100',
            'servo_angle' => 'nullable|integer|min:0|max:180',
            'timestamp'   => 'nullable',
        ]);

        $detection = Detection::create([
            'device_id'   => $validated['device_id'],
            'event'       => $validated['event'],
            'servo_angle' => $validated['servo_angle'] ?? null,
            'detected_at' => now(),
        ]);

        Log::info('[SCARECROW] Detection recorded', ['detection' => $detection->toArray()]);

        // HAPUS broadcast realtime karena Soketi tidak terinstall (mengakibatkan delay 2 detik)
        // try {
        //     broadcast(new \App\Events\DetectionRecorded($detection))->toOthers();
        // } catch (\Exception $e) {
        //     Log::warning('[SCARECROW] Broadcast failed (is Soketi running?): ' . $e->getMessage());
        // }

        return response()->json([
            'status' => 'ok',
            'data'   => $detection,
        ], 201);
    }

    /**
     * Ambil 50 deteksi terbaru untuk dashboard.
     */
    public function index()
    {
        $detections = Detection::latest('detected_at')->limit(50)->get();
        return response()->json($detections);
    }

    /**
     * Terima heartbeat dari ESP32 untuk mengetahui device masih hidup.
     */
    public function heartbeat(Request $request)
    {
        $data = $request->validate([
            'device_id'  => 'required|string',
            'status'     => 'required|string',
            'uptime_ms'  => 'nullable|integer',
            'last_angle' => 'nullable|integer',
            'free_heap'  => 'nullable|integer',
        ]);

        // Cache heartbeat di session/cache untuk ditampilkan di dashboard
        cache()->put(
            "device_heartbeat_{$data['device_id']}",
            array_merge($data, ['received_at' => now()->toISOString()]),
            now()->addSeconds(30)  // 30 detik TTL — tetap ONLINE selama sweep servo
        );

        Log::info('[SCARECROW] Heartbeat received', $data);

        // HAPUS broadcast realtime karena Soketi tidak terinstall
        // try {
        //     broadcast(new \App\Events\HeartbeatUpdated($data))->toOthers();
        // } catch (\Exception $e) {
        //     Log::warning('[SCARECROW] Heartbeat broadcast failed: ' . $e->getMessage());
        // }

        return response()->json(['status' => 'ok', 'received_at' => now()]);
    }

    /**
     * Status perangkat (untuk polling atau initial load dashboard).
     */
    public function deviceStatus(string $deviceId)
    {
        $heartbeat = cache()->get("device_heartbeat_{$deviceId}");

        return response()->json([
            'device_id' => $deviceId,
            'online'    => $heartbeat !== null,
            'heartbeat' => $heartbeat,
        ]);
    }
}
