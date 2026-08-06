<?php

namespace App\Livewire;

use App\Models\Detection;
use Livewire\Component;
use Livewire\Attributes\On;

class Dashboard extends Component
{
    /** @var array Daftar deteksi terbaru */
    public array $detections = [];

    /** @var int|null Status servo terakhir */
    public ?int $lastServoAngle = null;

    /** @var string Status perangkat */
    public string $deviceStatus = 'offline';

    /** @var string|null Waktu deteksi terakhir */
    public ?string $lastDetectedAt = null;

    /** @var array Info heartbeat terakhir */
    public array $heartbeatInfo = [];

    /** @var int Total deteksi hari ini */
    public int $todayCount = 0;

    public function mount(): void
    {
        $this->loadDetections();
        $this->loadHeartbeat();
    }

    /**
     * Dipanggil oleh wire:poll setiap 2 detik untuk refresh data
     */
    public function refreshData(): void
    {
        $this->loadDetections();
        $this->loadHeartbeat();
    }

    /**
     * Dipanggil saat ada event WebSocket baru dari Laravel Echo
     */
    #[On('newDetection')]
    public function handleNewDetection(array $detection): void
    {
        // Tambahkan di awal array (terbaru duluan)
        array_unshift($this->detections, $detection);

        // Batasi tampilan 50 data
        $this->detections = array_slice($this->detections, 0, 50);

        // Update state
        $this->lastServoAngle  = $detection['servo_angle'] ?? null;
        $this->lastDetectedAt  = $detection['detected_at'];
        $this->todayCount++;
    }

    /**
     * Dipanggil saat ada heartbeat dari ESP32
     */
    #[On('heartbeatUpdate')]
    public function handleHeartbeat(array $data): void
    {
        $this->deviceStatus  = $data['status'] ?? 'online';
        $this->heartbeatInfo = $data;
    }

    /**
     * Load data dari database saat mount
     */
    private function loadDetections(): void
    {
        $rows = Detection::latest('detected_at')->limit(50)->get();

        $this->detections = $rows->map(fn ($d) => [
            'id'          => $d->id,
            'device_id'   => $d->device_id,
            'event'       => $d->event,
            'servo_angle' => (int) $d->servo_angle,
            'detected_at' => $d->detected_at?->toISOString(),
        ])->toArray();

        if (count($this->detections) > 0) {
            $this->lastServoAngle = (int) $this->detections[0]['servo_angle'];
            $this->lastDetectedAt = $this->detections[0]['detected_at'];
        }

        $this->todayCount = Detection::whereDate('detected_at', today())->count();
    }

    private function loadHeartbeat(): void
    {
        $heartbeat = cache()->get('device_heartbeat_scarecrow-01');
        if ($heartbeat) {
            $this->deviceStatus  = 'online';
            $this->heartbeatInfo = $heartbeat;
            $this->lastServoAngle = (int) ($heartbeat['last_angle'] ?? $this->lastServoAngle);
        } else {
            $this->deviceStatus  = 'offline';
            $this->heartbeatInfo = [];
        }
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['title' => 'Scarecrow Monitoring Dashboard']);
    }
}
