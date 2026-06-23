@extends('layouts.app')

@section('content')
    <!-- Analytics Page -->
    <div class="page-content" id="analytics-page">
        <div class="header">
            <div>
                <h1 class="header-title">Analytics Dashboard</h1>
                <div class="header-subtitle">Performance metrics and encryption insights</div>
            </div>
            <div class="user-actions">
                <button class="btn btn-secondary" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
                <button class="btn btn-primary" onclick="exportAnalytics()">
                    <i class="fas fa-download"></i> Export Report
                </button>
            </div>
        </div>

        <!-- Analytics Overview Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Total Encryptions</div>
                    <div class="card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <div class="card-value" id="totalEncryptions">1,247</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> +12% this month
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Success Rate</div>
                    <div class="card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="card-value" id="successRateAnalytics">98.7%</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> +2.3% from last month
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Avg. Processing Time</div>
                    <div class="card-icon">
                        <i class="fas fa-stopwatch"></i>
                    </div>
                </div>
                <div class="card-value" id="avgProcessingTime">0.24s</div>
                <div class="card-change">
                    <i class="fas fa-arrow-down"></i> -0.08s improvement
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Active Users</div>
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="card-value" id="activeUsers">342</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> +28 this week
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
                <div class="result-card">
                    <div class="result-label">Quantum Algorithm</div>
                    <div class="result-value">7.95</div>
                    <div class="result-label">Entropy Score</div>
                </div>
                <div class="result-card">
                    <div class="result-label">Chaos Algorithm</div>
                    <div class="result-value">7.89</div>
                    <div class="result-label">Entropy Score</div>
                </div>
                <div class="result-card">
                    <div class="result-label">DNA Algorithm</div>
                    <div class="result-value">7.92</div>
                    <div class="result-label">Entropy Score</div>
                </div>
                <div class="result-card">
                    <div class="result-label">Best Overall</div>
                    <div class="result-value">Quantum</div>
                    <div class="result-label">Based on all metrics</div>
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
                            <th>User</th>
                            <th>Action</th>
                            <th>Algorithm</th>
                            <th>Result</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody id="analytics-activity">
                        <tr>
                            <td>2024-01-15 14:23</td>
                            <td>musfirah@email.com</td>
                            <td>Image Encryption</td>
                            <td>Quantum</td>
                            <td><span class="status-badge success">Success</span></td>
                            <td>0.28s</td>
                        </tr>
                        <tr>
                            <td>2024-01-15 14:15</td>
                            <td>sarah.connor@email.com</td>
                            <td>Batch Encryption</td>
                            <td>Chaos</td>
                            <td><span class="status-badge success">Success</span></td>
                            <td>1.42s</td>
                        </tr>
                        <tr>
                            <td>2024-01-15 13:58</td>
                            <td>mi.musfirah@email.com</td>
                            <td>Image Encryption</td>
                            <td>DNA</td>
                            <td><span class="status-badge success">Success</span></td>
                            <td>0.31s</td>
                        </tr>
                        <tr>
                            <td>2024-01-15 13:42</td>
                            <td>demo@encryption.com</td>
                            <td>Image Encryption</td>
                            <td>Quantum</td>
                            <td><span class="status-badge success">Success</span></td>
                            <td>0.25s</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
