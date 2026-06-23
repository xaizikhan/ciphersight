@extends('layouts.app')

@section('content')
    <!-- My Images Page -->
    <div class="page-content images-section" id="my-images-page">
        @include('layouts/header', [
            'title' => 'My Images',
            'sub_title' => 'Manage and view your uploaded images',
        ])

        <div class="images-stats">
            <div class="stat-card">
                <div class="stat-value" id="totalImagesCount">{{ $total_images }}</div>
                <div class="stat-label">Total Images</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="encryptedImagesCount">{{ $encrypted_images }}</div>
                <div class="stat-label">Encrypted</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="pendingImagesCount">{{ $pending_images }}</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="totalStorageUsed">{{ $totalBytes }}</div>
                <div class="stat-label">Storage Used</div>
            </div>
        </div>

        <div class="images-filter">
            <select class="filter-select" id="filterStatus">
                <option value="all">All Status</option>
                <option value="encrypted">Encrypted</option>
                <option value="pending">Pending</option>
                <option value="failed">Failed</option>
            </select>

            <select class="filter-select" id="filterAlgorithm">
                <option value="all">All Algorithms</option>
                <option value="quantum">Quantum</option>
                <option value="chaos">Chaos</option>
                <option value="dna">DNA</option>
            </select>

            <select class="filter-select" id="filterDate">
                <option value="all">All Time</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
            </select>

            <input type="text" class="filter-select" placeholder="Search images..." id="searchImages">
        </div>

        <div class="images-grid" id="imagesGrid">
            <!-- Images will be dynamically added here -->
            @if (isset($images) && !empty($images) && count($images) > 0)
                @foreach ($images as $k => $v)
                    @php
                        $created_time = $v->created_at->format('d/m/Y');
                        $status = strtoupper($v->status);
                        $algorithm_arr = implode(', ', $v->algorithms_used);
                        $algorithm = strtoupper($algorithm_arr);
                        $statusIcon = '';
                        $statusClass = '';
                        if ($v->status === 'encrypted') {
                            $statusIcon = 'fas fa-lock';
                            $statusClass = 'status-encrypted';
                        } elseif ($v->status === 'pending') {
                            $statusIcon = 'fas fa-clock';
                            $statusClass = 'status-pending';
                        } else {
                            $statusIcon = 'fas fa-exclamation-triangle';
                            $statusClass = 'status-failed';
                        }
                    @endphp
                    {{-- @dd($v) --}}
                    <div class="image-card empty-state">
                        <div class="image-preview">
                            <div class="image-placeholder">
                                <!-- <img src="{{ asset($v->encrypted_path) }}" alt="Image"> -->
                                <img src="{{ asset('storage/app/public/' . $v->original_path) }}" alt="Image">
                                <!-- <i class="fas fa-image"></i> -->
                            </div>
                            <div class="image-actions">
                                <div class="action-btn">
                                    <a href="{{ asset('storage/app/public/' . $v->original_path) }}" download>
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                                <div class="action-btn deleteImg" data-id="{{ $v->id }}">
                                    <i class="fas fa-trash"></i>
                                </div>
                            </div>
                        </div>
                        <div class="image-info">
                            <div class="image-name">{{ $v->original_name }}</div>
                            <div class="image-details">
                                <span>{{ \App\Helpers\ProjectHelper::formatBytes($v->file_size) }}</span>
                                <span>{{ $created_time }}</span>
                            </div>
                            <div class="image-status {{ $statusClass }}">
                                <i class="{{ $statusIcon }}"></i>
                                <span>{{ $status }} with {{ $algorithm }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="image-card empty-state">
                    <div class="image-preview">
                        <div class="image-placeholder">
                            <i class="fas fa-images"></i>
                        </div>
                    </div>

                    <div class="image-info" style="text-align: center;">
                        <div class="image-name">No images uploaded yet</div>
                        <div class="image-details">Upload your first image to get started</div>
                        <button class="btn btn-primary" onclick="switchPage('dashboard')"
                            style="width: 100%; margin-top: 10px;">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Images
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>


    <script>
        // =========================
        // 1. GET URL PARAMS ON LOAD
        // =========================
        const url = new URL(window.location.href);
        const params = url.searchParams;

        const search = params.get('search');
        const status = params.get('status');
        const algorithm = params.get('algorithm');
        const date = params.get('date');

        function set_data_to_filter() {
            if (search) {
                $('#searchImages').val(search);
            }
            if (status !== null) {
                $('#filterStatus').val(status);
            }
            if (algorithm !== null) {
                $('#filterAlgorithm').val(algorithm);
            }
            if (date) {
                $('#filterDate').val(date);
            }
        }

        set_data_to_filter();

        function updateURL(data) {
            const url = new URL(window.location.href);
            const params = url.searchParams;

            Object.keys(data).forEach(key => {
                const value = data[key];

                if (value !== null && value !== undefined && value !== '') {
                    params.set(key, value);
                } else {
                    params.delete(key);
                }
            });

            window.location.href = url.pathname + '?' + params.toString();
        }

        // =========================
        // 4. EVENTS
        // =========================
        $(document).on('input', '#searchImages', function() {
            applyFilters();
        });

        $(document).on('change', '#filterStatus', function() {
            applyFilters();
        });

        $(document).on('change', '#filterAlgorithm', function() {
            applyFilters();
        });

        $(document).on('change', '#filterDate', function() {
            applyFilters();
        });

        // =========================
        // 5. MAIN FILTER FUNCTION
        // =========================
        function applyFilters() {
            updateURL({
                search: $('#searchImages').val(),
                status: $('#filterStatus').val(),
                algorithm: $('#filterAlgorithm').val(),
                date: $('#filterDate').val()
            });
        }

        $(document).on('click', '.deleteImg', function() {

            let imageId = $(this).data('id');

            if (!confirm('Are you sure you want to delete this image?')) {
                return;
            }
            var $_this = $(this);
            $.ajax({
                url: 'delete-images/' + imageId,
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    showNotification(response.message, "success");
                    // Row remove karni ho
                    $_this.parents('.image-card').remove();
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                },
                error: function(xhr) {
                    showNotification("Something went wrong", "error");
                }
            });

        });
    </script>
@endsection
