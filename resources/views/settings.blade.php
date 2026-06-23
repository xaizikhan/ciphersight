@extends('layouts.app')

@php
    $tab = request()->get('tab') ?? 'encryption';
@endphp
@section('content')
    <div class="page-content" id="settings-page">

        @include('layouts/header', [
            'title' => 'Settings',
            'sub_title' => 'Configure your encryption preferences and account settings',
        ])

        <!-- Settings Tabs -->
        <div class="metrics-tabs">
            <div class="tab {{ $tab == 'encryption' ? 'active' : '' }}" data-tab="encryption">Encryption</div>
            <div class="tab {{ $tab == 'account' ? 'active' : '' }}" data-tab="account">Account</div>
            <div class="tab {{ $tab == 'privacy' ? 'active' : '' }}" data-tab="privacy">Privacy</div>
            <div class="tab {{ $tab == 'notifications' ? 'active' : '' }}" data-tab="notifications">Notifications</div>
            <div class="tab {{ $tab == 'advanced' ? 'active' : '' }}" data-tab="advanced">Advanced</div>
        </div>

        <!-- Encryption Settings -->
        <div class="settings-tab-content {{ $tab == 'encryption' ? 'active' : '' }}" id="encryption-tab">
            <form method="POST" action="{{ route('save-encryption-setting') }}">
                @csrf
                <input type="hidden" name="tab" value="encryption" />
                <div class="section">
                    <h2 class="section-title"><i class="fas fa-lock"></i> Default Encryption Settings</h2>

                    <div class="settings-group">
                        <div class="setting-item">
                            <label class="setting-label">Default Algorithm</label>
                            <select class="setting-control" id="defaultAlgorithm" name="default_algorithm">
                                <option value="">Select</option>
                                @if (isset($algorithm_arr) && !empty($algorithm_arr))
                                    @foreach ($algorithm_arr as $k => $v)
                                        <option value="{{ $k }}"
                                            {{ $settings->default_algorithm == $k ? 'selected' : '' }}>{{ $v }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="setting-description">Choose your preferred encryption algorithm</div>
                            @error('default_algorithm')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">Encryption Strength</label>
                            <select class="setting-control" id="encryptionStrength" name="encryption_strength">
                                <option value="">select</option>
                                @if (isset($encryption_strength_arr) && !empty($encryption_strength_arr))
                                    @foreach ($encryption_strength_arr as $k => $v)
                                        <option value="{{ $k }}"
                                            {{ $settings->encryption_strength == $k ? 'selected' : '' }}>
                                            {{ $v }}
                                        </option>
                                    @endforeach
                                @endif

                            </select>
                            <div class="setting-description">Higher strength provides better security but takes longer</div>
                            @error('encryption_strength')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">
                                <input type="checkbox" name="auto_encrypt" id="autoEncrypt"
                                    {{ $settings->auto_encrypt ? 'checked' : '' }}>
                                Auto-encrypt uploaded images
                            </label>
                            <div class="setting-description">Automatically encrypt images when they are uploaded</div>
                            @error('auto_encrypt')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">
                                <input type="checkbox" name="keep_original" id="keepOriginals"
                                    {{ $settings->keep_original ? 'checked' : '' }}>
                                Keep original files
                            </label>
                            <div class="setting-description">Save original images alongside encrypted versions</div>
                            @error('keep_original')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">Default Output Format</label>
                            <select class="setting-control" name="output_format" id="outputFormat">
                                <option value="">Select</option>
                                @if (isset($output_format_arr) && !empty($output_format_arr))
                                    @foreach ($output_format_arr as $k => $v)
                                        <option value="{{ $k }}"
                                            {{ $settings->output_format == $k ? 'selected' : '' }}>{{ $v }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div class="setting-description">Format for encrypted images</div>
                            @error('output_format')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="section">
                    <h2 class="section-title"><i class="fas fa-bolt"></i> Performance Settings</h2>

                    <div class="settings-group">
                        <div class="setting-item">
                            <label class="setting-label">Parallel Processing</label>
                            <select name="parallel_processing" class="setting-control" id="parallelProcessing">
                                <option value="">Select</option>
                                @if (isset($parallel_processing_arr) && !empty($parallel_processing_arr))
                                    @foreach ($parallel_processing_arr as $k => $v)
                                        <option value="{{ $k }}" {{ $settings->parallel_processing == $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                @endif
                                
                            </select>
                            <div class="setting-description">Number of images to process at the same time</div>
                            @error('parallel_processing')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">Quality vs Speed</label>
                            <div class="slider-container">
                                <input type="range" name="quality_speed" id="qualitySpeed" min="1" max="10"
                                    value="{{ $settings->quality_speed}}" class="slider">
                                <div class="slider-labels">
                                    <span>Faster</span>
                                    <span>Balanced</span>
                                    <span>Better Quality</span>
                                </div>
                            </div>
                            <div class="setting-description">Balance between encryption speed and output quality</div>
                            @error('quality_speed')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">
                                <input name="gpu_acceleration" type="checkbox" id="enableGPU" {{ $settings->gpu_acceleration ? 'checked' : '' }}>
                                Enable GPU acceleration
                            </label>
                            <div class="setting-description">Use GPU for faster encryption processing (recommended)</div>
                            @error('gpu_acceleration')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </form>
        </div>

        <!-- Account Settings -->
        <div class="settings-tab-content {{ $tab == 'account' ? 'active' : '' }}" id="account-tab">
            <form method="POST" action="{{ route('save-account-setting') }}">
                @csrf
                <input type="hidden" name="tab" value="account" />
                <div class="section">
                    <h2 class="section-title"><i class="fas fa-user"></i> Profile Settings</h2>

                    <div class="settings-group">
                        <div class="setting-item">
                            <label class="setting-label">Display Name</label>
                            <input name="name" type="text" class="setting-control" id="displayName"
                                value="{{ Auth::user()->name }}" placeholder="Enter your display name">
                            <div class="setting-description">This name will be visible to other users</div>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">Email Address</label>
                            <input type="email" name="email" class="setting-control" id="email"
                                value="{{ Auth::user()->email }}" placeholder="Enter your email">
                            <div class="setting-description">Your account email address</div>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">User Role</label>
                            <div class="role-display">
                                <span class="role-badge premium">Premium User</span>
                                <button class="btn btn-secondary btn-small" onclick="upgradeAccount()">Upgrade</button>
                            </div>
                            <div class="setting-description">Current account tier and permissions</div>
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">Account Created</label>
                            <div class="readonly-setting">{{ date('F d Y', strtotime(Auth::user()->created_at)) }}</div>
                            <div class="setting-description">Date when your account was created</div>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <h2 class="section-title"><i class="fas fa-key"></i> Security</h2>

                    <div class="settings-group">
                        <div class="setting-item">
                            <label class="setting-label">Change Password</label>
                            <div class="password-fields">
                                <input name="current_password" type="password" class="setting-control"
                                    placeholder="Current password">
                                @error('current_password')
                                    <span class="invalid-feedback d-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                                <input name="new_password" type="password" class="setting-control"
                                    placeholder="New password">
                                @error('new_password')
                                    <span class="invalid-feedback d-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <input name="confirm_password" type="password" class="setting-control"
                                    placeholder="Confirm new password">
                                @error('confirm_password')
                                    <span class="invalid-feedback d-block">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="setting-description">Last changed: 2 weeks ago</div>
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">
                                <input type="checkbox" id="twoFactor" checked>
                                Enable Two-Factor Authentication
                            </label>
                            <div class="setting-description">Add an extra layer of security to your account</div>
                        </div>

                        <div class="setting-item">
                            <label class="setting-label">Session Timeout</label>
                            <select class="setting-control" id="sessionTimeout">
                                <option value="15">15 minutes</option>
                                <option value="30">30 minutes</option>
                                <option value="60">1 hour</option>
                                <option value="120">2 hours</option>
                                <option value="0">Never (not recommended)</option>
                            </select>
                            <div class="setting-description">Automatically logout after period of inactivity</div>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </form>
        </div>

        <!-- Privacy Settings -->
        <div class="settings-tab-content {{ $tab == 'privacy' ? 'active' : '' }}" id="privacy-tab">
            <div class="section">
                <h2 class="section-title"><i class="fas fa-shield-alt"></i> Data Privacy</h2>

                <div class="settings-group">
                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="dataCollection" checked>
                            Allow anonymous data collection
                        </label>
                        <div class="setting-description">Help us improve by sharing anonymous usage data</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="autoDelete" checked>
                            Auto-delete originals after 30 days
                        </label>
                        <div class="setting-description">Automatically remove original images after encryption</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="encryptMetadata">
                            Encrypt image metadata
                        </label>
                        <div class="setting-description">Encrypt EXIF data and other image metadata</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">Data Retention Period</label>
                        <select class="setting-control" id="dataRetention">
                            <option value="30">30 days</option>
                            <option value="90">90 days</option>
                            <option value="365">1 year</option>
                            <option value="0">Keep forever</option>
                        </select>
                        <div class="setting-description">How long to keep your encrypted images</div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title"><i class="fas fa-download"></i> Export & Data Management</h2>

                <div class="settings-group">
                    <div class="setting-item">
                        <label class="setting-label">Export Your Data</label>
                        <div class="setting-actions">
                            <button class="btn btn-secondary" onclick="exportUserData()">
                                <i class="fas fa-download"></i> Export All Data
                            </button>
                            <button class="btn btn-secondary" onclick="exportEncryptionKeys()">
                                <i class="fas fa-key"></i> Export Encryption Keys
                            </button>
                        </div>
                        <div class="setting-description">Download your images, settings, and encryption keys</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">Delete Account</label>
                        <div class="setting-actions">
                            <button class="btn btn-danger" onclick="deleteAccount()">
                                <i class="fas fa-trash"></i> Delete My Account
                            </button>
                        </div>
                        <div class="setting-description warning">This action cannot be undone. All your data will be
                            permanently deleted.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications Settings -->
        <div class="settings-tab-content {{ $tab == 'notifications' ? 'active' : '' }}" id="notifications-tab">
            <div class="section">
                <h2 class="section-title"><i class="fas fa-bell"></i> Notification Preferences</h2>

                <div class="settings-group">
                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="emailNotifications" checked>
                            Email Notifications
                        </label>
                        <div class="setting-description">Receive important updates via email</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="encryptionComplete" checked>
                            Encryption Complete Alerts
                        </label>
                        <div class="setting-description">Get notified when encryption processes finish</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="securityAlerts" checked>
                            Security Alerts
                        </label>
                        <div class="setting-description">Receive alerts about security-related events</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="newsletter">
                            Product Newsletter
                        </label>
                        <div class="setting-description">Receive updates about new features and improvements</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">Notification Frequency</label>
                        <select class="setting-control" id="notificationFrequency">
                            <option value="instant">Instant</option>
                            <option value="hourly">Hourly Digest</option>
                            <option value="daily">Daily Digest</option>
                            <option value="weekly">Weekly Summary</option>
                        </select>
                        <div class="setting-description">How often to receive non-urgent notifications</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Settings -->
        <div class="settings-tab-content {{ $tab == 'advanced' ? 'active' : '' }}" id="advanced-tab">
            <div class="section">
                <h2 class="section-title"><i class="fas fa-cogs"></i> Advanced Configuration</h2>

                <div class="settings-group">
                    <div class="setting-item">
                        <label class="setting-label">Encryption Mode</label>
                        <select class="setting-control" id="encryptionMode">
                            <option value="standard">Standard Mode</option>
                            <option value="stealth">Stealth Mode</option>
                            <option value="military">Military Grade</option>
                            <option value="custom">Custom</option>
                        </select>
                        <div class="setting-description">Advanced encryption operation modes</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">Key Rotation</label>
                        <select class="setting-control" id="keyRotation">
                            <option value="never">Never</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="custom">Custom Period</option>
                        </select>
                        <div class="setting-description">How often to automatically rotate encryption keys</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">
                            <input type="checkbox" id="enableLogging">
                            Enable Detailed Logging
                        </label>
                        <div class="setting-description">Log all encryption operations for debugging</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">API Access</label>
                        <div class="setting-actions">
                            <button class="btn btn-secondary" onclick="generateAPIKey()">
                                <i class="fas fa-key"></i> Generate API Key
                            </button>
                        </div>
                        <div class="setting-description">Manage API access for developers</div>
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">Reset Settings</label>
                        <div class="setting-actions">
                            <button class="btn btn-danger" onclick="resetSettings()">
                                <i class="fas fa-undo"></i> Reset to Defaults
                            </button>
                        </div>
                        <div class="setting-description warning">Reset all settings to their default values</div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Settings page functionality
        let userSettings = {};
        initializeSettingsPage();
        // Initialize settings page
        function initializeSettingsPage() {
            // loadSettings();
            setupSettingsTabs();
            updateSettingsDisplay();
        }

        // Set up settings tabs
        function setupSettingsTabs() {
            const tabs = document.querySelectorAll("#settings-page .tab");
            const tabContents = document.querySelectorAll(".settings-tab-content");

            tabs.forEach((tab) => {
                tab.addEventListener("click", function() {
                    const tabName = this.getAttribute("data-tab");

                    // Update active tab
                    tabs.forEach((t) => t.classList.remove("active"));
                    this.classList.add("active");

                    // Show corresponding content
                    tabContents.forEach((content) => {
                        content.classList.remove("active");
                        if (content.id === `${tabName}-tab`) {
                            content.classList.add("active");
                        }
                    });
                });
            });
        }

        // Load settings from localStorage
        function loadSettings() {
            const saved = localStorage.getItem("quantumEncryptionSettings");
            if (saved) {
                userSettings = JSON.parse(saved);
            } else {
                // Default settings
                userSettings = {
                    encryption: {
                        defaultAlgorithm: "quantum",
                        encryptionStrength: "256",
                        autoEncrypt: true,
                        keepOriginals: true,
                        outputFormat: "same",
                        parallelProcessing: "4",
                        qualitySpeed: 7,
                        enableGPU: true,
                    },
                    account: {
                        displayName: "Musfirah",
                        email: "musfirah@email.com",
                        twoFactor: true,
                        sessionTimeout: "60",
                    },
                    privacy: {
                        dataCollection: true,
                        autoDelete: true,
                        encryptMetadata: false,
                        dataRetention: "30",
                    },
                    notifications: {
                        emailNotifications: true,
                        encryptionComplete: true,
                        securityAlerts: true,
                        newsletter: false,
                        notificationFrequency: "instant",
                    },
                    advanced: {
                        encryptionMode: "standard",
                        keyRotation: "monthly",
                        enableLogging: false,
                    },
                };
                saveSettings();
            }
        }

        // Save settings to localStorage
        function saveSettings() {
            localStorage.setItem(
                "quantumEncryptionSettings",
                JSON.stringify(userSettings),
            );
        }

        // Update settings display with current values
        function updateSettingsDisplay() {
            // Encryption settings
            document.getElementById("defaultAlgorithm").value =
                userSettings.encryption.defaultAlgorithm;
            document.getElementById("encryptionStrength").value =
                userSettings.encryption.encryptionStrength;
            document.getElementById("autoEncrypt").checked =
                userSettings.encryption.autoEncrypt;
            document.getElementById("keepOriginals").checked =
                userSettings.encryption.keepOriginals;
            document.getElementById("outputFormat").value =
                userSettings.encryption.outputFormat;
            document.getElementById("parallelProcessing").value =
                userSettings.encryption.parallelProcessing;
            document.getElementById("qualitySpeed").value =
                userSettings.encryption.qualitySpeed;
            document.getElementById("enableGPU").checked =
                userSettings.encryption.enableGPU;

            // Account settings
            document.getElementById("displayName").value =
                userSettings.account.displayName;
            document.getElementById("email").value = userSettings.account.email;
            document.getElementById("twoFactor").checked =
                userSettings.account.twoFactor;
            document.getElementById("sessionTimeout").value =
                userSettings.account.sessionTimeout;

            // Privacy settings
            document.getElementById("dataCollection").checked =
                userSettings.privacy.dataCollection;
            document.getElementById("autoDelete").checked =
                userSettings.privacy.autoDelete;
            document.getElementById("encryptMetadata").checked =
                userSettings.privacy.encryptMetadata;
            document.getElementById("dataRetention").value =
                userSettings.privacy.dataRetention;

            // Notification settings
            document.getElementById("emailNotifications").checked =
                userSettings.notifications.emailNotifications;
            document.getElementById("encryptionComplete").checked =
                userSettings.notifications.encryptionComplete;
            document.getElementById("securityAlerts").checked =
                userSettings.notifications.securityAlerts;
            document.getElementById("newsletter").checked =
                userSettings.notifications.newsletter;
            document.getElementById("notificationFrequency").value =
                userSettings.notifications.notificationFrequency;

            // Advanced settings
            document.getElementById("encryptionMode").value =
                userSettings.advanced.encryptionMode;
            document.getElementById("keyRotation").value =
                userSettings.advanced.keyRotation;
            document.getElementById("enableLogging").checked =
                userSettings.advanced.enableLogging;
        }

        // Save all settings
        function saveAllSettings() {
            // Get values from form
            userSettings.encryption.defaultAlgorithm =
                document.getElementById("defaultAlgorithm").value;
            userSettings.encryption.encryptionStrength =
                document.getElementById("encryptionStrength").value;
            userSettings.encryption.autoEncrypt =
                document.getElementById("autoEncrypt").checked;
            userSettings.encryption.keepOriginals =
                document.getElementById("keepOriginals").checked;
            userSettings.encryption.outputFormat =
                document.getElementById("outputFormat").value;
            userSettings.encryption.parallelProcessing =
                document.getElementById("parallelProcessing").value;
            userSettings.encryption.qualitySpeed = parseInt(
                document.getElementById("qualitySpeed").value,
            );
            userSettings.encryption.enableGPU =
                document.getElementById("enableGPU").checked;

            userSettings.account.displayName =
                document.getElementById("displayName").value;
            userSettings.account.email = document.getElementById("email").value;
            userSettings.account.twoFactor =
                document.getElementById("twoFactor").checked;
            userSettings.account.sessionTimeout =
                document.getElementById("sessionTimeout").value;

            userSettings.privacy.dataCollection =
                document.getElementById("dataCollection").checked;
            userSettings.privacy.autoDelete =
                document.getElementById("autoDelete").checked;
            userSettings.privacy.encryptMetadata =
                document.getElementById("encryptMetadata").checked;
            userSettings.privacy.dataRetention =
                document.getElementById("dataRetention").value;

            userSettings.notifications.emailNotifications =
                document.getElementById("emailNotifications").checked;
            userSettings.notifications.encryptionComplete =
                document.getElementById("encryptionComplete").checked;
            userSettings.notifications.securityAlerts =
                document.getElementById("securityAlerts").checked;
            userSettings.notifications.newsletter =
                document.getElementById("newsletter").checked;
            userSettings.notifications.notificationFrequency = document.getElementById(
                "notificationFrequency",
            ).value;

            userSettings.advanced.encryptionMode =
                document.getElementById("encryptionMode").value;
            userSettings.advanced.keyRotation =
                document.getElementById("keyRotation").value;
            userSettings.advanced.enableLogging =
                document.getElementById("enableLogging").checked;

            // Save to localStorage
            saveSettings();

            // Update user display name in sidebar
            document.querySelector(".user-name").textContent =
                userSettings.account.displayName;

            showNotification("Settings saved successfully!", "success");
        }

        // Settings actions
        function upgradeAccount() {
            showNotification(
                "Account upgrade feature would be implemented here",
                "info",
            );
        }

        function changePassword() {
            showNotification(
                "Password change functionality would be implemented here",
                "info",
            );
        }

        function exportUserData() {
            const dataStr =
                "data:text/json;charset=utf-8," +
                encodeURIComponent(
                    JSON.stringify({
                            settings: userSettings,
                            analytics: realAnalyticsData,
                            exportedAt: new Date().toISOString(),
                        },
                        null,
                        2,
                    ),
                );

            const downloadAnchorNode = document.createElement("a");
            downloadAnchorNode.setAttribute("href", dataStr);
            downloadAnchorNode.setAttribute("download", "user_data_export.json");
            document.body.appendChild(downloadAnchorNode);
            downloadAnchorNode.click();
            downloadAnchorNode.remove();

            showNotification("User data exported successfully!", "success");
        }

        function exportEncryptionKeys() {
            showNotification("Encryption key export would be implemented here", "info");
        }

        function deleteAccount() {
            if (
                confirm(
                    "Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently lost.",
                )
            ) {
                showNotification("Account deletion would be implemented here", "info");
            }
        }

        function generateAPIKey() {
            showNotification("API key generation would be implemented here", "info");
        }

        function resetSettings() {
            if (
                confirm(
                    "Are you sure you want to reset all settings to their default values?",
                )
            ) {
                localStorage.removeItem("quantumEncryptionSettings");
                userSettings = {};
                loadSettings();
                updateSettingsDisplay();
                showNotification("Settings reset to defaults!", "success");
            }
        }

        // Active tab track karo
        let activeTab = 'encryption';

        function switchTab(tab) {
            activeTab = tab;

            // Tab buttons update karo
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.tab === tab);
            });

            // Tab content show/hide
            document.querySelectorAll('.tab-content').forEach(content => {
                content.style.display = content.id === `tab-${tab}` ? 'block' : 'none';
            });
        }

        // Save Settings
        async function saveSettings() {
            const form = document.getElementById(`form-${activeTab}`);
            const formData = new FormData(form);
            formData.append('tab', activeTab);

            // Checkboxes — unticked wale bhi bhejo
            form.querySelectorAll('input[type="checkbox"]').forEach(cb => {
                if (!cb.checked) formData.set(cb.name, '0');
            });

            const saveBtn = document.getElementById('saveBtn');
            saveBtn.textContent = 'Saving...';
            saveBtn.disabled = true;

            try {
                const res = await fetch('/settings', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await res.json();

                if (!res.ok) {
                    // Validation errors
                    const errors = Object.values(data.errors || {}).flat().join('\n');
                    throw new Error(errors || data.message);
                }

                showToast(data.message, 'success');

            } catch (err) {
                showToast(err.message, 'error');
            } finally {
                saveBtn.textContent = 'Save Settings';
                saveBtn.disabled = false;
            }
        }

        // API Key generate
        async function generateApiKey() {
            const res = await fetch('/settings/api-key', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });
            const data = await res.json();

            if (data.status) {
                document.getElementById('apiKeyDisplay').textContent = data.api_key;
                document.getElementById('apiKeyBox').style.display = 'block';
                showToast('API Key generated!', 'success');
            }
        }

        // Reset settings
        async function resetSettings() {
            if (!confirm('Sari settings default pe reset ho jayengi — sure ho?')) return;

            const res = await fetch('/settings/reset', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            });
            const data = await res.json();
            if (data.status) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            }
        }

        // Delete Account
        async function deleteAccount() {
            const password = prompt('Confirm karne ke liye apna password enter karo:');
            if (!password) return;

            const res = await fetch('/settings/account', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    password
                }),
            });

            const data = await res.json();
            if (data.status) {
                showToast('Account delete ho gaya', 'success');
                setTimeout(() => window.location.href = data.redirect, 1000);
            } else {
                showToast(data.message || 'Password galat hai', 'error');
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>
@endsection
