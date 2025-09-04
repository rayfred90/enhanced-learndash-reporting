<?php
/**
 * Settings Page Template
 * Converted from Vue.js Settings.vue component
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="ler-content">
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h1 class="page-title">Settings</h1>
                <p class="page-subtitle">Configure LER plugin settings and integrations</p>
            </div>
        </div>

        <!-- Settings tabs -->
        <div class="ler-chart-card">
            <div class="settings-tabs">
                <nav class="tab-nav">
                    <button class="tab-button active" data-tab="general">General</button>
                    <button class="tab-button" data-tab="integrations">Integrations</button>
                    <button class="tab-button" data-tab="permissions">Permissions</button>
                    <button class="tab-button" data-tab="advanced">Advanced</button>
                </nav>
            </div>
            
            <div class="settings-content">
                <!-- General Settings -->
                <div id="general-tab" class="tab-content active">
                    <h3>General Settings</h3>
                    <div class="settings-form">
                        <div class="form-group">
                            <label class="form-label">Dashboard Refresh Interval (seconds)</label>
                            <input type="number" id="refresh-interval" class="form-input" min="10" max="300" value="30">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data Retention Period (days)</label>
                            <input type="number" id="retention-period" class="form-input" min="30" max="1095" value="365">
                        </div>
                    </div>
                </div>

                <!-- Integrations Settings -->
                <div id="integrations-tab" class="tab-content">
                    <h3>Integrations</h3>
                    <p class="settings-description">Integration settings will be configured here</p>
                </div>

                <!-- Permissions Settings -->
                <div id="permissions-tab" class="tab-content">
                    <h3>User Permissions</h3>
                    <p class="settings-description">User role permissions will be configured here</p>
                </div>

                <!-- Advanced Settings -->
                <div id="advanced-tab" class="tab-content">
                    <h3>Advanced Settings</h3>
                    <p class="settings-description">Advanced configuration options will be available here</p>
                </div>
            </div>

            <div class="settings-footer">
                <button class="btn btn-secondary" id="reset-settings">Reset</button>
                <button class="btn btn-primary" id="save-settings">Save Settings</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.dataset.tab;
            
            // Remove active class from all tabs
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            document.getElementById(tabId + '-tab').classList.add('active');
        });
    });
    
    // Settings functionality
    if (typeof LER !== 'undefined' && LER.settings) {
        LER.settings.init();
    }
});
</script>