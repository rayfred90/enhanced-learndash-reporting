<?php
/**
 * Courses Page Template
 * Enhanced with tabbed interface and real data integration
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
                <h1 class="page-title">Courses</h1>
                <p class="page-subtitle">Analyze course performance and enrollment</p>
            </div>
            <div class="page-header-right">
                <div class="flex items-center space-x-3">
                    <div id="data-freshness" class="data-freshness-indicator">
                        <span class="realtime-indicator pulse"></span>
                        <span class="freshness-text">Loading...</span>
                    </div>
                    <button class="btn btn-secondary" id="export-courses">
                        <span class="btn-icon">📥</span>
                        Export
                    </button>
                    <button class="btn btn-primary" id="view-historical-courses">
                        <span class="btn-icon">�</span>
                        Historical View
                    </button>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="ler-tabs">
            <nav class="tab-nav">
                <button class="tab-button active" data-tab="funnel">
                    <span class="tab-icon">📊</span>
                    Enrollment Funnel
                </button>
                <button class="tab-button" data-tab="completion">
                    <span class="tab-icon">📈</span>
                    Completion Analysis
                </button>
                <button class="tab-button" data-tab="dropoff">
                    <span class="tab-icon">📉</span>
                    Drop-off Points
                </button>
                <button class="tab-button" data-tab="leaderboard">
                    <span class="tab-icon">🏆</span>
                    Course Leaderboard
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Enrollment Funnel Tab -->
            <div id="funnel-tab" class="tab-pane active">
                <!-- KPI Cards -->
                <div class="ler-kpi-grid">
                    <div class="ler-kpi-card">
                        <h3>Total Courses</h3>
                        <div class="ler-kpi-value" id="total-courses">
                            <span class="loading-skeleton">...</span>
                        </div>
                        <div class="ler-kpi-change" id="total-courses-change">+0</div>
                    </div>
                    <div class="ler-kpi-card">
                        <h3>Active Enrollments</h3>
                        <div class="ler-kpi-value" id="active-enrollments">
                            <span class="loading-skeleton">...</span>
                        </div>
                        <div class="ler-kpi-change" id="active-enrollments-change">+0</div>
                    </div>
                    <div class="ler-kpi-card">
                        <h3>Completion Rate</h3>
                        <div class="ler-kpi-value" id="course-completion-rate">
                            <span class="loading-skeleton">...</span>
                        </div>
                        <div class="ler-kpi-change" id="completion-rate-change">+0%</div>
                    </div>
                    <div class="ler-kpi-card">
                        <h3>Average Duration</h3>
                        <div class="ler-kpi-value" id="average-duration">
                            <span class="loading-skeleton">...</span>
                        </div>
                        <div class="ler-kpi-change" id="duration-change">+0h</div>
                    </div>
                </div>

                <!-- Enrollment Funnel Chart -->
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>Enrollment Funnel Analysis</h3>
                        <p class="chart-subtitle">Track learner progression through course stages</p>
                    </div>
                    <div class="chart-container">
                        <div id="funnel-loading" class="ler-loading">
                            <div class="ler-spinner"></div>
                            <p>Loading enrollment funnel data...</p>
                        </div>
                        <canvas id="enrollment-funnel-chart" style="display: none;"></canvas>
                        <div id="funnel-empty" class="ler-empty-state" style="display: none;">
                            <h2>📊 Enrollment funnel analysis will be displayed here</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completion Analysis Tab -->
            <div id="completion-tab" class="tab-pane">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>Course Completion Analysis</h3>
                        <p class="chart-subtitle">Detailed completion metrics and trends</p>
                    </div>
                    <div class="chart-container">
                        <div id="completion-loading" class="ler-loading">
                            <div class="ler-spinner"></div>
                            <p>Loading completion analysis...</p>
                        </div>
                        <div id="completion-content" style="display: none;">
                            <!-- Completion Rate by Course -->
                            <div class="analysis-section">
                                <h4>Completion Rate by Course</h4>
                                <canvas id="completion-by-course-chart"></canvas>
                            </div>
                            
                            <!-- Completion Trends -->
                            <div class="analysis-section">
                                <h4>Completion Trends (Last 30 Days)</h4>
                                <canvas id="completion-trends-chart"></canvas>
                            </div>
                            
                            <!-- Average Completion Time -->
                            <div class="analysis-section">
                                <h4>Average Time to Complete</h4>
                                <canvas id="completion-time-chart"></canvas>
                            </div>
                        </div>
                        <div id="completion-empty" class="ler-empty-state" style="display: none;">
                            <h2>📈 Completion analysis will be displayed here</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Drop-off Points Tab -->
            <div id="dropoff-tab" class="tab-pane">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>Course Drop-off Points</h3>
                        <p class="chart-subtitle">Identify where learners are dropping off</p>
                    </div>
                    <div class="chart-container">
                        <div id="dropoff-loading" class="ler-loading">
                            <div class="ler-spinner"></div>
                            <p>Loading drop-off analysis...</p>
                        </div>
                        <div id="dropoff-content" style="display: none;">
                            <!-- Progress Distribution -->
                            <div class="analysis-section">
                                <h4>Progress Distribution</h4>
                                <canvas id="progress-distribution-chart"></canvas>
                            </div>
                            
                            <!-- High Drop-off Courses -->
                            <div class="analysis-section">
                                <h4>Courses with Highest Drop-off Rates</h4>
                                <div class="table-container">
                                    <table class="ler-table" id="dropoff-courses-table">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Total Enrollments</th>
                                                <th>Early Drop-off Rate</th>
                                                <th>Mid Drop-off Rate</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dropoff-courses-body">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Lesson Drop-offs -->
                            <div class="analysis-section">
                                <h4>Common Drop-off Points by Lesson</h4>
                                <div class="table-container">
                                    <table class="ler-table" id="lesson-dropoffs-table">
                                        <thead>
                                            <tr>
                                                <th>Lesson</th>
                                                <th>Course</th>
                                                <th>Students Reached</th>
                                                <th>Drop-off Rate</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lesson-dropoffs-body">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="dropoff-empty" class="ler-empty-state" style="display: none;">
                            <h2>📉 Drop-off analysis will be displayed here</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Leaderboard Tab -->
            <div id="leaderboard-tab" class="tab-pane">
                <!-- Filters -->
                <div class="ler-filters">
                    <div class="filter-group">
                        <label for="course-filter">Course:</label>
                        <select id="course-filter" class="filter-select">
                            <option value="">All Courses</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="date-range-filter">Date Range:</label>
                        <select id="date-range-filter" class="filter-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="all">All time</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="sort-by-filter">Sort by:</label>
                        <select id="sort-by-filter" class="filter-select">
                            <option value="points">Total Points</option>
                            <option value="completion">Completion %</option>
                            <option value="time">Time Spent</option>
                            <option value="score">Quiz Score</option>
                        </select>
                    </div>
                    <button id="apply-filters" class="btn btn-primary">Apply Filters</button>
                    <button id="export-leaderboard" class="btn btn-secondary">Export CSV</button>
                </div>

                <!-- Leaderboard Content -->
                <div class="leaderboard-container">
                    <div id="leaderboard-loading" class="ler-loading">
                        <div class="ler-spinner"></div>
                        <p>Loading leaderboard data...</p>
                    </div>
                    
                    <!-- Top Performers -->
                    <div id="leaderboard-content" style="display: none;">
                        <div class="leaderboard-section">
                            <h3>🏆 Top Performers</h3>
                            <div class="top-performers-grid" id="top-performers">
                                <!-- Top performers will be populated here -->
                            </div>
                        </div>

                        <!-- Course Rankings -->
                        <div class="leaderboard-section">
                            <h3>📊 Course Rankings</h3>
                            <div class="table-container">
                                <table class="ler-table" id="course-rankings-table">
                                    <thead>
                                        <tr>
                                            <th>Rank</th>
                                            <th>Course</th>
                                            <th>Completion Rate</th>
                                            <th>Avg Performance</th>
                                            <th>Engagement Score</th>
                                            <th>Avg Time Spent</th>
                                        </tr>
                                    </thead>
                                    <tbody id="course-rankings-body">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Detailed Leaderboard -->
                        <div class="leaderboard-section">
                            <h3>📋 Detailed Leaderboard</h3>
                            <div class="table-container">
                                <table class="ler-table" id="detailed-leaderboard-table">
                                    <thead>
                                        <tr>
                                            <th>Rank</th>
                                            <th>Learner</th>
                                            <th>Course</th>
                                            <th>Completion %</th>
                                            <th>Points</th>
                                            <th>Quiz Score</th>
                                            <th>Time Spent</th>
                                            <th>Badges</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detailed-leaderboard-body">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Engagement Statistics -->
                        <div class="leaderboard-section">
                            <h3>⚡ Engagement Statistics</h3>
                            <div class="engagement-stats-grid" id="engagement-stats">
                                <!-- Engagement stats will be populated here -->
                            </div>
                        </div>
                    </div>

                    <div id="leaderboard-empty" class="ler-empty-state" style="display: none;">
                        <h2>🏆 Course leaderboard will be displayed here</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Enhanced Courses Page with Real-time Data
document.addEventListener('DOMContentLoaded', function() {
    const CoursesPage = {
        currentTab: 'funnel',
        isHistoricalMode: false,
        refreshInterval: null,
        
        init: function() {
            console.log('Initializing Courses Page');
            this.setupTabNavigation();
            this.setupHistoricalToggle();
            this.setupExport();
            this.loadInitialData();
            this.startAutoRefresh();
        },
        
        setupTabNavigation: function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabPanes = document.querySelectorAll('.tab-pane');
            
            console.log('Setting up tab navigation. Found', tabButtons.length, 'buttons');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetTab = button.dataset.tab;
                    
                    console.log('Tab clicked:', targetTab);
                    
                    // Update active tab button
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                    
                    // Update active tab pane
                    tabPanes.forEach(pane => pane.classList.remove('active'));
                    const targetPane = document.getElementById(targetTab + '-tab');
                    if (targetPane) {
                        targetPane.classList.add('active');
                    }
                    
                    // Update current tab and load data
                    this.currentTab = targetTab;
                    this.loadTabData(targetTab);
                });
            });
        },
        
        setupHistoricalToggle: function() {
            const historicalBtn = document.getElementById('view-historical-courses');
            if (historicalBtn) {
                historicalBtn.addEventListener('click', () => {
                    this.isHistoricalMode = !this.isHistoricalMode;
                    this.updateHistoricalButton();
                    this.loadTabData(this.currentTab);
                });
            }
        },
        
        updateHistoricalButton: function() {
            const btn = document.getElementById('view-historical-courses');
            if (btn) {
                if (this.isHistoricalMode) {
                    btn.innerHTML = '<span class="btn-icon">📊</span> Real-time View';
                    btn.classList.add('active');
                } else {
                    btn.innerHTML = '<span class="btn-icon">📈</span> Historical View';
                    btn.classList.remove('active');
                }
            }
        },
        
        setupExport: function() {
            document.getElementById('export-courses')?.addEventListener('click', () => {
                this.exportData();
            });
        },
        
        loadInitialData: function() {
            console.log('Loading initial data for courses page');
            this.updateDataFreshness();
            this.loadTabData(this.currentTab);
        },
        
        loadTabData: function(tab) {
            console.log('Loading data for tab:', tab);
            
            switch(tab) {
                case 'funnel':
                    this.loadEnrollmentFunnel();
                    break;
                case 'completion':
                    this.loadCompletionAnalysis();
                    break;
                case 'dropoff':
                    this.loadDropoffAnalysis();
                    break;
                case 'leaderboard':
                    this.loadLeaderboard();
                    break;
            }
        },
        
        loadEnrollmentFunnel: function() {
            console.log('Loading enrollment funnel data');
            this.showLoading('funnel-loading');
            
            // Load KPI summary data
            fetch(`${lerAdmin.restUrl}courses/summary`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Courses summary data:', data);
                if (data.success && data.data) {
                    this.updateKPICards(data.data);
                }
            })
            .catch(error => {
                console.error('Error loading course summary:', error);
            });
            
            // Load funnel data
            const endpoint = this.isHistoricalMode ? 
                'courses/enrollment-funnel?historical=true' : 
                'courses/enrollment-funnel';
                
            fetch(`${lerAdmin.restUrl}${endpoint}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Enrollment funnel data:', data);
                this.hideLoading('funnel-loading');
                
                if (data.success && data.data) {
                    this.renderEnrollmentFunnelChart(data.data);
                    document.getElementById('enrollment-funnel-chart').style.display = 'block';
                } else {
                    this.showEmpty('funnel-empty');
                }
            })
            .catch(error => {
                console.error('Error loading enrollment funnel:', error);
                this.hideLoading('funnel-loading');
                this.showEmpty('funnel-empty');
            });
        },
        
        loadCompletionAnalysis: function() {
            console.log('Loading completion analysis data');
            this.showLoading('completion-loading');
            
            const endpoint = this.isHistoricalMode ? 
                'courses/completion-analysis?historical=true' : 
                'courses/completion-analysis';
                
            fetch(`${lerAdmin.restUrl}${endpoint}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Completion analysis data:', data);
                this.hideLoading('completion-loading');
                
                if (data.success && data.data) {
                    this.renderCompletionAnalysis(data.data);
                    document.getElementById('completion-content').style.display = 'block';
                } else {
                    this.showEmpty('completion-empty');
                }
            })
            .catch(error => {
                console.error('Error loading completion analysis:', error);
                this.hideLoading('completion-loading');
                this.showEmpty('completion-empty');
            });
        },
        
        loadDropoffAnalysis: function() {
            console.log('Loading dropoff analysis data');
            this.showLoading('dropoff-loading');
            
            const endpoint = this.isHistoricalMode ? 
                'courses/dropoff-analysis?historical=true' : 
                'courses/dropoff-analysis';
                
            fetch(`${lerAdmin.restUrl}${endpoint}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Dropoff analysis data:', data);
                this.hideLoading('dropoff-loading');
                
                if (data.success && data.data) {
                    this.renderDropoffAnalysis(data.data);
                    document.getElementById('dropoff-content').style.display = 'block';
                } else {
                    this.showEmpty('dropoff-empty');
                }
            })
            .catch(error => {
                console.error('Error loading dropoff analysis:', error);
                this.hideLoading('dropoff-loading');
                this.showEmpty('dropoff-empty');
            });
        },
        
        loadLeaderboard: function() {
            console.log('Loading leaderboard data');
            this.showLoading('leaderboard-loading');
            
            const params = new URLSearchParams({
                historical: this.isHistoricalMode,
                limit: 20
            });
            
            fetch(`${lerAdmin.restUrl}courses/leaderboard?${params}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Leaderboard data:', data);
                this.hideLoading('leaderboard-loading');
                
                if (data.success && data.data) {
                    this.renderLeaderboard(data.data);
                    document.getElementById('leaderboard-content').style.display = 'block';
                } else {
                    this.showEmpty('leaderboard-empty');
                }
            })
            .catch(error => {
                console.error('Error loading leaderboard:', error);
                this.hideLoading('leaderboard-loading');
                this.showEmpty('leaderboard-empty');
            });
        },
        
        updateKPICards: function(data) {
            const totalCoursesEl = document.getElementById('total-courses');
            const activeEnrollmentsEl = document.getElementById('active-enrollments');
            const completionRateEl = document.getElementById('course-completion-rate');
            const averageDurationEl = document.getElementById('average-duration');
            
            if (totalCoursesEl) {
                totalCoursesEl.innerHTML = `<span class="kpi-number">${data.totalCourses || 0}</span>`;
            }
            
            if (activeEnrollmentsEl) {
                activeEnrollmentsEl.innerHTML = `<span class="kpi-number">${data.activeEnrollments || 0}</span>`;
            }
            
            if (completionRateEl) {
                completionRateEl.innerHTML = `<span class="kpi-number">${(data.completionRate || 0).toFixed(1)}%</span>`;
            }
            
            if (averageDurationEl) {
                const duration = data.averageDuration || 0;
                averageDurationEl.innerHTML = `<span class="kpi-number">${duration}h</span>`;
            }
            
            // Update trend indicators if available
            if (data.trends) {
                this.updateKPITrends(data.trends);
            }
        },
        
        updateKPITrends: function(trends) {
            const elements = {
                'total-courses-change': trends.totalCourses,
                'active-enrollments-change': trends.activeEnrollments,
                'completion-rate-change': trends.completionRate,
                'duration-change': trends.averageDuration
            };
            
            Object.entries(elements).forEach(([id, value]) => {
                const element = document.getElementById(id);
                if (element && value !== undefined) {
                    const sign = value >= 0 ? '+' : '';
                    const suffix = id.includes('rate') ? '%' : 
                                  id.includes('duration') ? 'h' : '';
                    element.textContent = `${sign}${value}${suffix}`;
                    element.className = `ler-kpi-change ${value >= 0 ? 'positive' : 'negative'}`;
                }
            });
        },
        
        renderEnrollmentFunnelChart: function(data) {
            const chartContainer = document.getElementById('enrollment-funnel-chart');
            if (!chartContainer || !data) return;
            
            // Create a simple funnel visualization
            chartContainer.innerHTML = `
                <div class="funnel-chart">
                    <div class="funnel-stage" style="width: 100%">
                        <div class="stage-label">Course Views</div>
                        <div class="stage-value">${data.views || 0}</div>
                    </div>
                    <div class="funnel-stage" style="width: 80%">
                        <div class="stage-label">Started Enrollment</div>
                        <div class="stage-value">${data.started || 0}</div>
                    </div>
                    <div class="funnel-stage" style="width: 60%">
                        <div class="stage-label">Completed Enrollment</div>
                        <div class="stage-value">${data.enrolled || 0}</div>
                    </div>
                    <div class="funnel-stage" style="width: 40%">
                        <div class="stage-label">Started Course</div>
                        <div class="stage-value">${data.started_course || 0}</div>
                    </div>
                    <div class="funnel-stage" style="width: 25%">
                        <div class="stage-label">Completed Course</div>
                        <div class="stage-value">${data.completed || 0}</div>
                    </div>
                </div>
            `;
        },
        
        renderCompletionAnalysis: function(data) {
            const container = document.getElementById('completion-content');
            if (!container || !data) return;
            
            container.innerHTML = `
                <div class="completion-analysis">
                    <div class="completion-stats-grid">
                        <div class="stat-card">
                            <h4>Overall Completion Rate</h4>
                            <div class="stat-value">${(data.overallRate || 0).toFixed(1)}%</div>
                        </div>
                        <div class="stat-card">
                            <h4>Average Time to Complete</h4>
                            <div class="stat-value">${data.averageTime || 0} days</div>
                        </div>
                        <div class="stat-card">
                            <h4>Most Completed Course</h4>
                            <div class="stat-value">${data.topCourse || 'N/A'}</div>
                        </div>
                        <div class="stat-card">
                            <h4>Completion Trend</h4>
                            <div class="stat-value ${(data.trend || 0) >= 0 ? 'positive' : 'negative'}">
                                ${(data.trend || 0) >= 0 ? '+' : ''}${(data.trend || 0).toFixed(1)}%
                            </div>
                        </div>
                    </div>
                    
                    ${data.courseBreakdown ? `
                        <div class="course-completion-table">
                            <h4>Course Completion Breakdown</h4>
                            <table class="ler-table">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Enrolled</th>
                                        <th>Completed</th>
                                        <th>Rate</th>
                                        <th>Avg. Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${data.courseBreakdown.map(course => `
                                        <tr>
                                            <td>${course.name}</td>
                                            <td>${course.enrolled}</td>
                                            <td>${course.completed}</td>
                                            <td>${course.rate.toFixed(1)}%</td>
                                            <td>${course.avgTime} days</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    ` : ''}
                </div>
            `;
        },
        
        renderDropoffAnalysis: function(data) {
            const container = document.getElementById('dropoff-content');
            if (!container || !data) return;
            
            container.innerHTML = `
                <div class="dropoff-analysis">
                    <div class="dropoff-summary">
                        <h4>Drop-off Summary</h4>
                        <div class="dropoff-stats">
                            <div class="stat">
                                <span class="stat-label">Highest Drop-off Rate</span>
                                <span class="stat-value">${(data.highestDropoff || 0).toFixed(1)}%</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Most Critical Point</span>
                                <span class="stat-value">${data.criticalPoint || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                    
                    ${data.dropoffPoints ? `
                        <div class="dropoff-points-table">
                            <h4>Drop-off Points Analysis</h4>
                            <table class="ler-table">
                                <thead>
                                    <tr>
                                        <th>Course Section</th>
                                        <th>Users at Start</th>
                                        <th>Users Completed</th>
                                        <th>Drop-off Rate</th>
                                        <th>Avg. Time Spent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${data.dropoffPoints.map(point => `
                                        <tr class="${point.dropoffRate > 30 ? 'high-dropoff' : ''}">
                                            <td>${point.section}</td>
                                            <td>${point.startUsers}</td>
                                            <td>${point.completedUsers}</td>
                                            <td class="dropoff-rate">${point.dropoffRate.toFixed(1)}%</td>
                                            <td>${point.avgTime} minutes</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    ` : ''}
                </div>
            `;
        },
        
        renderLeaderboard: function(data) {
            const container = document.getElementById('leaderboard-content');
            if (!container || !data) return;
            
            container.innerHTML = `
                <div class="leaderboard-section">
                    ${data.courses ? `
                        <div class="course-leaderboard">
                            <h4>Top Performing Courses</h4>
                            <div class="leaderboard-table">
                                <table class="ler-table">
                                    <thead>
                                        <tr>
                                            <th>Rank</th>
                                            <th>Course</th>
                                            <th>Enrollments</th>
                                            <th>Completion Rate</th>
                                            <th>Avg. Score</th>
                                            <th>Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.courses.map((course, index) => `
                                            <tr class="rank-${index + 1}">
                                                <td>
                                                    <span class="rank-badge">#${index + 1}</span>
                                                </td>
                                                <td>
                                                    <div class="course-info">
                                                        <div class="course-name">${course.name}</div>
                                                        <div class="course-category">${course.category || ''}</div>
                                                    </div>
                                                </td>
                                                <td>${course.enrollments}</td>
                                                <td>
                                                    <div class="progress-indicator">
                                                        <div class="progress-bar">
                                                            <div class="progress-fill" style="width: ${course.completionRate}%"></div>
                                                        </div>
                                                        <span class="progress-text">${course.completionRate.toFixed(1)}%</span>
                                                    </div>
                                                </td>
                                                <td>${course.avgScore ? course.avgScore.toFixed(1) : 'N/A'}</td>
                                                <td>$${course.revenue || 0}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    ` : ''}
                    
                    ${data.learners ? `
                        <div class="learner-leaderboard">
                            <h4>Top Learners</h4>
                            <div class="learners-grid">
                                ${data.learners.slice(0, 6).map((learner, index) => `
                                    <div class="learner-card rank-${index + 1}">
                                        <div class="learner-rank">#${index + 1}</div>
                                        <div class="learner-avatar">
                                            ${learner.avatar ? 
                                                `<img src="${learner.avatar}" alt="${learner.name}">` :
                                                `<div class="avatar-placeholder">${this.getUserInitials(learner.name)}</div>`
                                            }
                                        </div>
                                        <div class="learner-info">
                                            <h5>${learner.name}</h5>
                                            <div class="learner-stats">
                                                <div class="stat">
                                                    <span class="stat-value">${learner.coursesCompleted}</span>
                                                    <span class="stat-label">Courses</span>
                                                </div>
                                                <div class="stat">
                                                    <span class="stat-value">${learner.points}</span>
                                                    <span class="stat-label">Points</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}
                </div>
            `;
        },
        
        updateDataFreshness: function() {
            const indicator = document.getElementById('data-freshness');
            if (indicator) {
                const now = new Date();
                const timeString = now.toLocaleTimeString();
                indicator.innerHTML = `
                    <span class="realtime-indicator ${this.isHistoricalMode ? '' : 'pulse'}"></span>
                    <span class="freshness-text">
                        ${this.isHistoricalMode ? 'Historical Data' : `Updated ${timeString}`}
                    </span>
                `;
            }
        },
        
        startAutoRefresh: function() {
            if (!this.isHistoricalMode) {
                this.refreshInterval = setInterval(() => {
                    this.updateDataFreshness();
                    this.loadTabData(this.currentTab);
                }, 30000); // Refresh every 30 seconds
            }
        },
        
        stopAutoRefresh: function() {
            if (this.refreshInterval) {
                clearInterval(this.refreshInterval);
                this.refreshInterval = null;
            }
        },
        
        exportData: function() {
            console.log('Exporting courses data...');
            // TODO: Implement export functionality
            alert('Export functionality coming soon!');
        },
        
        // Utility functions
        showLoading: function(elementId) {
            const element = document.getElementById(elementId);
            if (element) element.style.display = 'block';
        },
        
        hideLoading: function(elementId) {
            const element = document.getElementById(elementId);
            if (element) element.style.display = 'none';
        },
        
        showEmpty: function(elementId) {
            const element = document.getElementById(elementId);
            if (element) element.style.display = 'block';
        },
        
        getUserInitials: function(name) {
            if (!name || typeof name !== 'string') return 'U';
            return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
        }
    };
    
    // Initialize the courses page
    CoursesPage.init();
    
    // Handle page visibility changes to pause/resume auto-refresh
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            CoursesPage.stopAutoRefresh();
        } else {
            CoursesPage.startAutoRefresh();
        }
    });
});
</script>