<?php
/**
 * Gamification Page Template
 * Enhanced badges, points, and leaderboards with real data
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
                <h1 class="page-title">🏆 Gamification Analytics</h1>
                <p class="page-subtitle">Comprehensive badges, points, leaderboards, and engagement insights</p>
            </div>
            <div class="page-header-right">
                <button class="btn btn-secondary" id="export-gamification">
                    <span class="btn-icon">📥</span>
                    Export
                </button>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="ler-chart-card">
            <div class="tab-navigation">
                <nav class="tab-nav">
                    <button class="tab-button active" data-tab="badges-earned">
                        🏅 Badges Earned
                    </button>
                    <button class="tab-button" data-tab="points-accumulated">
                        ⭐ Points Accumulated
                    </button>
                    <button class="tab-button" data-tab="leaderboard">
                        🏆 Leaderboard
                    </button>
                </nav>
            </div>
        </div>

        <!-- Badges Earned Tab -->
        <div id="badges-earned-tab" class="tab-content active">
            <!-- Badge KPI Cards -->
            <div class="ler-kpi-grid">
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">🏆</div>
                        <h3>Total Badges Earned</h3>
                    </div>
                    <div class="ler-kpi-value" id="total-badges">0</div>
                    <div class="ler-kpi-change positive" id="badges-change">+0%</div>
                    <p class="kpi-description">All badges earned by learners</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">👥</div>
                        <h3>Active Badge Recipients</h3>
                    </div>
                    <div class="ler-kpi-value" id="badge-recipients">0</div>
                    <div class="ler-kpi-change positive" id="recipients-change">+0%</div>
                    <p class="kpi-description">Learners who earned badges recently</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">🌟</div>
                        <h3>Most Popular Badge</h3>
                    </div>
                    <div class="ler-kpi-value" id="popular-badge">Loading...</div>
                    <div class="ler-kpi-change positive" id="popular-badge-count">0</div>
                    <p class="kpi-description">Badge earned most frequently</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">📊</div>
                        <h3>Badge Completion Rate</h3>
                    </div>
                    <div class="ler-kpi-value" id="badge-completion-rate">0%</div>
                    <div class="ler-kpi-change positive" id="completion-rate-change">+0%</div>
                    <p class="kpi-description">Percentage of available badges earned</p>
                </div>
            </div>

            <!-- Badge Charts Row -->
            <div class="ler-charts-row">
                <div class="ler-chart-card chart-full-width">
                    <div class="chart-header">
                        <h3>📈 Badge Earning Trends</h3>
                        <div class="chart-controls">
                            <select id="badge-period" class="chart-period-select">
                                <option value="7d">Last 7 days</option>
                                <option value="30d" selected>Last 30 days</option>
                                <option value="90d">Last 90 days</option>
                                <option value="1y">Last year</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-container chart-line">
                        <canvas id="badge-trends-chart"></canvas>
                    </div>
                </div>
            </div>

            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🎯 Badge Distribution</h3>
                        <div class="chart-info">
                            <p>Distribution of badges by category or type</p>
                        </div>
                    </div>
                    <div class="chart-container chart-doughnut">
                        <canvas id="badge-distribution-chart"></canvas>
                    </div>
                </div>

                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🏅 Top Badge Earners</h3>
                        <div class="chart-info">
                            <p>Learners with the most badges earned</p>
                        </div>
                    </div>
                    <div class="learners-table-container">
                        <div class="table-wrapper">
                            <table class="learners-table" id="badge-learners-table">
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Learner</th>
                                        <th>Badges</th>
                                    </tr>
                                </thead>
                                <tbody id="badge-learners-tbody">
                                    <tr>
                                        <td colspan="3" class="loading-row">Loading learners...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-pagination" id="badge-learners-pagination">
                            <!-- Pagination will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Badges List -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>🏆 All Available Badges</h3>
                    <div class="chart-info">
                        <p>Complete list of badges with earn counts and icons</p>
                    </div>
                </div>
                <div class="badges-grid" id="all-badges-grid">
                    <div class="badge-item loading">
                        <div class="badge-icon">🏆</div>
                        <div class="badge-details">
                            <h4>Loading badges...</h4>
                            <p>Please wait</p>
                        </div>
                        <div class="badge-stats">
                            <div class="earned-count">0</div>
                            <div class="earned-label">earned</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Points Accumulated Tab -->
        <div id="points-accumulated-tab" class="tab-content">
            <!-- Points KPI Cards -->
            <div class="ler-kpi-grid">
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">⭐</div>
                        <h3>Total Points Awarded</h3>
                    </div>
                    <div class="ler-kpi-value" id="total-points">0</div>
                    <div class="ler-kpi-change positive" id="points-change">+0%</div>
                    <p class="kpi-description">All points awarded to learners</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">👤</div>
                        <h3>Active Point Earners</h3>
                    </div>
                    <div class="ler-kpi-value" id="point-earners">0</div>
                    <div class="ler-kpi-change positive" id="earners-change">+0%</div>
                    <p class="kpi-description">Learners earning points recently</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">📊</div>
                        <h3>Avg Points per User</h3>
                    </div>
                    <div class="ler-kpi-value" id="avg-points-per-user">0</div>
                    <div class="ler-kpi-change positive" id="avg-points-change">+0%</div>
                    <p class="kpi-description">Average points earned per learner</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">🎯</div>
                        <h3>Points per Activity</h3>
                    </div>
                    <div class="ler-kpi-value" id="points-per-activity">0</div>
                    <div class="ler-kpi-change positive" id="activity-points-change">+0%</div>
                    <p class="kpi-description">Average points per completed activity</p>
                </div>
            </div>

            <!-- Points Charts -->
            <div class="ler-charts-row">
                <div class="ler-chart-card chart-full-width">
                    <div class="chart-header">
                        <h3>📈 Points Accumulation Over Time</h3>
                        <div class="chart-controls">
                            <select id="points-period" class="chart-period-select">
                                <option value="7d">Last 7 days</option>
                                <option value="30d" selected>Last 30 days</option>
                                <option value="90d">Last 90 days</option>
                                <option value="1y">Last year</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-container chart-area">
                        <canvas id="points-accumulation-chart"></canvas>
                    </div>
                </div>
            </div>

            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🎯 Points by Activity Type</h3>
                        <div class="chart-info">
                            <p>Breakdown of points earned by different activities</p>
                        </div>
                    </div>
                    <div class="chart-container chart-bar">
                        <canvas id="points-by-activity-chart"></canvas>
                    </div>
                </div>

                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>⭐ Top Point Earners</h3>
                        <div class="chart-info">
                            <p>Learners with the highest points accumulated</p>
                        </div>
                    </div>
                    <div class="learners-table-container">
                        <div class="table-wrapper">
                            <table class="learners-table" id="points-learners-table">
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Learner</th>
                                        <th>Points</th>
                                    </tr>
                                </thead>
                                <tbody id="points-learners-tbody">
                                    <tr>
                                        <td colspan="3" class="loading-row">Loading learners...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-pagination" id="points-learners-pagination">
                            <!-- Pagination will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaderboard Tab -->
        <div id="leaderboard-tab" class="tab-content">
            <!-- Achievement & Engagement Overview (Moved up per requirement 11) -->
            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🎯 Achievement Distribution</h3>
                        <div class="chart-info">
                            <p>Distribution of achievements across learners</p>
                        </div>
                    </div>
                    <div class="chart-container chart-bar">
                        <canvas id="achievement-distribution-chart"></canvas>
                    </div>
                </div>
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>📊 Engagement Levels</h3>
                        <div class="chart-info">
                            <p>Learner engagement categorization</p>
                        </div>
                    </div>
                    <div class="engagement-levels-grid" id="engagement-levels">
                        <div class="engagement-level high">
                            <div class="level-icon">🔥</div>
                            <div class="level-info">
                                <div class="level-label">Highly Engaged</div>
                                <div class="level-description">80%+ activity</div>
                                <div class="level-count" id="high-engagement">0</div>
                            </div>
                        </div>
                        <div class="engagement-level medium">
                            <div class="level-icon">⚡</div>
                            <div class="level-info">
                                <div class="level-label">Moderately Engaged</div>
                                <div class="level-description">50-79% activity</div>
                                <div class="level-count" id="medium-engagement">0</div>
                            </div>
                        </div>
                        <div class="engagement-level low">
                            <div class="level-icon">😴</div>
                            <div class="level-info">
                                <div class="level-label">Low Engagement</div>
                                <div class="level-description">&lt;50% activity</div>
                                <div class="level-count" id="low-engagement">0</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Leaderboard -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>🏆 Ultimate Leaderboard</h3>
                    <div class="chart-info">
                        <p>Comprehensive ranking with badges and points</p>
                    </div>
                </div>

                <!-- Leaderboard Controls -->
                <div class="leaderboard-controls">
                    <div class="control-group">
                        <label for="leaderboard-type">🎯 Sort By:</label>
                        <select id="leaderboard-type" class="filter-select">
                            <option value="total_score">Overall Score</option>
                            <option value="points">Total Points</option>
                            <option value="badges">Total Badges</option>
                            <option value="recent_activity">Recent Activity</option>
                        </select>
                    </div>
                    <div class="control-group">
                        <label for="leaderboard-period">📅 Period:</label>
                        <select id="leaderboard-period" class="filter-select">
                            <option value="all-time">All Time</option>
                            <option value="monthly" selected>This Month</option>
                            <option value="weekly">This Week</option>
                            <option value="daily">Today</option>
                        </select>
                    </div>
                    <div class="control-group">
                        <label for="leaderboard-search">🔍 Search:</label>
                        <input type="text" id="leaderboard-search" placeholder="Search learners..." class="search-input">
                    </div>
                </div>

                <!-- Advanced Leaderboard Table -->
                <div class="leaderboard-table-container">
                    <div class="table-wrapper">
                        <table class="leaderboard-table" id="leaderboard-table">
                            <thead>
                                <tr>
                                    <th class="rank-col sortable" data-sort="rank">
                                        <span>Rank</span>
                                        <i class="sort-icon">↕️</i>
                                    </th>
                                    <th class="learner-col sortable" data-sort="name">
                                        <span>Learner</span>
                                        <i class="sort-icon">↕️</i>
                                    </th>
                                    <th class="badges-col sortable" data-sort="badges">
                                        <span>Badges</span>
                                        <i class="sort-icon">↕️</i>
                                    </th>
                                    <th class="points-col sortable" data-sort="points">
                                        <span>Points</span>
                                        <i class="sort-icon">↕️</i>
                                    </th>
                                    <th class="score-col sortable" data-sort="total_score">
                                        <span>Total Score</span>
                                        <i class="sort-icon">↕️</i>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="leaderboard-tbody">
                                <tr>
                                    <td colspan="5" class="loading-row">Loading leaderboard...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-pagination" id="leaderboard-pagination">
                        <!-- Pagination will be inserted here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Freshness Indicator -->
        <div id="data-freshness" class="data-freshness-indicator"></div>
        <div id="gamification-errors" class="dashboard-errors"></div>
    </div>
</div>

<script>
// Enhanced Gamification Analytics with Real-time Data
document.addEventListener('DOMContentLoaded', function() {
    const GamificationPage = {
        refreshInterval: null,
        autoRefresh: true,
        refreshRate: 30000, // 30 seconds
        currentTab: 'badges-earned',

        init: function() {
            this.setupTabNavigation();
            this.loadGamificationData();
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
                    this.loadGamificationData();
                });
            });
        },

        setupEventListeners: function() {
            // Period selectors
            document.getElementById('badge-period')?.addEventListener('change', () => {
                this.loadGamificationData();
            });

            // Leaderboard controls
            document.getElementById('leaderboard-type')?.addEventListener('change', () => {
                this.loadLeaderboardData();
            });
            document.getElementById('leaderboard-period')?.addEventListener('change', () => {
                this.loadLeaderboardData();
            });
            document.getElementById('leaderboard-limit')?.addEventListener('change', () => {
                this.loadLeaderboardData();
            });
        },

        setupAutoRefresh: function() {
            if (this.autoRefresh) {
                this.refreshInterval = setInterval(() => {
                    this.loadGamificationData();
                }, this.refreshRate);
            }
        },

        loadGamificationData: function(showLoading = false) {
            if (showLoading) {
                this.showLoading();
            }

            const period = document.getElementById('badge-period')?.value || '30d';

            fetch(`${lerAdmin.restUrl}gamification-analytics?tab=${this.currentTab}&period=${period}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Gamification real-time data:', data);
                    this.updateGamificationMetrics(data.data);
                    this.showDataFreshness(data.meta.last_updated, data.meta.query_time);
                } else {
                    console.error('Gamification API error:', data.error);
                    this.showError('Failed to load gamification data');
                }
            })
            .catch(error => {
                console.error('Gamification fetch error:', error);
                this.showError('Network error loading gamification data');
            })
            .finally(() => {
                this.hideLoading();
            });
        },

        loadLeaderboardData: function() {
            const type = document.getElementById('leaderboard-type')?.value || 'points';
            const period = document.getElementById('leaderboard-period')?.value || 'monthly';
            const limit = document.getElementById('leaderboard-limit')?.value || '10';

            fetch(`${lerAdmin.restUrl}leaderboard-data?type=${type}&period=${period}&limit=${limit}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.updateLeaderboard(data.data.leaderboard);
                    this.updateEngagementLevels(data.data.engagement_levels);
                } else {
                    this.showError('Failed to load leaderboard data');
                }
            })
            .catch(error => {
                console.error('Leaderboard fetch error:', error);
                this.showError('Network error loading leaderboard');
            });
        },

        updateGamificationMetrics: function(data) {
            switch(this.currentTab) {
                case 'badges-earned':
                    this.updateBadgeMetrics(data.badge_analytics);
                    break;
                case 'points-accumulated':
                    this.updatePointsMetrics(data.points_analytics);
                    break;
                case 'leaderboard':
                    this.updateLeaderboardMetrics(data.leaderboard_analytics);
                    break;
            }
        },

        updateBadgeMetrics: function(badgeData) {
            if (!badgeData) return;

            document.getElementById('total-badges').textContent = badgeData.total_badges?.toLocaleString() || '0';
            document.getElementById('badge-recipients').textContent = badgeData.active_recipients?.toLocaleString() || '0';
            document.getElementById('popular-badge').textContent = badgeData.most_popular_badge?.name || 'None';
            document.getElementById('badge-completion-rate').textContent = (badgeData.completion_rate || 0) + '%';

            // Update top badges
            this.updateTopBadges(badgeData.top_badges);
        },

        updatePointsMetrics: function(pointsData) {
            if (!pointsData) return;

            document.getElementById('total-points').textContent = pointsData.total_points?.toLocaleString() || '0';
            document.getElementById('point-earners').textContent = pointsData.active_earners?.toLocaleString() || '0';
            document.getElementById('avg-points-per-user').textContent = pointsData.avg_points_per_user?.toLocaleString() || '0';
            document.getElementById('points-per-activity').textContent = pointsData.points_per_activity?.toLocaleString() || '0';
        },

        updateLeaderboardMetrics: function(leaderboardData) {
            if (leaderboardData) {
                this.loadLeaderboardData();
            }
        },

        updateTopBadges: function(badges) {
            const badgesContainer = document.getElementById('top-badges');
            if (!badgesContainer || !badges?.length) return;

            badgesContainer.innerHTML = badges.slice(0, 10).map(badge => `
                <div class="badge-item">
                    <div class="badge-info">
                        <div class="badge-icon">${badge.icon || '🏆'}</div>
                        <div class="badge-details">
                            <h4>${badge.name}</h4>
                            <p>${badge.description || 'No description'}</p>
                        </div>
                    </div>
                    <div class="badge-stats">
                        <div class="earned-count">${badge.earned_count}</div>
                        <div class="earned-label">earned</div>
                    </div>
                </div>
            `).join('');
        },

        updateLeaderboard: function(leaderboard) {
            const leaderboardBody = document.querySelector('.leaderboard-body');
            if (!leaderboardBody || !leaderboard?.length) return;

            leaderboardBody.innerHTML = leaderboard.map((user, index) => {
                const rank = index + 1;
                const medalIcon = rank === 1 ? '🥇' : rank === 2 ? '🥈' : rank === 3 ? '🥉' : '';
                const progressPercentage = Math.min((user.score / leaderboard[0].score) * 100, 100);

                return `
                    <div class="leaderboard-row">
                        <div class="rank-col">
                            ${medalIcon} #${rank}
                        </div>
                        <div class="user-col">
                            <div class="user-info">
                                <div class="user-name">${user.name}</div>
                                <div class="user-meta">${user.additional_info || ''}</div>
                            </div>
                        </div>
                        <div class="score-col">${user.score.toLocaleString()}</div>
                        <div class="progress-col">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: ${progressPercentage}%"></div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        },

        updateEngagementLevels: function(engagementData) {
            if (!engagementData) return;

            document.getElementById('high-engagement').textContent = engagementData.high || '0';
            document.getElementById('medium-engagement').textContent = engagementData.medium || '0';
            document.getElementById('low-engagement').textContent = engagementData.low || '0';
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
            console.error('Gamification Error:', message);
            
            const errorContainer = document.getElementById('gamification-errors');
            if (errorContainer) {
                errorContainer.innerHTML = `<div class="error-message">${message}</div>`;
                setTimeout(() => {
                    errorContainer.innerHTML = '';
                }, 5000);
            }
        }
    };

    // Initialize gamification page
    GamificationPage.init();

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (GamificationPage.refreshInterval) {
            clearInterval(GamificationPage.refreshInterval);
        }
    });

    // Make globally accessible
    window.GamificationPage = GamificationPage;
});
</script>
