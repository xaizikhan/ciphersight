@extends('layouts.app')

@section('content')
    <!-- Analytics Page -->
    <div class="page-content" id="analytics-page">

        @include('layouts/header', [
            'title' => 'Analytics Dashboard',
            'sub_title' => 'Performance metrics and encryption insights',
        ])
        <!-- Analytics Overview Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Total Encryptions</div>
                    <div class="card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <div class="card-value" id="totalEncryptions">{{ number_format($totalEncryptions) }}</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> +12% this month
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Success Rate</div>
                    <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                </div>
                <div class="card-value">{{ $successRate }}%</div>
                <div class="card-change {{ $successRate >= 95 ? 'positive' : '' }}">
                    <i class="fas fa-{{ $successRate >= 95 ? 'arrow-up' : 'minus' }}"></i>
                    {{ $successRate >= 95 ? 'Excellent' : 'Good' }}
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Avg. Processing Time</div>
                    <div class="card-icon"><i class="fas fa-stopwatch"></i></div>
                </div>
                <div class="card-value">
                    {{ $avgTime ? round($avgTime, 2) . 's' : 'N/A' }}
                </div>
                <div class="card-change">
                    <i class="fas fa-bolt"></i> Per image
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Best Algorithm</div>
                    <div class="card-icon"><i class="fas fa-trophy"></i></div>
                </div>
                <div class="card-value">{{ ucfirst($best) }}</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> Highest entropy
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-chart-bar"></i> Performance Metrics</h2>

            <div class="metrics-tabs">
                <div class="tab active" data-tab="encryption-trends">Encryption Trends</div>
                <div class="tab" data-tab="algorithm-performance">Algorithm Performance</div>
                <div class="tab" data-tab="security-metrics">Security Metrics</div>
                <div class="tab" data-tab="user-activity">User Activity</div>
            </div>

            <div class="chart-container">
                <canvas id="analyticsChart"></canvas>
            </div>
        </div>

        <!-- Algorithm Comparison -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-tachometer-alt"></i> Algorithm Performance Comparison
            </h2>

            <div class="results-grid">
                @foreach (['quantum' => '⚛️', 'chaos' => '🌀', 'dna' => '🧬'] as $algo => $icon)
                    <div class="result-card">
                        <div class="result-label">{{ $icon }} {{ ucfirst($algo) }} Algorithm</div>
                        <div class="result-value">
                            {{ $algoMetrics[$algo]['entropy'] ?? 'N/A' }}
                        </div>
                        <div class="result-label">Entropy Score</div>
                        <div style="margin-top:8px; font-size:11px; color:#8b82a8;">
                            NPCR: {{ $algoMetrics[$algo]['npcr'] ?? 'N/A' }}%
                            &nbsp;|&nbsp;
                            UACI: {{ $algoMetrics[$algo]['uaci'] ?? 'N/A' }}%
                        </div>
                        <div style="margin-top:4px; font-size:11px; color:#4e4768;">
                            {{ $algoMetrics[$algo]['count'] }} images
                        </div>
                    </div>
                @endforeach

                <div class="result-card" style="border-color: #a78bda;">
                    <div class="result-label">🏆 Best Overall</div>
                    <div class="result-value">{{ ucfirst($best) }}</div>
                    <div class="result-label">Based on all metrics</div>
                    <div style="margin-top:8px; font-size:11px; color:#a78bda;">
                        Entropy: {{ $algoMetrics[$best]['entropy'] ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Metrics -->
    <div class="section">
        <h2 class="section-title"><i class="fas fa-chart-pie"></i> Detailed Analytics</h2>

        <div class="algorithm-grid">
            <div class="algorithm-card">
                <div class="algorithm-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="algorithm-name">Security Score</div>
                <div class="algorithm-desc">Overall system security rating based on multiple factors</div>
                <div class="algorithm-stats">
                    <span>Current: 94/100</span>
                    <span>Trend: ↗ Improving</span>
                </div>
            </div>
            <div class="algorithm-card">
                <div class="algorithm-icon"><i class="fas fa-bolt"></i></div>
                <div class="algorithm-name">Processing Speed</div>
                <div class="algorithm-desc">Average encryption time across all algorithms</div>
                <div class="algorithm-stats">
                    <span>Avg: 0.24s</span>
                    <span>Best: 0.18s</span>
                </div>
            </div>
            <div class="algorithm-card">
                <div class="algorithm-icon"><i class="fas fa-database"></i></div>
                <div class="algorithm-name">Data Throughput</div>
                <div class="algorithm-desc">Total data processed in the last 30 days</div>
                <div class="algorithm-stats">
                    <span>Volume: 4.2 GB</span>
                    <span>Files: 1,247</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="section">
        <h2 class="section-title"><i class="fas fa-history"></i> Recent Activity</h2>
        <div class="history-table">
            <table>
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>File</th>
                        <th>Action</th>
                        <th>Algorithm</th>
                        <th>Result</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody id="analytics-activity">
                    {{-- Load time pe PHP data --}}
                    @forelse($recentActivity as $log)
                        <tr>
                            <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $log->image?->original_name ?? '-' }}</td>
                            <td>{{ ucfirst($log->action) }}</td>
                            <td>{{ implode(', ', (array) ($log->algorithms ?? [])) }}</td>
                            <td>
                                <span class="status-badge {{ $log->status === 'success' ? 'success' : 'error' }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td>{{ $log->duration_seconds ? $log->duration_seconds . 's' : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#4e4768; padding:20px;">
                                There's no activity at the moment — encrypt the image!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>


    <script>
        $(function () {
        
            let analyticsChart = null;
            let currentTab     = 'encryption-trends';
            let activityPage   = 2; // Page 1 already loaded from PHP
        
            // ── Chart load on page ready ────────────────────────
            loadChart('encryption-trends');
        
            // ── Tab click ───────────────────────────────────────
            $(document).on('click', '.tab', function () {
                $('.tab').removeClass('active');
                $(this).addClass('active');
                currentTab = $(this).data('tab');
                loadChart(currentTab);
            });
        
            // ── Load Chart via AJAX ─────────────────────────────
            function loadChart(tab) {
                $('#chartLoader').css('display', 'flex');
        
                $.ajax({
                    url    : 'analytics/chart-data',
                    method : 'GET',
                    data   : { tab },
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (data) {
                        renderChart(data);
                    },
                    error: function () {
                        showToast('Chart load nahi ho saka', 'error');
                    },
                    complete: function () {
                        $('#chartLoader').hide();
                    }
                });
            }
        
            function renderChart(data) {
                const ctx = document.getElementById('analyticsChart').getContext('2d');
        
                if (analyticsChart) {
                    analyticsChart.destroy();
                }
        
                analyticsChart = new Chart(ctx, {
                    type: data.type,
                    data: {
                        labels  : data.labels,
                        datasets: data.datasets,
                    },
                    options: {
                        responsive         : true,
                        maintainAspectRatio: false,
                        animation          : { duration: 500 },
                        scales: {
                            y: {
                                grid : { color: 'rgba(255,255,255,0.05)' },
                                ticks: { color: '#8b82a8' },
                            },
                            x: {
                                grid : { color: 'rgba(255,255,255,0.05)' },
                                ticks: { color: '#8b82a8' },
                            },
                        },
                        plugins: {
                            legend: {
                                labels: { color: '#e8e3f4', font: { size: 12 } }
                            },
                            title: {
                                display: true,
                                text   : data.title,
                                color  : '#e8e3f4',
                                font   : { size: 14 },
                            },
                        },
                    },
                });
            }
        
            // ── Load More Activity ──────────────────────────────
            $('#loadMoreBtn').on('click', function () {
                const btn = $(this);
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
        
                $.ajax({
                    url    : 'analytics/recent-activity',
                    method : 'GET',
                    data   : { page: activityPage },
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (res) {
                        if (res.data.length === 0) {
                            btn.text('No more records').prop('disabled', true);
                            return;
                        }
        
                        res.data.forEach(function (log) {
                            const badgeClass = log.status === 'success' ? 'success' : 'error';
                            const row = `
                                <tr>
                                    <td>${log.timestamp}</td>
                                    <td>${log.filename}</td>
                                    <td>${log.action}</td>
                                    <td>${log.algorithm || '-'}</td>
                                    <td><span class="status-badge ${badgeClass}">${log.status}</span></td>
                                    <td>${log.duration}</td>
                                </tr>`;
                            $('#analytics-activity').append(row);
                        });
        
                        activityPage++;
        
                        if (!res.has_more) {
                            btn.text('All records loaded').prop('disabled', true);
                        } else {
                            btn.prop('disabled', false)
                               .html('<i class="fas fa-chevron-down"></i> Load More');
                        }
                    },
                    error: function () {
                        showToast('Activity load nahi ho saki', 'error');
                        btn.prop('disabled', false)
                           .html('<i class="fas fa-chevron-down"></i> Load More');
                    }
                });
            });
        
            // ── Toast ───────────────────────────────────────────
            window.showToast = function (message, type = 'success') {
                const $t = $(`
                    <div style="position:fixed; bottom:24px; right:24px; padding:12px 20px;
                        background:${type === 'success' ? '#1d5c3e' : '#5c1d1d'};
                        border:1px solid ${type === 'success' ? '#3ecf8e' : '#e05c5c'};
                        color:#fff; border-radius:8px; font-size:13px; z-index:9999;">
                        ${message}
                    </div>`);
                $('body').append($t);
                setTimeout(() => { $t.fadeOut(300, () => $t.remove()); }, 3500);
            };
        
        });
        </script>
@endsection
