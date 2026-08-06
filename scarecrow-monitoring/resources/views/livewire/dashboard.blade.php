<div wire:poll.1s="refreshData">
<style>
/* ================================================
   DASHBOARD COMPONENTS
   ================================================ */

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.stat-card:hover {
    border-color: var(--border-glow);
    transform: translateY(-2px);
    box-shadow: var(--glow-blue);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
}
.stat-card.green::before  { background: linear-gradient(90deg, transparent, var(--accent-green), transparent); }
.stat-card.red::before    { background: linear-gradient(90deg, transparent, var(--accent-red), transparent); }
.stat-card.blue::before   { background: linear-gradient(90deg, transparent, var(--accent-blue), transparent); }
.stat-card.orange::before { background: linear-gradient(90deg, transparent, var(--accent-orange), transparent); }

.stat-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    margin-bottom: 16px;
}
.stat-card.green  .stat-icon { background: rgba(16,217,113,0.12); }
.stat-card.red    .stat-icon { background: rgba(255,77,109,0.12); }
.stat-card.blue   .stat-icon { background: rgba(99,120,255,0.12); }
.stat-card.orange .stat-icon { background: rgba(255,140,66,0.12); }

.stat-value {
    font-size: 2rem;
    font-weight: 800;
    font-family: 'JetBrains Mono', monospace;
    letter-spacing: -1px;
    line-height: 1;
    margin-bottom: 6px;
}
.stat-card.green  .stat-value { color: var(--accent-green); }
.stat-card.red    .stat-value { color: var(--accent-red); }
.stat-card.blue   .stat-value { color: var(--accent-blue); }
.stat-card.orange .stat-value { color: var(--accent-orange); }

.stat-label {
    font-size: 0.78rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-weight: 500;
}

/* Device Status Badge */
.device-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}
.device-status.online {
    background: rgba(16,217,113,0.12);
    color: var(--accent-green);
    border: 1px solid rgba(16,217,113,0.3);
}
.device-status.offline {
    background: rgba(255,77,109,0.12);
    color: var(--accent-red);
    border: 1px solid rgba(255,77,109,0.3);
}

/* Pulse dot */
.pulse-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
}
.online .pulse-dot {
    background: var(--accent-green);
    box-shadow: 0 0 0 0 rgba(16,217,113, 0.6);
    animation: pulse-green 1.5s infinite;
}
.offline .pulse-dot {
    background: var(--accent-red);
}

@keyframes pulse-green {
    0%   { box-shadow: 0 0 0 0 rgba(16,217,113,0.6); }
    70%  { box-shadow: 0 0 0 8px rgba(16,217,113,0); }
    100% { box-shadow: 0 0 0 0 rgba(16,217,113,0); }
}

/* Servo Gauge */
.servo-gauge-container {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 28px;
    margin-bottom: 28px;
}
.servo-gauge-container h2 {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-secondary);
    margin-bottom: 20px;
    font-weight: 600;
}

.gauge-wrap {
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
}

.gauge-svg-wrap {
    flex-shrink: 0;
}

.gauge-info {
    flex: 1;
    min-width: 200px;
}

.angle-display {
    font-size: 4rem;
    font-weight: 800;
    font-family: 'JetBrains Mono', monospace;
    color: var(--accent-cyan);
    letter-spacing: -2px;
    line-height: 1;
    margin-bottom: 8px;
}
.angle-display span {
    font-size: 2rem;
    color: var(--text-secondary);
}

.angle-desc {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 20px;
}

.angle-bar-track {
    height: 8px;
    background: rgba(255,255,255,0.06);
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 6px;
}
.angle-bar-fill {
    height: 100%;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--accent-blue), var(--accent-cyan));
    transition: width 0.6s ease;
}
.angle-bar-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: var(--text-muted);
    font-family: 'JetBrains Mono', monospace;
}

/* Main grid */
.main-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 24px;
}

@media (max-width: 900px) {
    .main-grid { grid-template-columns: 1fr; }
}

/* Detection History Table */
.card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
}
.card-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.card-header h2 {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-secondary);
    font-weight: 600;
}
.badge {
    font-size: 0.7rem;
    padding: 4px 10px;
    border-radius: 50px;
    font-weight: 600;
    font-family: 'JetBrains Mono', monospace;
    background: rgba(99,120,255,0.15);
    color: var(--accent-blue);
    border: 1px solid rgba(99,120,255,0.25);
}

