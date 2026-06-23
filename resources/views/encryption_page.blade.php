@extends('layouts.app')

@section('content')
    <!-- Encryption Page -->
    <div class="page-content" id="encryption-page">
        <div class="header">
            <div>
                <h1 class="header-title">Image Encryption</h1>
                <div class="header-subtitle">Secure your images with advanced encryption algorithms</div>
            </div>
            <div class="user-actions">
                <button class="btn btn-secondary" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
                <button class="btn btn-primary" onclick="runBatchEncryption()">
                    <i class="fas fa-play-circle"></i> Encrypt All Selected
                </button>
            </div>
        </div>


        <!-- Quick Stats -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Ready to Encrypt</div>
                    <div class="card-icon">
                        <i class="fas fa-lock-open"></i>
                    </div>
                </div>
                <div class="card-value" id="readyToEncrypt">0</div>
                <div class="card-change">Images pending encryption</div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Encryption Queue</div>
                    <div class="card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="card-value" id="encryptionQueue">0</div>
                <div class="card-change">In progress</div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Success Rate</div>
                    <div class="card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="card-value" id="successRate">100%</div>
                <div class="card-change">Last 30 days</div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Avg. Time</div>
                    <div class="card-icon">
                        <i class="fas fa-stopwatch"></i>
                    </div>
                </div>
                <div class="card-value" id="avgEncryptionTime">0.2s</div>
                <div class="card-change">Per image</div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title"><i class="fas fa-images"></i> Select Images to Encrypt</h2>
            <div class="images-grid" id="encryption-images-grid">
                <!-- Images available for encryption will be listed here -->
                <div class="image-card" onclick="toggleImageSelection(this)" data-image-id="1">
                    <div class="image-preview">
                        <div class="image-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="selection-indicator">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="section">
            <h2 class="section-title"><i class="fas fa-laptop-code"></i> Encryption Settings</h2>

            <div class="algorithm-grid">
                <div class="algorithm-card selected" data-algo="quantum">
                    <div class="algorithm-icon">⚛️</div>
                    <div class="algorithm-name">Quantum</div>
                    <div class="algorithm-desc">Highest security level</div>
                    <div class="algorithm-stats">
                        <span>Entropy: 7.95</span>
                        <span>Time: 0.3s</span>
                    </div>
                </div>
                <div class="algorithm-card" data-algo="chaos">
                    <div class="algorithm-icon">🌀</div>
                    <div class="algorithm-name">Chaos</div>
                    <div class="algorithm-desc">Fast & secure</div>
                    <div class="algorithm-stats">
                        <span>Entropy: 7.89</span>
                        <span>Time: 0.1s</span>
                    </div>
                </div>
                <div class="algorithm-card" data-algo="dna">
                    <div class="algorithm-icon">🧬</div>
                    <div class="algorithm-name">DNA</div>
                    <div class="algorithm-desc">Bio-inspired</div>
                    <div class="algorithm-stats">
                        <span>Entropy: 7.92</span>
                        <span>Time: 0.2s</span>
                    </div>
                </div>
            </div>

            <div class="encryption-options">
                <h3><i class="fas fa-cog"></i> Advanced Options</h3>
                <div class="options-grid">
                    <div class="option-group">
                        <label class="option-label">
                            <input type="checkbox" checked> Preserve metadata
                        </label>
                        <label class="option-label">
                            <input type="checkbox"> Add digital signature
                        </label>
                    </div>
                    <div class="option-group">
                        <label class="option-label">
                            <input type="checkbox"> Compress after encryption
                        </label>
                        <label class="option-label">
                            <input type="checkbox" checked> Generate security report
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title"><i class="fas fa-history"></i> Encryption History</h2>
            <div class="history-table">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Algorithm</th>
                            <th>Status</th>
                            <th>Time</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="encryption-history">
                        <!-- Encryption history will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
