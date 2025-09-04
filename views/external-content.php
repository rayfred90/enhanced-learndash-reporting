<?php
/**
 * External Content Page Template
 * xAPI, SCORM, H5P analytics (TinCanny)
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
                <h1 class="page-title">xAPI Analytics</h1>
                <p class="page-subtitle">xAPI statements, SCORM interactions and completion metrics</p>
            </div>
            <div class="page-header-right">
                <button class="btn btn-secondary" id="export-external-content">
                    <span class="btn-icon">📥</span>
                    Export
                </button>
            </div>
        </div>

        <!-- Secondary Navigation Tabs -->
        <div class="ler-chart-card">
            <div class="tab-navigation">
                <nav class="tab-nav">
                    <button class="tab-button active" data-tab="xapi-actions">xAPI Statements</button>
                    <button class="tab-button" data-tab="scorm-completion">SCORM Completion</button>
                </nav>
            </div>
        </div>

        <!-- xAPI Statements Tab -->
        <div id="xapi-actions-tab" class="tab-content active">
            <!-- xAPI KPI Cards -->
            <div class="ler-kpi-grid">
                <div class="ler-kpi-card">
                    <h3>Total xAPI Statements</h3>
                    <div class="ler-kpi-value" id="total-xapi-statements">0</div>
                    <div class="ler-kpi-change positive" id="statements-change">+0%</div>
                </div>
                <div class="ler-kpi-card">
                    <h3>Active xAPI Users</h3>
                    <div class="ler-kpi-value" id="xapi-active-users">0</div>
                    <div class="ler-kpi-change positive" id="xapi-users-change">+0%</div>
                </div>
                <div class="ler-kpi-card">
                    <h3>Most Common Verb</h3>
                    <div class="ler-kpi-value" id="common-verb">experienced</div>
                    <div class="ler-kpi-change positive" id="verb-usage">0</div>
                </div>
                <div class="ler-kpi-card">
                    <h3>Avg Session Duration</h3>
                    <div class="ler-kpi-value" id="avg-xapi-session">0m</div>
                    <div class="ler-kpi-change positive" id="session-change">+0%</div>
                </div>
            </div>

            <!-- xAPI Analytics Charts -->
            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>xAPI Activity by Verb</h3>
                        <select id="xapi-period" class="chart-period-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="xapi-verb-chart"></canvas>
                    </div>
                </div>

                <div class="ler-chart-card">
                    <h3>xAPI Statements Over Time</h3>
                    <div class="chart-container">
                        <canvas id="xapi-timeline-chart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top xAPI Activities -->
            <div class="ler-chart-card">
                <h3>Most Active xAPI Content</h3>
                <div class="top-xapi-list" id="top-xapi-content">
                    <div class="xapi-item">
                        <div class="xapi-info">
                            <h4>Loading xAPI content...</h4>
                            <p>Please wait</p>
                        </div>
                        <div class="xapi-stats">
                            <div class="statement-count">0</div>
                            <div class="statement-label">statements</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SCORM Completion Tab -->
        <div id="scorm-completion-tab" class="tab-content">
            <!-- SCORM KPI Cards -->
            <div class="ler-kpi-grid">
                <div class="ler-kpi-card">
                    <h3>SCORM Packages</h3>
                    <div class="ler-kpi-value" id="total-scorm-packages">0</div>
                    <div class="ler-kpi-change positive" id="packages-change">+0%</div>
                </div>
                <div class="ler-kpi-card">
                    <h3>Completion Rate</h3>
                    <div class="ler-kpi-value" id="scorm-completion-rate">0%</div>
                    <div class="ler-kpi-change positive" id="scorm-completion-change">+0%</div>
                </div>
                <div class="ler-kpi-card">
                    <h3>Avg Completion Time</h3>
                    <div class="ler-kpi-value" id="avg-scorm-time">0h</div>
                    <div class="ler-kpi-change positive" id="scorm-time-change">+0%</div>
                </div>
                <div class="ler-kpi-card">
                    <h3>Active SCORM Users</h3>
                    <div class="ler-kpi-value" id="scorm-active-users">0</div>
                    <div class="ler-kpi-change positive" id="scorm-users-change">+0%</div>
                </div>
            </div>

            <!-- SCORM Charts -->
            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <h3>SCORM Completion Trends</h3>
                    <div class="chart-container">
                        <canvas id="scorm-completion-chart"></canvas>
                    </div>
                </div>
                <div class="ler-chart-card">
                    <h3>SCORM Package Performance</h3>
                    <div class="chart-container">
                        <canvas id="scorm-performance-chart"></canvas>
                    </div>
                </div>
            </div>

            <!-- SCORM Package List -->
            <div class="ler-chart-card">
                <h3>SCORM Package Analytics</h3>
                <div class="scorm-packages-table" id="scorm-packages-table">
                    <div class="table-header">
                        <div class="package-col">Package</div>
                        <div class="attempts-col">Attempts</div>
                        <div class="completion-col">Completion Rate</div>
                        <div class="score-col">Avg Score</div>
                        <div class="time-col">Avg Time</div>
                    </div>
                    <div class="table-body">
                        <div class="table-row">
                            <div class="package-col">Loading packages...</div>
                            <div class="attempts-col">0</div>
                            <div class="completion-col">0%</div>
                            <div class="score-col">0%</div>
                            <div class="time-col">0m</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Freshness Indicator -->
        <div id="data-freshness" class="data-freshness-indicator"></div>
        <div id="external-content-errors" class="dashboard-errors"></div>
    </div>
</div>

<script>
// Enhanced External Content Analytics with Real-time Data
document.addEventListener('DOMContentLoaded', function() {
    const ExternalContentPage = {
        refreshInterval: null,
        autoRefresh: true,
        refreshRate: 30000, // 30 seconds
        currentTab: 'xapi-actions',

        init: function() {
            this.setupTabNavigation();
            this.loadExternalContentData();
            this.setupAutoRefresh();
            this.setupEventListeners();
        },

        setupTabNavigation: function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Remove active class from all tabs
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked tab
                    button.classList.add('active');
                    const tabId = button.getAttribute('data-tab');
                    document.getElementById(`${tabId}-tab`).classList.add('active');
                    
                    this.currentTab = tabId;
                    this.loadExternalContentData();
                });
            });
        },

        setupEventListeners: function() {
            // Period selectors
            document.getElementById('xapi-period')?.addEventListener('change', () => {
                this.loadExternalContentData();
            });
        },

        setupAutoRefresh: function() {
            if (this.autoRefresh) {
                this.refreshInterval = setInterval(() => {
                    this.loadExternalContentData();
                }, this.refreshRate);
            }
        },

        loadExternalContentData: function(showLoading = false) {
            if (showLoading) {
                this.showLoading();
            }

            const period = document.getElementById('xapi-period')?.value || '30d';

            fetch(`${lerAdmin.restUrl}external-content-analytics?tab=${this.currentTab}&period=${period}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('External content real-time data:', data);
                    this.updateExternalContentMetrics(data.data);
                    this.showDataFreshness(data.meta.last_updated, data.meta.query_time);
                } else {
                    console.error('External content API error:', data.error);
                    this.showError('Failed to load external content data');
                }
            })
            .catch(error => {
                console.error('External content fetch error:', error);
                this.showError('Network error loading external content data');
            })
            .finally(() => {
                this.hideLoading();
            });
        },

        updateExternalContentMetrics: function(data) {
            switch(this.currentTab) {
                case 'xapi-actions':
                    this.updateXAPIMetrics(data.xapi_analytics);
                    break;
                case 'scorm-completion':
                    this.updateSCORMMetrics(data.scorm_analytics);
                    break;
            }
        },

        updateXAPIMetrics: function(xapiData) {
            if (!xapiData) return;

            document.getElementById('total-xapi-statements').textContent = xapiData.total_statements?.toLocaleString() || '0';
            document.getElementById('xapi-active-users').textContent = xapiData.active_users?.toLocaleString() || '0';
            document.getElementById('common-verb').textContent = xapiData.most_common_verb || 'experienced';
            document.getElementById('avg-xapi-session').textContent = (xapiData.avg_session_duration || '0') + 'm';

            // Update top xAPI content
            this.updateTopXAPIContent(xapiData.top_content);
        },

        updateSCORMMetrics: function(scormData) {
            if (!scormData) return;

            document.getElementById('total-scorm-packages').textContent = scormData.total_packages?.toLocaleString() || '0';
            document.getElementById('scorm-completion-rate').textContent = (scormData.completion_rate || 0) + '%';
            document.getElementById('avg-scorm-time').textContent = (scormData.avg_completion_time || '0') + 'h';
            document.getElementById('scorm-active-users').textContent = scormData.active_users?.toLocaleString() || '0';

            // Update SCORM packages table
            this.updateSCORMPackagesTable(scormData.packages);
        },

        updateTopXAPIContent: function(content) {
            const contentContainer = document.getElementById('top-xapi-content');
            if (!contentContainer || !content?.length) return;

            contentContainer.innerHTML = content.slice(0, 10).map(item => `
                <div class="xapi-item">
                    <div class="xapi-info">
                        <h4>${item.object_name}</h4>
                        <p>Verb: ${item.verb} • Activity: ${item.activity_type}</p>
                    </div>
                    <div class="xapi-stats">
                        <div class="statement-count">${item.statement_count}</div>
                        <div class="statement-label">statements</div>
                    </div>
                </div>
            `).join('');
        },

        updateSCORMPackagesTable: function(packages) {
            const tableBody = document.querySelector('.table-body');
            if (!tableBody || !packages?.length) return;

            tableBody.innerHTML = packages.map(pkg => `
                <div class="table-row">
                    <div class="package-col">${pkg.name}</div>
                    <div class="attempts-col">${pkg.attempts}</div>
                    <div class="completion-col">${pkg.completion_rate}%</div>
                    <div class="score-col">${pkg.avg_score}%</div>
                    <div class="time-col">${pkg.avg_time}m</div>
                </div>
            `).join('');
        },

        showDataFreshness: function(timestamp, queryTime) {
            const freshnessContainer = document.getElementById('data-freshness');
            if (freshnessContainer) {
                const formattedTime = new Date(timestamp).toLocaleString();
                freshnessContainer.innerHTML = `
                    <span class="freshness-indicator">
                        🟢 Real-time data (Updated: ${formattedTime}, Query: ${queryTime})
                    </span>
                `;
            }
        },

        showLoading: function() {
            document.body.classList.add('ler-loading');
        },

        hideLoading: function() {
            document.body.classList.remove('ler-loading');
        },

        showError: function(message) {
            console.error('External Content Error:', message);
            
            const errorContainer = document.getElementById('external-content-errors');
            if (errorContainer) {
                errorContainer.innerHTML = `<div class="error-message">${message}</div>`;
                setTimeout(() => {
                    errorContainer.innerHTML = '';
                }, 5000);
            }
        }
    };

    // Initialize external content page
    ExternalContentPage.init();

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (ExternalContentPage.refreshInterval) {
            clearInterval(ExternalContentPage.refreshInterval);
        }
    });

    // Make globally accessible
    window.ExternalContentPage = ExternalContentPage;
});
</script>