.detection-table {
    width: 100%;
    border-collapse: collapse;
}
.detection-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-muted);
    font-weight: 600;
    border-bottom: 1px solid var(--border);
}
.detection-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.03);
    transition: background 0.2s;
}
.detection-table tbody tr:hover {
    background: rgba(255,255,255,0.02);
}
.detection-table td {
    padding: 14px 16px;
    font-size: 0.85rem;
    color: var(--text-primary);
}
.detection-table .time-col {
    color: var(--text-secondary);
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.8rem;
}
.empty-state {
    padding: 40px;
    text-align: center;
    color: var(--text-muted);
    font-size: 0.9rem;
}
</style>

    <!-- STATS GRID -->
    <div class="stats-grid">
        <!-- Status Perangkat -->
        <div class="stat-card {{ $deviceStatus === 'online' ? 'green' : 'red' }}">
            <div class="stat-icon">
                @if($deviceStatus === 'online') 🟢 @else 🔴 @endif
            </div>
            <div class="stat-value">
                <div class="device-status {{ $deviceStatus }}">
                    <div class="pulse-dot"></div>
                    {{ strtoupper($deviceStatus) }}
                </div>
            </div>
            <div class="stat-label">STATUS PERANGKAT</div>
        </div>

        <!-- Deteksi Hari Ini -->
        <div class="stat-card blue">
            <div class="stat-icon">🎯</div>
            <div class="stat-value">{{ $todayCount }}</div>
            <div class="stat-label">DETEKSI HARI INI</div>
        </div>

        <!-- Sudut Servo Terakhir -->
        <div class="stat-card orange">
            <div class="stat-icon">⚙️</div>
            <div class="stat-value">{{ $lastServoAngle ?? 90 }}°</div>
            <div class="stat-label">SUDUT SERVO TERAKHIR</div>
        </div>

        <!-- Total Riwayat Tersimpan -->
        <div class="stat-card green">
            <div class="stat-icon">📊</div>
            <div class="stat-value">{{ count($detections) }}</div>
            <div class="stat-label">TOTAL RIWAYAT (50 Terbaru)</div>
        </div>
    </div>

    <!-- MAIN GRID (Gauge + Table) -->
    <div class="main-grid">
        
        <!-- LEFT COLUMN: SERVO GAUGE -->
        <div>
            <div class="servo-gauge-container">
                <h2>Posisi Servo Saat Ini</h2>
                
                <div class="gauge-wrap">
                    <div class="gauge-svg-wrap">
                        @php
                            $angle = $lastServoAngle ?? 90;
                            // Calculate SVG dash array for half circle gauge
                            $percent = $angle / 180;
                            $dasharray = 220; // Approx circumference of half circle (pi * r = 3.14 * 70 = 220)
                            $dashoffset = $dasharray - ($dasharray * $percent);
                        @endphp
                        <svg width="200" height="110" viewBox="0 0 200 110">
                            <defs>
                                <linearGradient id="gaugeGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="var(--accent-blue)" />
                                    <stop offset="100%" stop-color="var(--accent-cyan)" />
                                </linearGradient>
                            </defs>
                            <!-- Track -->
                            <path d="M 20 90 A 70 70 0 0 1 180 90" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="15" stroke-linecap="round" />
                            <!-- Fill -->
                            <path d="M 20 90 A 70 70 0 0 1 180 90" fill="none" stroke="url(#gaugeGrad)" stroke-width="15" stroke-linecap="round" 
                                  stroke-dasharray="{{ $dasharray }}" stroke-dashoffset="{{ $dashoffset }}" 
                                  style="transition: stroke-dashoffset 0.5s ease-out;" />
                        </svg>
                    </div>

                    <div class="gauge-info">
                        <div class="angle-display">
                            {{ $angle }}<span>°</span>
                        </div>
                        <div class="angle-desc">
                            @if($angle == 90)
                                Menghadap lurus ke depan (Standby).
                            @elseif($angle > 90)
                                Sedang mengarah ke kanan.
                            @else
                                Sedang mengarah ke kiri.
                            @endif
                        </div>
                        
                        <div class="angle-bar-track">
                            <div class="angle-bar-fill" style="width: {{ ($angle/180)*100 }}%;"></div>
                        </div>
                        <div class="angle-bar-labels">
                            <span>0°</span>
                            <span>90°</span>
                            <span>180°</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: DETECTIONS TABLE -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h2>Riwayat Deteksi (Top 50)</h2>
                    <div class="badge">Live</div>
                </div>
                
                @if(count($detections) > 0)
                <div style="max-height: 500px; overflow-y: auto;">
                    <table class="detection-table">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Sudut Servo</th>
                                <th>Waktu (WIB)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detections as $det)
                            <tr>
                                <td>
                                    @if($det['event'] == 'motion_detected')
                                        <span style="color: var(--accent-red);">🔴 Gerakan</span>
                                    @else
                                        {{ $det['event'] }}
                                    @endif
                                </td>
                                <td>{{ $det['servo_angle'] }}°</td>
                                <td class="time-col">
                                    {{ \Carbon\Carbon::parse($det['detected_at'])->timezone('Asia/Jakarta')->format('d/m H:i:s') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    Belum ada riwayat deteksi.
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
