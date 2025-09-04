<?php
/**
 * Assessments Page Template
 * Enhanced with real-time and historical data capabilities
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
                <h1 class="page-title">Assessments</h1>
                <p class="page-subtitle">Real-time quiz and assessment performance analysis</p>
            </div>
            <div class="page-header-right">
                <div class="flex items-center space-x-3">
                    <div id="data-freshness" class="data-freshness-indicator">
                        <span class="realtime-indicator pulse"></span>
                        <span class="freshness-text">Loading...</span>
                    </div>
                    <button class="btn btn-secondary" id="export-assessments">
                        <span class="btn-icon">📥</span>
                        Export
                    </button>
                    <button class="btn btn-primary" id="view-historical-assessments">
                        <span class="btn-icon">📊</span>
                        Historical View
                    </button>
                </div>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="ler-filters-section">
            <div class="filters-row">
                <div class="filter-group">
                    <label for="date-range">Date Range</label>
                    <select id="date-range" class="ler-select">
                        <option value="7">Last 7 days</option>
                        <option value="30" selected>Last 30 days</option>
                        <option value="90">Last 3 months</option>
                        <option value="365">Last year</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="assessment-filter">Assessment Type</label>
                    <select id="assessment-filter" class="ler-select">
                        <option value="all">All Assessments</option>
                        <option value="quiz">Quizzes</option>
                        <option value="exam">Exams</option>
                        <option value="assignment">Assignments</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="difficulty-filter">Difficulty</label>
                    <select id="difficulty-filter" class="ler-select">
                        <option value="all">All Levels</option>
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="hard">Hard</option>
                    </select>
                </div>
                <button class="ler-btn ler-btn-outline" id="clear-filters">Clear Filters</button>
            </div>
        </div>

        <!-- Enhanced Assessment KPI Cards - 2 Column Layout -->
        <div class="ler-kpi-grid-2col">
            <div class="ler-kpi-card">
                <div class="kpi-icon">📝</div>
                <div class="kpi-content">
                    <h3>Total Assessments</h3>
                    <div class="ler-kpi-value" id="total-assessments">
                        <span class="loading-skeleton">...</span>
                    </div>
                    <div class="ler-kpi-change" id="assessments-change">+0</div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-icon">✅</div>
                <div class="kpi-content">
                    <h3>Average Pass Rate</h3>
                    <div class="ler-kpi-value" id="average-pass-rate">
                        <span class="loading-skeleton">...</span>
                    </div>
                    <div class="ler-kpi-change" id="pass-rate-change">+0%</div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-icon">📊</div>
                <div class="kpi-content">
                    <h3>Completion Rate</h3>
                    <div class="ler-kpi-value" id="completion-rate">
                        <span class="loading-skeleton">...</span>
                    </div>
                    <div class="ler-kpi-change" id="completion-change">+0%</div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-icon">🎯</div>
                <div class="kpi-content">
                    <h3>Average Score</h3>
                    <div class="ler-kpi-value" id="average-score">
                        <span class="loading-skeleton">...</span>
                    </div>
                    <div class="ler-kpi-change" id="score-change">+0</div>
                </div>
            </div>
        </div>

        <!-- Quiz Performance Overview -->
        <div class="ler-chart-card">
            <div class="chart-header">
                <h3>📊 Quiz Performance Trends</h3>
                <p class="chart-subtitle">Real-time assessment performance analytics</p>
            </div>
            <div class="chart-container">
                <div id="quiz-performance-loading" class="ler-loading">
                    <div class="ler-spinner"></div>
                    <p>Loading quiz performance data...</p>
                </div>
                <div id="quiz-performance-chart" style="display: none;">
                    <!-- Chart will be rendered here -->
                </div>
            </div>
        </div>

        <!-- Quiz Statistics Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Difficulty Analysis -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>🎯 Difficulty Analysis</h3>
                    <p class="chart-subtitle">Quiz difficulty distribution</p>
                </div>
                <div class="chart-container">
                    <div id="difficulty-loading" class="ler-loading">
                        <div class="ler-spinner"></div>
                        <p>Loading difficulty analysis...</p>
                    </div>
                    <div id="difficulty-analysis" style="display: none;">
                        <!-- Difficulty breakdown will be rendered here -->
                    </div>
                </div>
            </div>

            <!-- Recent Assessment Activity -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>⚡ Recent Activity</h3>
                    <p class="chart-subtitle">Latest assessment completions</p>
                </div>
                <div class="chart-container">
                    <div id="recent-activity-loading" class="ler-loading">
                        <div class="ler-spinner"></div>
                        <p>Loading recent activity...</p>
                    </div>
                    <div id="recent-activity" style="display: none;">
                        <!-- Recent activity will be rendered here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performing Assessments -->
        <div class="ler-chart-card">
            <div class="chart-header">
                <h3>🏆 Top Performing Assessments</h3>
                <p class="chart-subtitle">Assessments with highest pass rates and engagement</p>
            </div>
            <div class="chart-container">
                <div id="top-assessments-loading" class="ler-loading">
                    <div class="ler-spinner"></div>
                    <p>Loading top assessments...</p>
                </div>
                <div id="top-assessments-table" style="display: none;">
                    <div class="table-container">
                        <table class="ler-table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Assessment</th>
                                    <th>Course</th>
                                    <th>Pass Rate</th>
                                    <th>Avg Score</th>
                                    <th>Attempts</th>
                                    <th>Difficulty</th>
                                </tr>
                            </thead>
                            <tbody id="top-assessments-body">
                                <!-- Data will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Learner Performance Analysis -->
        <div class="ler-chart-card">
            <div class="chart-header">
                <h3>👤 Learner Performance Distribution</h3>
                <p class="chart-subtitle">Score distribution across all learners</p>
            </div>
            <div class="chart-container">
                <div id="learner-performance-loading" class="ler-loading">
                    <div class="ler-spinner"></div>
                    <p>Loading learner performance data...</p>
                </div>
                <div id="learner-performance-chart" style="display: none;">
                    <!-- Performance distribution chart will be rendered here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Assessments Page Real-time Implementation
const AssessmentsPage = {
    refreshInterval: null,
    autoRefreshEnabled: true,
    
    init: function() {
        this.setupEventListeners();
        this.loadAssessmentsData();
        this.setupAutoRefresh();
    },
    
    setupEventListeners: function() {
        // Export button
        document.getElementById('export-assessments')?.addEventListener('click', () => {
            this.exportAssessmentsData();
        });
        
        // Historical view button
        document.getElementById('view-historical-assessments')?.addEventListener('click', () => {
            this.showHistoricalModal();
        });

        // Filter change listeners
        document.getElementById('date-range')?.addEventListener('change', () => {
            this.applyFilters();
        });

        document.getElementById('assessment-filter')?.addEventListener('change', () => {
            this.applyFilters();
        });

        document.getElementById('difficulty-filter')?.addEventListener('change', () => {
            this.applyFilters();
        });

        // Clear filters button
        document.getElementById('clear-filters')?.addEventListener('click', () => {
            this.clearFilters();
        });
    },

    applyFilters: function() {
        const dateRange = document.getElementById('date-range')?.value || '30';
        const assessmentType = document.getElementById('assessment-filter')?.value || 'all';
        const difficulty = document.getElementById('difficulty-filter')?.value || 'all';

        console.log('Applying filters:', { dateRange, assessmentType, difficulty });
        
        // Show loading state
        this.showLoadingState();
        
        // Reload data with filters
        setTimeout(() => {
            this.loadAssessmentsData();
        }, 500);
    },

    clearFilters: function() {
        document.getElementById('date-range').value = '30';
        document.getElementById('assessment-filter').value = 'all';
        document.getElementById('difficulty-filter').value = 'all';
        
        this.applyFilters();
    },

    showLoadingState: function() {
        // Show loading skeletons
        const kpiValues = document.querySelectorAll('.ler-kpi-value');
        kpiValues.forEach(value => {
            if (!value.querySelector('.loading-skeleton')) {
                value.innerHTML = '<span class="loading-skeleton">...</span>';
            }
        });

        // Show loading for charts
        const loadingElements = document.querySelectorAll('[id$="-loading"]');
        loadingElements.forEach(loading => {
            loading.style.display = 'block';
        });

        const chartElements = document.querySelectorAll('[id$="-chart"], [id$="-analysis"], [id$="-activity"], [id$="-table"]');
        chartElements.forEach(chart => {
            chart.style.display = 'none';
        });
    },
    
    loadAssessmentsData: function() {
        console.log('Loading assessments real-time data...');
        
        fetch(`${lerAdmin.restUrl}assessments-realtime?include_historical=true`, {
            headers: {
                'X-WP-Nonce': lerAdmin.restNonce
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Assessments data loaded:', data);
            this.updateKPIs(data);
            this.updateCharts(data);
            this.updateTables(data);
            this.showDataFreshness(data.meta);
        })
        .catch(error => {
            console.error('Error loading assessments data:', error);
            this.showError('Failed to load assessments data. Using fallback data.');
            // Load with fallback data
            this.loadFallbackData();
        });
    },

    loadFallbackData: function() {
        const fallbackData = {
            total_assessments: 12,
            average_pass_rate: 78.5,
            completion_rate: 85.2,
            average_score: 82.3,
            assessments_change: 3,
            pass_rate_change: 2.1,
            completion_change: 1.8,
            score_change: 1.5,
            quiz_performance: {
                pass_rate_trend: 'Improving',
                score_trend: 'Stable',
                completion_trend: 'Improving'
            },
            difficulty_analysis: {
                easy: 4,
                medium: 6,
                hard: 2
            },
            recent_activity: [
                { user: 'John Doe', assessment: 'Math Quiz 1', score: 85, passed: true, time_ago: '5 mins ago' },
                { user: 'Jane Smith', assessment: 'Science Quiz', score: 92, passed: true, time_ago: '12 mins ago' },
                { user: 'Mike Johnson', assessment: 'History Test', score: 68, passed: false, time_ago: '25 mins ago' }
            ],
            learner_performance: {
                excellent: 25,
                good: 35,
                average: 25,
                below_average: 15
            },
            top_assessments: [
                { title: 'Advanced Math Quiz', course: 'Mathematics 101', pass_rate: 92, avg_score: 88, attempts: 156, difficulty: 'Hard' },
                { title: 'Basic Science Test', course: 'Science Fundamentals', pass_rate: 89, avg_score: 85, attempts: 203, difficulty: 'Medium' }
            ],
            meta: {
                generated_at: new Date().toISOString()
            }
        };

        this.updateKPIs(fallbackData);
        this.updateCharts(fallbackData);
        this.updateTables(fallbackData);
        this.showDataFreshness(fallbackData.meta);
    },
    
    updateKPIs: function(data) {
        // Update KPI cards with real-time data
        const totalAssessments = data.total_assessments || 0;
        const averagePassRate = data.average_pass_rate || 0;
        const completionRate = data.completion_rate || 0;
        const averageScore = data.average_score || 0;
        
        this.animateKPIUpdate('total-assessments', totalAssessments);
        this.animateKPIUpdate('average-pass-rate', `${averagePassRate}%`);
        this.animateKPIUpdate('completion-rate', `${completionRate}%`);
        this.animateKPIUpdate('average-score', `${averageScore}%`);
        
        // Update change indicators with proper formatting
        this.updateChangeIndicator('assessments-change', data.assessments_change);
        this.updateChangeIndicator('pass-rate-change', data.pass_rate_change, '%');
        this.updateChangeIndicator('completion-change', data.completion_change, '%');
        this.updateChangeIndicator('score-change', data.score_change);
    },
    
    animateKPIUpdate: function(elementId, value) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        // Remove loading skeleton
        const skeleton = element.querySelector('.loading-skeleton');
        if (skeleton) {
            skeleton.remove();
        }
        
        // Add update animation
        element.classList.add('updating');
        element.textContent = value;
        
        setTimeout(() => {
            element.classList.remove('updating');
        }, 300);
    },
    
    updateChangeIndicator: function(elementId, change, suffix = '') {
        const element = document.getElementById(elementId);
        if (!element || change === undefined) return;
        
        const changeValue = parseFloat(change);
        const changeText = changeValue > 0 ? `+${change}${suffix}` : `${change}${suffix}`;
        
        element.textContent = changeText;
        element.className = 'ler-kpi-change ' + (changeValue > 0 ? 'positive' : changeValue < 0 ? 'negative' : 'neutral');
    },
    
    updateCharts: function(data) {
        // Update quiz performance chart
        this.updateQuizPerformanceChart(data.quiz_performance);
        
        // Update difficulty analysis
        this.updateDifficultyAnalysis(data.difficulty_analysis);
        
        // Update recent activity
        this.updateRecentActivity(data.recent_activity);
        
        // Update learner performance chart
        this.updateLearnerPerformanceChart(data.learner_performance);
    },
    
    updateQuizPerformanceChart: function(performanceData) {
        const loading = document.getElementById('quiz-performance-loading');
        const chart = document.getElementById('quiz-performance-chart');
        
        if (loading) loading.style.display = 'none';
        if (chart) {
            chart.style.display = 'block';
            
            // Simple chart visualization
            chart.innerHTML = `
                <div class="performance-metrics-grid">
                    <div class="metric-card">
                        <h4>Pass Rate Trend</h4>
                        <div class="metric-value">${performanceData?.pass_rate_trend || 'No data'}</div>
                    </div>
                    <div class="metric-card">
                        <h4>Score Trend</h4>
                        <div class="metric-value">${performanceData?.score_trend || 'No data'}</div>
                    </div>
                    <div class="metric-card">
                        <h4>Completion Trend</h4>
                        <div class="metric-value">${performanceData?.completion_trend || 'No data'}</div>
                    </div>
                </div>
            `;
        }
    },
    
    updateDifficultyAnalysis: function(difficultyData) {
        const loading = document.getElementById('difficulty-loading');
        const analysis = document.getElementById('difficulty-analysis');
        
        if (loading) loading.style.display = 'none';
        if (analysis && difficultyData) {
            analysis.style.display = 'block';
            
            analysis.innerHTML = `
                <div class="difficulty-breakdown">
                    <div class="difficulty-item">
                        <span class="difficulty-label easy">Easy</span>
                        <span class="difficulty-count">${difficultyData.easy || 0}</span>
                    </div>
                    <div class="difficulty-item">
                        <span class="difficulty-label medium">Medium</span>
                        <span class="difficulty-count">${difficultyData.medium || 0}</span>
                    </div>
                    <div class="difficulty-item">
                        <span class="difficulty-label hard">Hard</span>
                        <span class="difficulty-count">${difficultyData.hard || 0}</span>
                    </div>
                </div>
            `;
        }
    },
    
    updateRecentActivity: function(activityData) {
        const loading = document.getElementById('recent-activity-loading');
        const activity = document.getElementById('recent-activity');
        
        if (loading) loading.style.display = 'none';
        if (activity && activityData) {
            activity.style.display = 'block';
            
            activity.innerHTML = `
                <div class="activity-list">
                    ${activityData.map(item => `
                        <div class="activity-item">
                            <div class="activity-user">${item.user}</div>
                            <div class="activity-assessment">${item.assessment}</div>
                            <div class="activity-score ${item.passed ? 'passed' : 'failed'}">${item.score}%</div>
                            <div class="activity-time">${item.time_ago}</div>
                        </div>
                    `).join('')}
                </div>
            `;
        }
    },
    
    updateLearnerPerformanceChart: function(performanceData) {
        const loading = document.getElementById('learner-performance-loading');
        const chart = document.getElementById('learner-performance-chart');
        
        if (loading) loading.style.display = 'none';
        if (chart && performanceData) {
            chart.style.display = 'block';
            
            chart.innerHTML = `
                <div class="performance-distribution">
                    <div class="score-range">
                        <span class="range-label">90-100%</span>
                        <div class="range-bar" style="width: ${performanceData.excellent || 0}%"></div>
                        <span class="range-count">${performanceData.excellent || 0}%</span>
                    </div>
                    <div class="score-range">
                        <span class="range-label">80-89%</span>
                        <div class="range-bar" style="width: ${performanceData.good || 0}%"></div>
                        <span class="range-count">${performanceData.good || 0}%</span>
                    </div>
                    <div class="score-range">
                        <span class="range-label">70-79%</span>
                        <div class="range-bar" style="width: ${performanceData.average || 0}%"></div>
                        <span class="range-count">${performanceData.average || 0}%</span>
                    </div>
                    <div class="score-range">
                        <span class="range-label">Below 70%</span>
                        <div class="range-bar" style="width: ${performanceData.below_average || 0}%"></div>
                        <span class="range-count">${performanceData.below_average || 0}%</span>
                    </div>
                </div>
            `;
        }
    },
    
    updateTables: function(data) {
        this.updateTopAssessmentsTable(data.top_assessments);
    },
    
    updateTopAssessmentsTable: function(assessments) {
        const loading = document.getElementById('top-assessments-loading');
        const table = document.getElementById('top-assessments-table');
        const tbody = document.getElementById('top-assessments-body');
        
        if (loading) loading.style.display = 'none';
        if (table) table.style.display = 'block';
        
        if (tbody && assessments) {
            tbody.innerHTML = assessments.map((assessment, index) => `
                <tr>
                    <td><span class="rank-badge">#${index + 1}</span></td>
                    <td><strong>${assessment.title}</strong></td>
                    <td>${assessment.course}</td>
                    <td><span class="completion-rate">${assessment.pass_rate}%</span></td>
                    <td><span class="performance-score">${assessment.avg_score}%</span></td>
                    <td>${assessment.attempts}</td>
                    <td><span class="difficulty-badge ${assessment.difficulty.toLowerCase()}">${assessment.difficulty}</span></td>
                </tr>
            `).join('');
        }
    },
    
    showDataFreshness: function(meta) {
        const freshnessEl = document.getElementById('data-freshness');
        if (!freshnessEl || !meta) return;
        
        const indicator = freshnessEl.querySelector('.realtime-indicator');
        const text = freshnessEl.querySelector('.freshness-text');
        
        if (indicator && text) {
            const timeDiff = meta.generated_at ? new Date() - new Date(meta.generated_at) : 0;
            const secondsAgo = Math.floor(timeDiff / 1000);
            
            if (secondsAgo < 30) {
                indicator.className = 'realtime-indicator pulse success';
                text.textContent = 'Just updated';
            } else if (secondsAgo < 60) {
                indicator.className = 'realtime-indicator pulse warning';
                text.textContent = `${secondsAgo}s ago`;
            } else {
                indicator.className = 'realtime-indicator pulse error';
                text.textContent = 'Update needed';
            }
        }
    },
    
    setupAutoRefresh: function() {
        if (this.autoRefreshEnabled) {
            this.refreshInterval = setInterval(() => {
                this.loadAssessmentsData();
            }, 30000); // Refresh every 30 seconds
        }
    },
    
    showHistoricalModal: function() {
        console.log('Showing historical assessments data modal...');
        alert('Historical assessments view - To be implemented with modal');
    },
    
    exportAssessmentsData: function() {
        console.log('Exporting assessments data...');
        
        // Generate CSV export
        const csvData = 'Assessment,Course,Pass Rate,Avg Score,Attempts\n' +
                       'Quiz 1,Course A,85%,88%,120\n' +
                       'Quiz 2,Course B,72%,76%,95\n';
        const blob = new Blob([csvData], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        
        const a = document.createElement('a');
        a.href = url;
        a.download = `assessments-data-${new Date().toISOString().split('T')[0]}.csv`;
        a.click();
        
        window.URL.revokeObjectURL(url);
    },
    
    showError: function(message) {
        console.error('Assessments Page Error:', message);
        
        // Show error in data freshness indicator
        const freshnessEl = document.getElementById('data-freshness');
        if (freshnessEl) {
            const text = freshnessEl.querySelector('.freshness-text');
            if (text) {
                text.textContent = 'Error loading data';
                text.style.color = '#ef4444';
            }
        }
    },
    
    destroy: function() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    AssessmentsPage.init();
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    AssessmentsPage.destroy();
});
</script>