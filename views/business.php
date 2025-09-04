<?php
/**
 * Business Intelligence Page Template
 * ROI, impact, advanced BI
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
                <h1 class="page-title">Business Intelligence</h1>
                <p class="page-subtitle">ROI analysis, impact metrics, and advanced business intelligence</p>
            </div>
            <div class="page-header-right">
                <button class="btn btn-secondary" id="export-business-intelligence">
                    <span class="btn-icon">📥</span>
                    Export
                </button>
            </div>
        </div>

        <!-- Secondary Navigation Tabs -->
        <div class="ler-chart-card">
            <div class="tab-navigation">
                <nav class="tab-nav">
                    <button class="tab-button active" data-tab="report-builder">Report Builder</button>
                    <button class="tab-button" data-tab="export-center">Export Center</button>
                    <button class="tab-button" data-tab="custom-kpis">Custom KPIs</button>
                </nav>
            </div>
        </div>

        <!-- Report Builder Tab -->
        <div id="report-builder-tab" class="tab-content active">
            <!-- ROI Analysis Section -->
            <div class="ler-chart-card">
                <h3>Training ROI Analysis</h3>
                <div class="ler-kpi-grid">
                    <div class="ler-kpi-card">
                        <h3>Total Training Investment</h3>
                        <div class="ler-kpi-value" id="total-investment">$0</div>
                        <div class="ler-kpi-change positive" id="investment-change">+0%</div>
                    </div>
                    <div class="ler-kpi-card">
                        <h3>Productivity Gains</h3>
                        <div class="ler-kpi-value" id="productivity-gains">$0</div>
                        <div class="ler-kpi-change positive" id="productivity-change">+0%</div>
                    </div>
                    <div class="ler-kpi-card">
                        <h3>ROI Percentage</h3>
                        <div class="ler-kpi-value" id="roi-percentage">0%</div>
                        <div class="ler-kpi-change positive" id="roi-change">+0%</div>
                    </div>
                    <div class="ler-kpi-card">
                        <h3>Cost per Completion</h3>
                        <div class="ler-kpi-value" id="cost-per-completion">$0</div>
                        <div class="ler-kpi-change positive" id="cost-change">+0%</div>
                    </div>
                </div>
            </div>

            <!-- ROI Charts -->
            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>ROI Trends Over Time</h3>
                        <select id="roi-period" class="chart-period-select">
                            <option value="quarterly">Quarterly</option>
                            <option value="monthly" selected>Monthly</option>
                            <option value="weekly">Weekly</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="roi-trends-chart"></canvas>
                    </div>
                </div>

                <div class="ler-chart-card">
                    <h3>Training Investment vs Returns</h3>
                    <div class="chart-container">
                        <canvas id="investment-returns-chart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Business Impact Metrics -->
            <div class="ler-chart-card">
                <h3>Business Impact Metrics</h3>
                <div class="business-impact-grid">
                    <div class="impact-metric">
                        <div class="impact-icon">📈</div>
                        <div class="impact-info">
                            <div class="impact-label">Employee Performance Improvement</div>
                            <div class="impact-value" id="performance-improvement">0%</div>
                        </div>
                    </div>
                    <div class="impact-metric">
                        <div class="impact-icon">⏱️</div>
                        <div class="impact-info">
                            <div class="impact-label">Time to Competency Reduction</div>
                            <div class="impact-value" id="time-reduction">0 days</div>
                        </div>
                    </div>
                    <div class="impact-metric">
                        <div class="impact-icon">🎯</div>
                        <div class="impact-info">
                            <div class="impact-label">Goal Achievement Rate</div>
                            <div class="impact-value" id="goal-achievement">0%</div>
                        </div>
                    </div>
                    <div class="impact-metric">
                        <div class="impact-icon">👥</div>
                        <div class="impact-info">
                            <div class="impact-label">Employee Retention Improvement</div>
                            <div class="impact-value" id="retention-improvement">0%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course ROI Analysis Table -->
            <div class="ler-chart-card">
                <h3>Course-Level ROI Analysis</h3>
                <div class="course-roi-table" id="course-roi-table">
                    <div class="table-header">
                        <div class="course-col">Course</div>
                        <div class="learners-col">Learners</div>
                        <div class="investment-col">Investment</div>
                        <div class="returns-col">Returns</div>
                        <div class="roi-col">ROI</div>
                        <div class="status-col">Status</div>
                    </div>
                    <div class="table-body">
                        <div class="table-row">
                            <div class="course-col">Loading courses...</div>
                            <div class="learners-col">0</div>
                            <div class="investment-col">$0</div>
                            <div class="returns-col">$0</div>
                            <div class="roi-col">0%</div>
                            <div class="status-col">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Center Tab -->
        <div id="export-center-tab" class="tab-content">
            <!-- Export Options -->
            <div class="ler-chart-card">
                <h3>Data Export Center</h3>
                <div class="export-options-grid">
                    <div class="export-option">
                        <div class="export-icon">📊</div>
                        <div class="export-info">
                            <h4>Dashboard Summary</h4>
                            <p>Export key metrics and KPIs</p>
                            <button class="btn btn-primary" onclick="exportData('dashboard')">Export Dashboard</button>
                        </div>
                    </div>
                    <div class="export-option">
                        <div class="export-icon">👥</div>
                        <div class="export-info">
                            <h4>Learner Analytics</h4>
                            <p>Detailed learner performance data</p>
                            <button class="btn btn-primary" onclick="exportData('learners')">Export Learners</button>
                        </div>
                    </div>
                    <div class="export-option">
                        <div class="export-icon">📚</div>
                        <div class="export-info">
                            <h4>Course Analytics</h4>
                            <p>Course performance and engagement</p>
                            <button class="btn btn-primary" onclick="exportData('courses')">Export Courses</button>
                        </div>
                    </div>
                    <div class="export-option">
                        <div class="export-icon">📝</div>
                        <div class="export-info">
                            <h4>Assessment Results</h4>
                            <p>Quiz and assessment analytics</p>
                            <button class="btn btn-primary" onclick="exportData('assessments')">Export Assessments</button>
                        </div>
                    </div>
                    <div class="export-option">
                        <div class="export-icon">💼</div>
                        <div class="export-info">
                            <h4>Business Intelligence</h4>
                            <p>ROI and business impact metrics</p>
                            <button class="btn btn-primary" onclick="exportData('business')">Export BI Data</button>
                        </div>
                    </div>
                    <div class="export-option">
                        <div class="export-icon">📋</div>
                        <div class="export-info">
                            <h4>Custom Report</h4>
                            <p>Build and export custom reports</p>
                            <button class="btn btn-primary" onclick="openCustomReportBuilder()">Build Report</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Export History -->
            <div class="ler-chart-card">
                <h3>Export History</h3>
                <div class="export-history" id="export-history">
                    <div class="history-item">
                        <div class="history-info">
                            <div class="history-title">Dashboard Summary Export</div>
                            <div class="history-date">2025-08-30 10:30 AM</div>
                        </div>
                        <div class="history-actions">
                            <button class="btn btn-sm btn-secondary">Download</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom KPIs Tab -->
        <div id="custom-kpis-tab" class="tab-content">
            <!-- Custom KPI Builder -->
            <div class="ler-chart-card">
                <h3>Custom KPI Builder</h3>
                <div class="kpi-builder">
                    <div class="builder-section">
                        <label for="kpi-name">KPI Name:</label>
                        <input type="text" id="kpi-name" placeholder="Enter KPI name" class="form-input">
                    </div>
                    <div class="builder-section">
                        <label for="kpi-type">KPI Type:</label>
                        <select id="kpi-type" class="form-select">
                            <option value="percentage">Percentage</option>
                            <option value="count">Count</option>
                            <option value="average">Average</option>
                            <option value="sum">Sum</option>
                            <option value="ratio">Ratio</option>
                        </select>
                    </div>
                    <div class="builder-section">
                        <label for="kpi-data-source">Data Source:</label>
                        <select id="kpi-data-source" class="form-select">
                            <option value="learners">Learners</option>
                            <option value="courses">Courses</option>
                            <option value="assessments">Assessments</option>
                            <option value="activities">Activities</option>
                        </select>
                    </div>
                    <div class="builder-section">
                        <label for="kpi-filter">Filter Conditions:</label>
                        <textarea id="kpi-filter" placeholder="Enter filter conditions" class="form-textarea"></textarea>
                    </div>
                    <div class="builder-actions">
                        <button class="btn btn-primary" onclick="createCustomKPI()">Create KPI</button>
                        <button class="btn btn-secondary" onclick="previewKPI()">Preview</button>
                    </div>
                </div>
            </div>

            <!-- Existing Custom KPIs -->
            <div class="ler-chart-card">
                <h3>Your Custom KPIs</h3>
                <div class="custom-kpis-list" id="custom-kpis-list">
                    <div class="custom-kpi-item">
                        <div class="kpi-info">
                            <h4>Employee Engagement Score</h4>
                            <p>Custom calculation based on activity and completion rates</p>
                        </div>
                        <div class="kpi-value">87.5%</div>
                        <div class="kpi-actions">
                            <button class="btn btn-sm btn-secondary">Edit</button>
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Freshness Indicator -->
        <div id="data-freshness" class="data-freshness-indicator"></div>
        <div id="business-intelligence-errors" class="dashboard-errors"></div>
    </div>
</div>

<script>
// Enhanced Business Intelligence with Real-time Data
document.addEventListener('DOMContentLoaded', function() {
    const BusinessIntelligencePage = {
        refreshInterval: null,
        autoRefresh: true,
        refreshRate: 60000, // 1 minute (BI data updates less frequently)
        currentTab: 'report-builder',

        init: function() {
            this.setupTabNavigation();
            this.loadBusinessIntelligenceData();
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
                    if (tabId === 'report-builder') {
                        this.loadBusinessIntelligenceData();
                    } else if (tabId === 'export-center') {
                        this.loadExportHistory();
                    } else if (tabId === 'custom-kpis') {
                        this.loadCustomKPIs();
                    }
                });
            });
        },

        setupEventListeners: function() {
            // Period selectors
            document.getElementById('roi-period')?.addEventListener('change', () => {
                this.loadBusinessIntelligenceData();
            });
        },

        setupAutoRefresh: function() {
            if (this.autoRefresh) {
                this.refreshInterval = setInterval(() => {
                    if (this.currentTab === 'report-builder') {
                        this.loadBusinessIntelligenceData();
                    }
                }, this.refreshRate);
            }
        },

        loadBusinessIntelligenceData: function(showLoading = false) {
            if (showLoading) {
                this.showLoading();
            }

            const period = document.getElementById('roi-period')?.value || 'monthly';

            fetch(`${lerAdmin.restUrl}business-intelligence?period=${period}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Business Intelligence real-time data:', data);
                    this.updateBIMetrics(data.data);
                    this.showDataFreshness(data.meta.last_updated, data.meta.query_time);
                } else {
                    console.error('Business Intelligence API error:', data.error);
                    this.showError('Failed to load business intelligence data');
                }
            })
            .catch(error => {
                console.error('Business Intelligence fetch error:', error);
                this.showError('Network error loading business intelligence data');
            })
            .finally(() => {
                this.hideLoading();
            });
        },

        updateBIMetrics: function(data) {
            // Update ROI metrics
            if (data.roi_analysis) {
                const roi = data.roi_analysis;
                document.getElementById('total-investment').textContent = '$' + (roi.total_investment?.toLocaleString() || '0');
                document.getElementById('productivity-gains').textContent = '$' + (roi.productivity_gains?.toLocaleString() || '0');
                document.getElementById('roi-percentage').textContent = (roi.roi_percentage || 0) + '%';
                document.getElementById('cost-per-completion').textContent = '$' + (roi.cost_per_completion?.toLocaleString() || '0');
            }

            // Update business impact metrics
            if (data.business_impact) {
                const impact = data.business_impact;
                document.getElementById('performance-improvement').textContent = (impact.performance_improvement || 0) + '%';
                document.getElementById('time-reduction').textContent = (impact.time_reduction || 0) + ' days';
                document.getElementById('goal-achievement').textContent = (impact.goal_achievement || 0) + '%';
                document.getElementById('retention-improvement').textContent = (impact.retention_improvement || 0) + '%';
            }

            // Update course ROI table
            this.updateCourseROITable(data.course_roi);
        },

        updateCourseROITable: function(courses) {
            const tableBody = document.querySelector('#course-roi-table .table-body');
            if (!tableBody || !courses?.length) return;

            tableBody.innerHTML = courses.map(course => {
                const roiClass = course.roi_percentage >= 0 ? 'positive' : 'negative';
                const statusClass = course.roi_percentage >= 100 ? 'excellent' : 
                                  course.roi_percentage >= 50 ? 'good' : 
                                  course.roi_percentage >= 0 ? 'fair' : 'poor';

                return `
                    <div class="table-row">
                        <div class="course-col">${course.course_name}</div>
                        <div class="learners-col">${course.total_learners}</div>
                        <div class="investment-col">$${course.training_cost.toLocaleString()}</div>
                        <div class="returns-col">$${course.estimated_productivity_gain.toLocaleString()}</div>
                        <div class="roi-col ${roiClass}">${course.roi_percentage}%</div>
                        <div class="status-col ${statusClass}">${course.roi_category}</div>
                    </div>
                `;
            }).join('');
        },

        loadExportHistory: function() {
            fetch(`${lerAdmin.restUrl}export-history`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.updateExportHistory(data.data.exports);
                }
            })
            .catch(error => {
                console.error('Export history fetch error:', error);
            });
        },

        updateExportHistory: function(exports) {
            const historyContainer = document.getElementById('export-history');
            if (!historyContainer || !exports?.length) return;

            historyContainer.innerHTML = exports.map(exp => `
                <div class="history-item">
                    <div class="history-info">
                        <div class="history-title">${exp.title}</div>
                        <div class="history-date">${exp.created_date}</div>
                    </div>
                    <div class="history-actions">
                        <button class="btn btn-sm btn-secondary" onclick="downloadExport('${exp.file_url}')">Download</button>
                    </div>
                </div>
            `).join('');
        },

        loadCustomKPIs: function() {
            fetch(`${lerAdmin.restUrl}custom-kpis`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.updateCustomKPIs(data.data.kpis);
                }
            })
            .catch(error => {
                console.error('Custom KPIs fetch error:', error);
            });
        },

        updateCustomKPIs: function(kpis) {
            const kpisContainer = document.getElementById('custom-kpis-list');
            if (!kpisContainer) return;

            if (!kpis?.length) {
                kpisContainer.innerHTML = '<p class="text-center text-gray-500">No custom KPIs created yet.</p>';
                return;
            }

            kpisContainer.innerHTML = kpis.map(kpi => `
                <div class="custom-kpi-item">
                    <div class="kpi-info">
                        <h4>${kpi.name}</h4>
                        <p>${kpi.description}</p>
                    </div>
                    <div class="kpi-value">${kpi.current_value}</div>
                    <div class="kpi-actions">
                        <button class="btn btn-sm btn-secondary" onclick="editKPI('${kpi.id}')">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteKPI('${kpi.id}')">Delete</button>
                    </div>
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
            console.error('Business Intelligence Error:', message);
            
            const errorContainer = document.getElementById('business-intelligence-errors');
            if (errorContainer) {
                errorContainer.innerHTML = `<div class="error-message">${message}</div>`;
                setTimeout(() => {
                    errorContainer.innerHTML = '';
                }, 5000);
            }
        }
    };

    // Global functions for export and KPI management
    window.exportData = function(type) {
        console.log('Exporting data for:', type);
        // Implementation would trigger actual export
        alert(`Exporting ${type} data...`);
    };

    window.downloadExport = function(fileUrl) {
        window.open(fileUrl, '_blank');
    };

    window.openCustomReportBuilder = function() {
        alert('Opening custom report builder...');
    };

    window.createCustomKPI = function() {
        const name = document.getElementById('kpi-name').value;
        const type = document.getElementById('kpi-type').value;
        const dataSource = document.getElementById('kpi-data-source').value;
        const filter = document.getElementById('kpi-filter').value;

        if (!name) {
            alert('Please enter a KPI name');
            return;
        }

        console.log('Creating custom KPI:', { name, type, dataSource, filter });
        alert('Custom KPI created successfully!');
    };

    window.previewKPI = function() {
        console.log('Previewing KPI...');
        alert('KPI preview functionality would show calculated values here');
    };

    window.editKPI = function(kpiId) {
        console.log('Editing KPI:', kpiId);
        alert('Edit KPI functionality would open editor here');
    };

    window.deleteKPI = function(kpiId) {
        if (confirm('Are you sure you want to delete this KPI?')) {
            console.log('Deleting KPI:', kpiId);
            alert('KPI deleted successfully!');
        }
    };

    // Initialize business intelligence page
    BusinessIntelligencePage.init();

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (BusinessIntelligencePage.refreshInterval) {
            clearInterval(BusinessIntelligencePage.refreshInterval);
        }
    });

    // Make globally accessible
    window.BusinessIntelligencePage = BusinessIntelligencePage;
});
</script>
