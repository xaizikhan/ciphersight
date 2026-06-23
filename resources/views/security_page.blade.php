@extends('layouts.app')

@section('content')
    <!-- Security Page -->
    <div class="page-content" id="security-page">
        <div class="header">
            <div>
                <h1 class="header-title">Security Center</h1>
                <div class="header-subtitle">Monitor and enhance your account security</div>
            </div>
            <div class="user-actions">
                <button class="btn btn-secondary" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
                <button class="btn btn-primary" onclick="runSecurityScan()">
                    <i class="fas fa-shield-alt"></i> Run Security Scan
                </button>
            </div>
        </div>

        <!-- Security Overview Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Security Score</div>
                    <div class="card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
                <div class="card-value" id="securityScore">86/100</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> Good
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Last Scan</div>
                    <div class="card-icon">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <div class="card-value" id="lastScan">2 hours ago</div>
                <div class="card-change">
                    <i class="fas fa-clock"></i> Active
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Threats Blocked</div>
                    <div class="card-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
                <div class="card-value" id="threatsBlocked">47</div>
                <div class="card-change positive">
                    <i class="fas fa-check-circle"></i> This month
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Encryption Keys</div>
                    <div class="card-icon">
                        <i class="fas fa-key"></i>
                    </div>
                </div>
                <div class="card-value" id="encryptionKeys">12</div>
                <div class="card-change">
                    <i class="fas fa-lock"></i> Active
                </div>
            </div>
        </div>

        <!-- Security Status -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-task-list"></i> Security Status</h2>

            <div class="security-status-grid">
                <div class="status-item secure">
                    <div class="status-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="status-content">
                        <div class="status-title">Two-Factor Authentication</div>
                        <div class="status-description">Extra layer of security enabled</div>
                    </div>
                    <div class="status-action">
                        <button class="btn btn-secondary btn-small" onclick="manage2FA()">Manage</button>
                    </div>
                </div>

                <div class="status-item warning">
                    <div class="status-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="status-content">
                        <div class="status-title">Password Strength</div>
                        <div class="status-description">Consider updating your password</div>
                    </div>
                    <div class="status-action">
                        <button class="btn btn-primary btn-small" onclick="changePassword()">Update</button>
                    </div>
                </div>

                <div class="status-item secure">
                    <div class="status-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="status-content">
                        <div class="status-title">Encryption Keys</div>
                        <div class="status-description">All keys properly secured</div>
                    </div>
                    <div class="status-action">
                        <button class="btn btn-secondary btn-small" onclick="viewEncryptionKeys()">View</button>
                    </div>
                </div>

                <div class="status-item secure">
                    <div class="status-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="status-content">
                        <div class="status-title">Session Management</div>
                        <div class="status-description">Active sessions monitored</div>
                    </div>
                    <div class="status-action">
                        <button class="btn btn-secondary btn-small" onclick="manageSessions()">Manage</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Security Events -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-history"></i> Recent Security Events</h2>

            <div class="security-events">
                <div class="security-event">
                    <div class="event-icon success">
                        <i class="fas fa-shield-check"></i>
                    </div>
                    <div class="event-details">
                        <div class="event-title">Successful Login</div>
                        <div class="event-description">From Chrome on Windows • New York, US</div>
                        <div class="event-time">2 hours ago</div>
                    </div>
                    <div class="event-action">
                        <span class="event-status success">Secure</span>
                    </div>
                </div>

                <div class="security-event">
                    <div class="event-icon warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="event-details">
                        <div class="event-title">Failed Login Attempt</div>
                        <div class="event-description">From unknown device • Moscow, Russia</div>
                        <div class="event-time">5 hours ago</div>
                    </div>
                    <div class="event-action">
                        <span class="event-status warning">Blocked</span>
                    </div>
                </div>

                <div class="security-event">
                    <div class="event-icon success">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="event-details">
                        <div class="event-title">Encryption Key Rotated</div>
                        <div class="event-description">Quantum algorithm key updated</div>
                        <div class="event-time">1 day ago</div>
                    </div>
                    <div class="event-action">
                        <span class="event-status success">Completed</span>
                    </div>
                </div>

                <div class="security-event">
                    <div class="event-icon info">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="event-details">
                        <div class="event-title">2FA Verified</div>
                        <div class="event-description">Two-factor authentication confirmed</div>
                        <div class="event-time">2 days ago</div>
                    </div>
                    <div class="event-action">
                        <span class="event-status info">Verified</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Tools -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-tools"></i> Security Tools</h2>

            <div class="security-tools-grid">
                <div class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="tool-content">
                        <div class="tool-title">Two-Factor Auth</div>
                        <div class="tool-description">Add an extra layer of security to your account</div>
                    </div>
                    <div class="tool-action">
                        <button class="btn btn-primary" onclick="enable2FA()">Enable</button>
                    </div>
                </div>

                <div class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <div class="tool-content">
                        <div class="tool-title">Session Log</div>
                        <div class="tool-description">Review all active and past sessions</div>
                    </div>
                    <div class="tool-action">
                        <button class="btn btn-secondary" onclick="viewSessionLog()">View Log</button>
                    </div>
                </div>

                <div class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="tool-content">
                        <div class="tool-title">API Keys</div>
                        <div class="tool-description">Manage your application access keys</div>
                    </div>
                    <div class="tool-action">
                        <button class="btn btn-secondary" onclick="manageAPIKeys()">Manage</button>
                    </div>
                </div>

                <div class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-file-export"></i>
                    </div>
                    <div class="tool-content">
                        <div class="tool-title">Security Report</div>
                        <div class="tool-description">Generate detailed security analysis</div>
                    </div>
                    <div class="tool-action">
                        <button class="btn btn-secondary" onclick="generateSecurityReport()">Generate</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Security Settings -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-cogs"></i> Advanced Security Settings</h2>

            <div class="settings-group">
                <div class="setting-item">
                    <label class="setting-label">
                        <input type="checkbox" id="autoLogout" checked>
                        Auto-logout after inactivity
                    </label>
                    <div class="setting-description">Automatically log out after 60 minutes of inactivity</div>
                </div>

                <div class="setting-item">
                    <label class="setting-label">
                        <input type="checkbox" id="loginAlerts" checked>
                        Login attempt alerts
                    </label>
                    <div class="setting-description">Get notified of suspicious login attempts</div>
                </div>

                <div class="setting-item">
                    <label class="setting-label">
                        <input type="checkbox" id="encryptLocal" checked>
                        Encrypt local storage
                    </label>
                    <div class="setting-description">Encrypt all data stored in your browser</div>
                </div>

                <div class="setting-item">
                    <label class="setting-label">
                        <input type="checkbox" id="secureConnection">
                        Force secure connections only
                    </label>
                    <div class="setting-description">Block non-HTTPS connections</div>
                </div>

                <div class="setting-item">
                    <label class="setting-label">Security Level</label>
                    <select class="setting-control" id="securityLevel">
                        <option value="standard">Standard</option>
                        <option value="enhanced">Enhanced</option>
                        <option value="maximum">Maximum</option>
                    </select>
                    <div class="setting-description">Adjust overall security strictness</div>
                </div>
            </div>

            <div class="setting-actions" style="margin-top: 20px;">
                <button class="btn btn-primary" onclick="saveSecuritySettings()">
                    <i class="fas fa-save"></i> Save Security Settings
                </button>
                <button class="btn btn-danger" onclick="resetSecuritySettings()">
                    <i class="fas fa-undo"></i> Reset to Defaults
                </button>
            </div>
        </div>

        <!-- Emergency Actions -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-exclamation-triangle"></i> Emergency Actions</h2>

            <div class="emergency-actions">
                <div class="emergency-item">
                    <div class="emergency-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="emergency-content">
                        <div class="emergency-title">Logout All Devices</div>
                        <div class="emergency-description">Immediately log out from all active sessions</div>
                    </div>
                    <div class="emergency-action">
                        <button class="btn btn-warning" onclick="logoutAllDevices()">Logout All</button>
                    </div>
                </div>

                <div class="emergency-item">
                    <div class="emergency-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="emergency-content">
                        <div class="emergency-title">Reset All Keys</div>
                        <div class="emergency-description">Generate new encryption keys (will require
                            re-encryption)</div>
                    </div>
                    <div class="emergency-action">
                        <button class="btn btn-warning" onclick="resetEncryptionKeys()">Reset Keys</button>
                    </div>
                </div>

                <div class="emergency-item">
                    <div class="emergency-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                    <div class="emergency-content">
                        <div class="emergency-title">Lock Account</div>
                        <div class="emergency-description">Temporarily disable account access</div>
                    </div>
                    <div class="emergency-action">
                        <button class="btn btn-danger" onclick="lockAccount()">Lock Account</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
