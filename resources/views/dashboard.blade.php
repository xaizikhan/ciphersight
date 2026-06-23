@extends('layouts.app')

@section('content')
    <!-- Dashboard Page -->
    <div class="page-content" id="dashboard-page">
        @include('layouts/header', [
            'title' => 'Encryption Dashboard',
            'sub_title' => 'Image Encryption & Analysis Platform',
        ])

        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Total Images</div>
                    <div class="card-icon">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
                <div class="card-value" id="totalImages">{{ $total_images }}</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> +0 today
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Encrypted Today</div>
                    <div class="card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <div class="card-value" id="encryptedToday">{{ $encrypted_images }}</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> +0 today
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Best Algorithm</div>
                    <div class="card-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                </div>
                <div class="card-value" id="bestAlgorithm">-</div>
                <div class="card-change">Based on entropy</div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Storage Used</div>
                    <div class="card-icon">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
                <div class="card-value" id="storageUsed">{{ $totalBytes }}</div>
                <div class="card-change">5 GB available</div>
            </div>
        </div>

        <!-- Upload Section -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-cloud-upload-alt"></i> Upload Images</h2>
            <div class="upload-area" id="uploadArea">
                <div class="upload-icon"><i class="fas fa-file-upload"></i></div>
                <div class="upload-text">Drag & Drop your images here or click to browse</div>
                <div class="upload-subtext">Supports JPG, PNG, BMP, GIF (Max 1000 images, 50MB each)</div>
                <button class="btn btn-primary">
                    <i class="fas fa-folder-open"></i> Browse Files
                </button>
                <input type="file" class="file-input" id="fileInput" multiple accept="image/*">
            </div>
            <button class="btn btn-primary" id="processBtn" onclick="processImages()">
                <i class="fas fa-cog"></i> Process Uploaded Images
            </button>

            <div class="selected-files">
                <h3 style="margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-file-image"></i> Selected Files
                </h3>
                <ul class="file-list" id="fileList">
                    <li class="file-item">
                        <div class="file-info">
                            <div class="file-icon"><i class="fas fa-image"></i></div>
                            <div>
                                <div class="file-name">No files selected</div>
                                <div class="file-size">Upload some images to get started</div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Algorithm Selection -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-laptop-code"></i> Select Encryption Algorithm</h2>
            <div class="algorithm-grid" id="algorithmGrid"
                data-default="{{ auth()->user()->getSettings()->default_algorithm }}">
                <div class="algorithm-card" data-algo="quantum">
                    <div class="algorithm-icon">⚛️</div>
                    <div class="algorithm-name">Quantum</div>
                    <div class="algorithm-desc">Quantum-resistant encryption using quantum key distribution
                    </div>
                </div>
                <div class="algorithm-card" data-algo="chaos">
                    <div class="algorithm-icon">🌀</div>
                    <div class="algorithm-name">Chaos</div>
                    <div class="algorithm-desc">Chaos-based encryption with non-linear dynamics</div>
                </div>
                <div class="algorithm-card" data-algo="dna">
                    <div class="algorithm-icon">🧬</div>
                    <div class="algorithm-name">DNA</div>
                    <div class="algorithm-desc">DNA computing encryption with biological algorithms</div>
                </div>
            </div>
            <div id="selectedAlgorithm"
                style="margin-top: 15px; font-weight: 600; color: #9d86b8; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-check-circle"></i> No algorithm selected
            </div>
        </div>

        <!-- Processing Animation -->
        <div class="processing" id="processing">
            <div class="spinner"></div>
            <h3>Processing Images & Running Encryption</h3>
            <p>This may take a few moments...</p>
        </div>

        <!-- Results Section -->
        <div class="section" id="resultsSection">
            <h2 class="section-title"><i class="fas fa-chart-bar"></i> Encryption Results</h2>

            <div class="metrics-tabs">
                <div class="tab active" data-tab="entropy" load-chart="true">Entropy Analysis</div>
                <div class="tab" data-tab="npcr" load-chart="true">NPCR Test</div>
                <div class="tab" data-tab="uaci" load-chart="true">UACI Test</div>
                <div class="tab" data-tab="comparison" load-chart="true">Algorithm Comparison</div>
                <div class="tab" data-tab="correlation" load-chart="true">Correlation Analysis</div>
            </div>

            <div class="chart-container">
                <div class="chart-placeholder" id="chartPlaceholder">
                    <i class="fas fa-chart-bar"></i>
                    <div>Run encryption to see results</div>
                    <div style="font-size: 0.9rem; margin-top: 10px;">Charts will display performance metrics
                        for selected algorithms</div>
                </div>
                <canvas id="resultsChart"></canvas>
            </div>

            <div class="results-grid">
                <div class="result-card">
                    <div class="result-label">Best Entropy</div>
                    <div class="result-value" id="bestEntropy">-</div>
                    <div class="result-label">Higher is better (Max: 8)</div>
                </div>
                <div class="result-card">
                    <div class="result-label">Best NPCR</div>
                    <div class="result-value" id="bestNPCR">-</div>
                    <div class="result-label">Closer to 99.61% is better</div>
                </div>
                <div class="result-card">
                    <div class="result-label">Best UACI</div>
                    <div class="result-value" id="bestUACI">-</div>
                    <div class="result-label">Closer to 33.46% is better</div>
                </div>
                <div class="result-card">
                    <div class="result-label">Processing Time</div>
                    <div class="result-value" id="processingTime">-</div>
                    <div class="result-label">Lower is better</div>
                </div>
            </div>
        </div>
    </div>


    <script>
      
    </script>
@endsection
