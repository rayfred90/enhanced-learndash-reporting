<?php
/**
 * Community Page Template
 * Group/forum analytics with real data and enhanced filtering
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
                <h1 class="page-title">🏘️ Community Analytics</h1>
                <p class="page-subtitle">Comprehensive forum and group engagement metrics</p>
            </div>
            <div class="page-header-right">
                <button class="btn btn-secondary" id="export-community">
                    <span class="btn-icon">📥</span>
                    Export
                </button>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="ler-chart-card">
            <div class="tab-navigation">
                <nav class="tab-nav">
                    <button class="tab-button active" data-tab="forum-activity">
                        💬 Forum Activity
                    </button>
                    <button class="tab-button" data-tab="group-participation">
                        👥 Group Participation
                    </button>
                </nav>
            </div>
        </div>

        <!-- Forum Activity Tab -->
        <div id="forum-activity-tab" class="tab-content active">
            <!-- Forum Filter -->
            <div class="ler-chart-card mb-6">
                <div class="filter-section">
                    <div class="filter-group">
                        <label for="forum-filter" class="filter-label">📋 Select Forum:</label>
                        <select id="forum-filter" class="filter-select">
                            <option value="all">All Forums</option>
                            <option value="loading">Loading forums...</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="forum-period" class="filter-label">📅 Date Range:</label>
                        <select id="forum-period" class="filter-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Forum KPI Cards -->
            <div class="ler-kpi-grid">
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">📝</div>
                        <h3>Total Posts</h3>
                    </div>
                    <div class="ler-kpi-value" id="total-posts">0</div>
                    <div class="ler-kpi-change positive" id="posts-change">+0%</div>
                    <p class="kpi-description">Total forum posts and replies</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">💬</div>
                        <h3>Active Forums</h3>
                    </div>
                    <div class="ler-kpi-value" id="active-forums">0</div>
                    <div class="ler-kpi-change positive" id="forums-change">+0%</div>
                    <p class="kpi-description">Forums with recent activity</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">👤</div>
                        <h3>Forum Participants</h3>
                    </div>
                    <div class="ler-kpi-value" id="forum-participants">0</div>
                    <div class="ler-kpi-change positive" id="participants-change">+0%</div>
                    <p class="kpi-description">Users participating in discussions</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">⏱️</div>
                        <h3>Avg Response Time</h3>
                    </div>
                    <div class="ler-kpi-value" id="avg-response-time">0h</div>
                    <div class="ler-kpi-change positive" id="response-time-change">+0%</div>
                    <p class="kpi-description">Average time between question and first reply</p>
                </div>
            </div>

            <!-- Forum Activity Charts -->
            <div class="ler-charts-row">
                <div class="ler-chart-card chart-full-width">
                    <div class="chart-header">
                        <h3>📊 Forum Activity Trends</h3>
                        <div class="chart-info">
                            <p>Daily posting activity and engagement patterns</p>
                        </div>
                    </div>
                    <div class="chart-container chart-bar">
                        <canvas id="forum-activity-chart"></canvas>
                    </div>
                </div>
            </div>

            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🏆 Most Active Forums</h3>
                        <div class="chart-info">
                            <p>Forums ranked by posts and engagement</p>
                        </div>
                    </div>
                    <div class="top-forums-container">
                        <div class="top-forums-list" id="top-forums">
                            <div class="forum-item loading">
                                <div class="forum-info">
                                    <h4>Loading forums...</h4>
                                    <p>Please wait</p>
                                </div>
                                <div class="forum-stats">
                                    <div class="post-count">0</div>
                                    <div class="post-label">posts</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>📈 Forum Engagement Metrics</h3>
                        <div class="chart-info">
                            <p>Response rates and discussion quality</p>
                        </div>
                    </div>
                    <div class="engagement-metrics" id="forum-engagement">
                        <div class="metric-item">
                            <div class="metric-icon">💯</div>
                            <div class="metric-content">
                                <div class="metric-label">Response Rate</div>
                                <div class="metric-value" id="response-rate">0%</div>
                                <div class="metric-description">Posts that receive replies</div>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-icon">🔥</div>
                            <div class="metric-content">
                                <div class="metric-label">Hot Topics</div>
                                <div class="metric-value" id="hot-topics">0</div>
                                <div class="metric-description">Highly active discussions</div>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-icon">⭐</div>
                            <div class="metric-content">
                                <div class="metric-label">Solved Questions</div>
                                <div class="metric-value" id="solved-questions">0</div>
                                <div class="metric-description">Questions marked as resolved</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Group Participation Tab -->
        <div id="group-participation-tab" class="tab-content">
            <!-- Group Filter -->
            <div class="ler-chart-card mb-6">
                <div class="filter-section">
                    <div class="filter-group">
                        <label for="group-filter" class="filter-label">👥 Select Group:</label>
                        <select id="group-filter" class="filter-select">
                            <option value="all">All Groups</option>
                            <option value="loading">Loading groups...</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="group-period" class="filter-label">📅 Date Range:</label>
                        <select id="group-period" class="filter-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Group KPI Cards -->
            <div class="ler-kpi-grid">
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">👥</div>
                        <h3>Active Groups</h3>
                    </div>
                    <div class="ler-kpi-value" id="active-groups">0</div>
                    <div class="ler-kpi-change positive" id="groups-change">+0%</div>
                    <p class="kpi-description">Groups with recent member activity</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">👤</div>
                        <h3>Group Members</h3>
                    </div>
                    <div class="ler-kpi-value" id="group-members">0</div>
                    <div class="ler-kpi-change positive" id="members-change">+0%</div>
                    <p class="kpi-description">Total members across all groups</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">🎯</div>
                        <h3>Group Activities</h3>
                    </div>
                    <div class="ler-kpi-value" id="group-activities">0</div>
                    <div class="ler-kpi-change positive" id="activities-change">+0%</div>
                    <p class="kpi-description">Posts, comments, and interactions</p>
                </div>
                <div class="ler-kpi-card">
                    <div class="kpi-header">
                        <div class="kpi-icon">📊</div>
                        <h3>Avg Group Size</h3>
                    </div>
                    <div class="ler-kpi-value" id="avg-group-size">0</div>
                    <div class="ler-kpi-change positive" id="group-size-change">+0%</div>
                    <p class="kpi-description">Average number of members per group</p>
                </div>
            </div>

            <!-- Group Charts -->
            <div class="ler-charts-row">
                <div class="ler-chart-card chart-full-width">
                    <div class="chart-header">
                        <h3>📈 Group Growth Trends</h3>
                        <div class="chart-info">
                            <p>New group formations and membership growth over time</p>
                        </div>
                    </div>
                    <div class="chart-container chart-bar">
                        <canvas id="group-growth-chart"></canvas>
                    </div>
                </div>
            </div>

            <div class="ler-charts-row">
                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🎯 Group Activity Distribution</h3>
                        <div class="chart-info">
                            <p>How activities are distributed across different groups</p>
                        </div>
                    </div>
                    <div class="chart-container chart-doughnut">
                        <canvas id="group-distribution-chart"></canvas>
                    </div>
                    <div class="chart-legend" id="group-distribution-legend">
                        <!-- Legend will be populated by chart -->
                    </div>
                </div>

                <div class="ler-chart-card">
                    <div class="chart-header">
                        <h3>🏆 Top Performing Groups</h3>
                        <div class="chart-info">
                            <p>Most active and engaged groups</p>
                        </div>
                    </div>
                    <div class="top-groups-container">
                        <div class="top-groups-list" id="top-groups">
                            <div class="group-item loading">
                                <div class="group-info">
                                    <h4>Loading groups...</h4>
                                    <p>Please wait</p>
                                </div>
                                <div class="group-stats">
                                    <div class="member-count">0</div>
                                    <div class="member-label">members</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Group Insights -->
            <div class="ler-charts-row">
                <div class="ler-chart-card chart-full-width">
                    <div class="chart-header">
                        <h3>💡 Group Engagement Insights</h3>
                        <div class="chart-info">
                            <p>Key metrics for understanding group health and engagement</p>
                        </div>
                    </div>
                    <div class="insights-grid">
                        <div class="insight-item">
                            <div class="insight-icon">📈</div>
                            <div class="insight-content">
                                <div class="insight-label">Most Active Day</div>
                                <div class="insight-value" id="most-active-day">Loading...</div>
                                <div class="insight-description">Day with highest group activity</div>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon">⏰</div>
                            <div class="insight-content">
                                <div class="insight-label">Peak Activity Time</div>
                                <div class="insight-value" id="peak-activity-time">Loading...</div>
                                <div class="insight-description">Hour with most group interactions</div>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon">👑</div>
                            <div class="insight-content">
                                <div class="insight-label">Engagement Rate</div>
                                <div class="insight-value" id="engagement-rate">Loading...</div>
                                <div class="insight-description">Percentage of active members</div>
                            </div>
                        </div>
                        <div class="insight-item">
                            <div class="insight-icon">🚀</div>
                            <div class="insight-content">
                                <div class="insight-label">Growth Rate</div>
                                <div class="insight-value" id="group-growth-rate">Loading...</div>
                                <div class="insight-description">Monthly membership growth</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Freshness Indicator -->
        <div id="data-freshness" class="data-freshness-indicator"></div>
        <div id="community-errors" class="dashboard-errors"></div>
    </div>
</div>

<script>
// Enhanced Community Analytics with Real Data and Advanced Filtering
document.addEventListener('DOMContentLoaded', function() {
    const CommunityPage = {
        refreshInterval: null,
        autoRefresh: true,
        refreshRate: 30000, // 30 seconds
        currentTab: 'forum-activity',
        currentForumFilter: 'all',
        currentGroupFilter: 'all',
        charts: {},

        init: function() {
            this.setupTabNavigation();
            this.loadAvailableFilters();
            this.loadCommunityData();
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
                    this.loadCommunityData();
                });
            });
        },

        setupEventListeners: function() {
            // Forum filters
            document.getElementById('forum-filter')?.addEventListener('change', (e) => {
                this.currentForumFilter = e.target.value;
                this.loadCommunityData();
            });

            document.getElementById('forum-period')?.addEventListener('change', () => {
                this.loadCommunityData();
            });

            // Group filters
            document.getElementById('group-filter')?.addEventListener('change', (e) => {
                this.currentGroupFilter = e.target.value;
                this.loadCommunityData();
            });

            document.getElementById('group-period')?.addEventListener('change', () => {
                this.loadCommunityData();
            });

            // Export functionality
            document.getElementById('export-community')?.addEventListener('click', () => {
                this.exportCommunityData();
            });
        },

        loadAvailableFilters: function() {
            // Load available forums for filter
            fetch(`${lerAdmin.restUrl}community-filters?type=forums`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.forums) {
                    this.populateForumFilter(data.data.forums);
                }
            });

            // Load available groups for filter
            fetch(`${lerAdmin.restUrl}community-filters?type=groups`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.groups) {
                    this.populateGroupFilter(data.data.groups);
                }
            });
        },

        populateForumFilter: function(forums) {
            const forumSelect = document.getElementById('forum-filter');
            if (!forumSelect) return;

            forumSelect.innerHTML = '<option value="all">All Forums</option>';
            forums.forEach(forum => {
                forumSelect.innerHTML += `<option value="${forum.id}">${forum.name}</option>`;
            });
        },

        populateGroupFilter: function(groups) {
            const groupSelect = document.getElementById('group-filter');
            if (!groupSelect) return;

            groupSelect.innerHTML = '<option value="all">All Groups</option>';
            groups.forEach(group => {
                groupSelect.innerHTML += `<option value="${group.id}">${group.name}</option>`;
            });
        },

        setupAutoRefresh: function() {
            if (this.autoRefresh) {
                this.refreshInterval = setInterval(() => {
                    this.loadCommunityData();
                }, this.refreshRate);
            }
        },

        loadCommunityData: function(showLoading = false) {
            if (showLoading) {
                this.showLoading();
            }

            const params = new URLSearchParams({
                tab: this.currentTab,
                period: this.getCurrentPeriod(),
                forum_filter: this.currentForumFilter,
                group_filter: this.currentGroupFilter
            });

            fetch(`${lerAdmin.restUrl}community-analytics-realtime?${params}`, {
                headers: { 'X-WP-Nonce': lerAdmin.nonce }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Community real-time data:', data);
                    this.updateCommunityMetrics(data.data);
                    this.updateCharts(data.data);
                    this.showDataFreshness(data.meta.last_updated, data.meta.query_time);
                } else {
                    console.error('Community API error:', data.error);
                    this.showError('Failed to load community data');
                }
            })
            .catch(error => {
                console.error('Community fetch error:', error);
                this.showError('Network error loading community data');
            })
            .finally(() => {
                this.hideLoading();
            });
        },

        getCurrentPeriod: function() {
            if (this.currentTab === 'forum-activity') {
                return document.getElementById('forum-period')?.value || '30d';
            } else {
                return document.getElementById('group-period')?.value || '30d';
            }
        },

        updateCommunityMetrics: function(data) {
            switch(this.currentTab) {
                case 'forum-activity':
                    this.updateForumMetrics(data.forum_analytics);
                    break;
                case 'group-participation':
                    this.updateGroupMetrics(data.group_analytics);
                    break;
            }
        },

        updateForumMetrics: function(forumData) {
            if (!forumData) return;

            // Update KPI cards
            document.getElementById('total-posts').textContent = forumData.total_posts?.toLocaleString() || '0';
            document.getElementById('active-forums').textContent = forumData.active_forums?.toLocaleString() || '0';
            document.getElementById('forum-participants').textContent = forumData.participants?.toLocaleString() || '0';
            document.getElementById('avg-response-time').textContent = (forumData.avg_response_time || '0') + 'h';

            // Update change indicators
            this.updateChangeIndicator('posts-change', forumData.posts_change);
            this.updateChangeIndicator('forums-change', forumData.forums_change);
            this.updateChangeIndicator('participants-change', forumData.participants_change);
            this.updateChangeIndicator('response-time-change', forumData.response_time_change);

            // Update engagement metrics
            document.getElementById('response-rate').textContent = (forumData.response_rate || 0) + '%';
            document.getElementById('hot-topics').textContent = forumData.hot_topics || '0';
            document.getElementById('solved-questions').textContent = forumData.solved_questions || '0';

            // Update top forums
            this.updateTopForums(forumData.top_forums);
        },

        updateGroupMetrics: function(groupData) {
            if (!groupData) return;

            // Update KPI cards
            document.getElementById('active-groups').textContent = groupData.active_groups?.toLocaleString() || '0';
            document.getElementById('group-members').textContent = groupData.total_members?.toLocaleString() || '0';
            document.getElementById('group-activities').textContent = groupData.total_activities?.toLocaleString() || '0';
            document.getElementById('avg-group-size').textContent = groupData.avg_group_size?.toLocaleString() || '0';

            // Update change indicators
            this.updateChangeIndicator('groups-change', groupData.groups_change);
            this.updateChangeIndicator('members-change', groupData.members_change);
            this.updateChangeIndicator('activities-change', groupData.activities_change);
            this.updateChangeIndicator('group-size-change', groupData.group_size_change);

            // Update insights
            document.getElementById('most-active-day').textContent = groupData.most_active_day || 'N/A';
            document.getElementById('peak-activity-time').textContent = groupData.peak_activity_time || 'N/A';
            document.getElementById('engagement-rate').textContent = (groupData.engagement_rate || 0) + '%';
            document.getElementById('group-growth-rate').textContent = (groupData.growth_rate || 0) + '%';

            // Update top groups
            this.updateTopGroups(groupData.top_groups);
        },

        updateChangeIndicator: function(elementId, changeValue) {
            const element = document.getElementById(elementId);
            if (!element) return;

            const value = parseFloat(changeValue) || 0;
            const formattedValue = value > 0 ? `+${value}%` : `${value}%`;
            
            element.textContent = formattedValue;
            element.className = `ler-kpi-change ${value >= 0 ? 'positive' : 'negative'}`;
        },

        updateCharts: function(data) {
            if (this.currentTab === 'forum-activity' && data.forum_analytics) {
                this.createForumActivityChart(data.forum_analytics.activity_trends);
            } else if (this.currentTab === 'group-participation' && data.group_analytics) {
                this.createGroupGrowthChart(data.group_analytics.growth_trends);
                this.createGroupDistributionChart(data.group_analytics.activity_distribution);
            }
        },

        createForumActivityChart: function(trendsData) {
            const ctx = document.getElementById('forum-activity-chart');
            if (!ctx || !trendsData) return;

            // Destroy existing chart
            if (this.charts.forumActivity) {
                this.charts.forumActivity.destroy();
            }

            this.charts.forumActivity = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: trendsData.labels || [],
                    datasets: [{
                        label: 'Posts',
                        data: trendsData.posts || [],
                        backgroundColor: '#3B82F6',
                        borderRadius: 4
                    }, {
                        label: 'Replies',
                        data: trendsData.replies || [],
                        backgroundColor: '#10B981',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        x: {
                            stacked: false
                        },
                        y: {
                            stacked: false,
                            beginAtZero: true
                        }
                    }
                }
            });
        },

        createGroupGrowthChart: function(growthData) {
            const ctx = document.getElementById('group-growth-chart');
            if (!ctx || !growthData) return;

            // Destroy existing chart
            if (this.charts.groupGrowth) {
                this.charts.groupGrowth.destroy();
            }

            this.charts.groupGrowth = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: growthData.labels || [],
                    datasets: [{
                        label: 'New Groups',
                        data: growthData.new_groups || [],
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        fill: true
                    }, {
                        label: 'New Members',
                        data: growthData.new_members || [],
                        borderColor: '#F59E0B',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        },

        createGroupDistributionChart: function(distributionData) {
            const ctx = document.getElementById('group-distribution-chart');
            if (!ctx || !distributionData) return;

            // Destroy existing chart
            if (this.charts.groupDistribution) {
                this.charts.groupDistribution.destroy();
            }

            this.charts.groupDistribution = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: distributionData.labels || [],
                    datasets: [{
                        data: distributionData.values || [],
                        backgroundColor: [
                            '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                            '#06B6D4', '#84CC16', '#F97316', '#EC4899', '#6366F1'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        },

        updateTopForums: function(forums) {
            const forumsContainer = document.getElementById('top-forums');
            if (!forumsContainer || !forums?.length) {
                if (forumsContainer) {
                    forumsContainer.innerHTML = `
                        <div class="forum-item">
                            <div class="forum-info">
                                <h4>No forum data available</h4>
                                <p>Check your forum integration</p>
                            </div>
                            <div class="forum-stats">
                                <div class="post-count">0</div>
                                <div class="post-label">posts</div>
                            </div>
                        </div>
                    `;
                }
                return;
            }

            forumsContainer.innerHTML = forums.slice(0, 5).map(forum => `
                <div class="forum-item">
                    <div class="forum-info">
                        <h4>${forum.name}</h4>
                        <p>${forum.description || 'No description'}</p>
                        <div class="forum-meta">
                            <span class="participants">${forum.participants || 0} participants</span>
                            <span class="last-activity">Last: ${forum.last_activity || 'N/A'}</span>
                        </div>
                    </div>
                    <div class="forum-stats">
                        <div class="post-count">${forum.post_count || 0}</div>
                        <div class="post-label">posts</div>
                        <div class="reply-count">${forum.reply_count || 0} replies</div>
                    </div>
                </div>
            `).join('');
        },

        updateTopGroups: function(groups) {
            const groupsContainer = document.getElementById('top-groups');
            if (!groupsContainer || !groups?.length) {
                if (groupsContainer) {
                    groupsContainer.innerHTML = `
                        <div class="group-item">
                            <div class="group-info">
                                <h4>No group data available</h4>
                                <p>Check your group integration</p>
                            </div>
                            <div class="group-stats">
                                <div class="member-count">0</div>
                                <div class="member-label">members</div>
                            </div>
                        </div>
                    `;
                }
                return;
            }

            groupsContainer.innerHTML = groups.slice(0, 5).map(group => `
                <div class="group-item">
                    <div class="group-info">
                        <h4>${group.name}</h4>
                        <p>${group.description || 'No description'}</p>
                        <div class="group-meta">
                            <span class="activities">${group.activities || 0} activities</span>
                            <span class="created">Created: ${group.created_date || 'N/A'}</span>
                        </div>
                    </div>
                    <div class="group-stats">
                        <div class="member-count">${group.member_count || 0}</div>
                        <div class="member-label">members</div>
                        <div class="activity-score">${group.activity_score || 0} score</div>
                    </div>
                </div>
            `).join('');
        },

        exportCommunityData: function() {
            const params = new URLSearchParams({
                tab: this.currentTab,
                period: this.getCurrentPeriod(),
                forum_filter: this.currentForumFilter,
                group_filter: this.currentGroupFilter,
                export: 'csv'
            });

            window.open(`${lerAdmin.restUrl}community-analytics-realtime?${params}`, '_blank');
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
            console.error('Community Error:', message);
            
            const errorContainer = document.getElementById('community-errors');
            if (errorContainer) {
                errorContainer.innerHTML = `<div class="error-message">${message}</div>`;
                setTimeout(() => {
                    errorContainer.innerHTML = '';
                }, 5000);
            }
        }
    };

    // Initialize community page
    CommunityPage.init();

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (CommunityPage.refreshInterval) {
            clearInterval(CommunityPage.refreshInterval);
        }
        // Destroy charts
        Object.values(CommunityPage.charts).forEach(chart => {
            if (chart) chart.destroy();
        });
    });

    // Make globally accessible
    window.CommunityPage = CommunityPage;
});
</script>
