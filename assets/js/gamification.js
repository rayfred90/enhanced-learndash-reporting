/**
 * Gamification Analytics JavaScript
 * Real-time data integration for badges, points, and leaderboards
 */

document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('.ler-content')) return;

    // Initialize gamification functionality
    initializeGamificationPage();
});

function initializeGamificationPage() {
    // Global variables
    let currentTab = 'badges-earned';
    let currentPeriod = '30d';
    let charts = {};
    let refreshInterval;
    let leaderboardSettings = {
        page: 1,
        perPage: 20,
        sort: 'total_score',
        search: '',
        period: 'monthly'
    };

    // Initialize the page
    setupTabNavigation();
    setupControls();
    loadInitialData();
    startDataRefresh();
    setupExportFunctionality();

    function setupTabNavigation() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const tabId = this.dataset.tab;
                
                // Update active states
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                this.classList.add('active');
                document.getElementById(tabId + '-tab').classList.add('active');
                
                // Update current tab and load data
                currentTab = tabId;
                loadTabData(tabId);
            });
        });
    }

    function setupControls() {
        // Period controls for badges and points
        const periodSelects = document.querySelectorAll('[id$="-period"]');
        periodSelects.forEach(select => {
            select.addEventListener('change', function() {
                currentPeriod = this.value;
                loadTabData(currentTab);
            });
        });

        // Leaderboard controls
        const leaderboardType = document.getElementById('leaderboard-type');
        const leaderboardPeriod = document.getElementById('leaderboard-period');
        const leaderboardSearch = document.getElementById('leaderboard-search');

        if (leaderboardType) {
            leaderboardType.addEventListener('change', function() {
                leaderboardSettings.sort = this.value;
                loadLeaderboardData();
            });
        }

        if (leaderboardPeriod) {
            leaderboardPeriod.addEventListener('change', function() {
                leaderboardSettings.period = this.value;
                loadLeaderboardData();
            });
        }

        if (leaderboardSearch) {
            let searchTimeout;
            leaderboardSearch.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    leaderboardSettings.search = this.value;
                    leaderboardSettings.page = 1;
                    loadLeaderboardData();
                }, 300);
            });
        }

        // Sortable table headers
        setupSortableHeaders();
    }

    function setupSortableHeaders() {
        const sortableHeaders = document.querySelectorAll('.sortable');
        sortableHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const sortField = this.dataset.sort;
                leaderboardSettings.sort = sortField;
                loadLeaderboardData();
                
                // Update sort indicators
                sortableHeaders.forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));
                this.classList.add('sorted-desc'); // Default to descending for scores
            });
        });
    }

    function loadInitialData() {
        showDataLoader();
        loadTabData('badges-earned');
    }

    function loadTabData(tab) {
        let apiTab = tab.replace(/-tab/g, '').replace(/-earned/g, '').replace(/-accumulated/g, '');
        if (tab === 'badges-earned') apiTab = 'badges';
        if (tab === 'points-accumulated') apiTab = 'points';
        
        // Validate required variables
        if (!lerAdmin || !lerAdmin.restUrl || !lerAdmin.nonce) {
            console.error('Missing required admin variables');
            showError('Configuration error. Please refresh the page.');
            return;
        }
        
        // Construct URL with proper encoding
        const baseUrl = lerAdmin.restUrl.endsWith('/') ? lerAdmin.restUrl : lerAdmin.restUrl + '/';
        const url = `${baseUrl}gamification-analytics-realtime?tab=${encodeURIComponent(apiTab)}&period=${encodeURIComponent(currentPeriod)}`;
        
        console.log('Loading tab data for:', tab, 'API tab:', apiTab, 'URL:', url);
        
        fetch(url, {
            method: 'GET',
            headers: {
                'X-WP-Nonce': lerAdmin.nonce,
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status, 'OK:', response.ok);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            
            if (data.error) {
                showError('Error loading data: ' + data.error);
                return;
            }
            
            if (apiTab === 'badges') {
                updateBadgesTab(data);
            } else if (apiTab === 'points') {
                updatePointsTab(data);
            } else if (apiTab === 'leaderboard') {
                updateLeaderboardTab(data);
            }
            
            hideDataLoader();
            updateDataFreshness();
        })
        .catch(error => {
            console.error('Fetch error:', error);
            
            // Provide more specific error messages
            let errorMessage = 'Failed to load data. ';
            if (error.name === 'TypeError' && error.message.includes('Failed to fetch')) {
                errorMessage += 'Please check your internet connection and try again.';
            } else if (error.message.includes('HTTP error')) {
                errorMessage += `Server error: ${error.message}`;
            } else {
                errorMessage += 'Please refresh the page and try again.';
            }
            
            showError(errorMessage);
            hideDataLoader();
        });
    }

    function updateBadgesTab(data) {
        // Update KPI cards
        updateElement('total-badges', formatNumber(data.total_badges));
        updateElement('badge-recipients', formatNumber(data.badge_recipients));
        updateElement('popular-badge', data.popular_badge);
        updateElement('popular-badge-count', formatNumber(data.popular_badge_count));
        updateElement('badge-completion-rate', data.badge_completion_rate + '%');
        
        // Update changes
        updateChange('badges-change', data.badges_change);
        updateChange('recipients-change', data.recipients_change);
        updateChange('completion-rate-change', data.completion_rate_change);

        // Update charts
        updateBadgeTrendsChart(data.badge_trends);
        updateBadgeDistributionChart(data.distribution_data);

        // Update badges grid
        updateBadgesGrid(data.all_badges);

        // Update learners table
        updateLearnersTable('badge-learners', data.badge_learners, 'badge_count', 'Badges');
    }

    function updatePointsTab(data) {
        // Update KPI cards
        updateElement('total-points', formatNumber(data.total_points));
        updateElement('point-earners', formatNumber(data.point_earners));
        updateElement('avg-points-per-user', formatNumber(data.avg_points_per_user));
        updateElement('points-per-activity', formatNumber(data.points_per_activity));
        
        // Update changes
        updateChange('points-change', data.points_change);
        updateChange('earners-change', data.earners_change);
        updateChange('avg-points-change', data.avg_points_change);
        updateChange('activity-points-change', data.activity_points_change);

        // Update charts
        updatePointsAccumulationChart(data.points_accumulation);
        updatePointsByActivityChart(data.points_by_activity);

        // Update learners table
        updateLearnersTable('points-learners', data.points_learners, 'total_points', 'Points');
    }

    function updateLeaderboardTab(data) {
        // Update engagement levels
        updateElement('high-engagement', formatNumber(data.high_engagement));
        updateElement('medium-engagement', formatNumber(data.medium_engagement));
        updateElement('low-engagement', formatNumber(data.low_engagement));

        // Update achievement distribution chart
        updateAchievementDistributionChart(data.achievement_distribution);

        // Update main leaderboard
        updateMainLeaderboard(data.leaderboard);
    }

    function updateBadgeTrendsChart(trendsData) {
        const ctx = document.getElementById('badge-trends-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.badgeTrends) {
            charts.badgeTrends.destroy();
        }

        const labels = trendsData.map(item => formatDate(item.date));
        const data = trendsData.map(item => item.badges_earned);

        charts.badgeTrends = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Badges Earned',
                    data: data,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Badges Earned'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function updateBadgeDistributionChart(distributionData) {
        const ctx = document.getElementById('badge-distribution-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.badgeDistribution) {
            charts.badgeDistribution.destroy();
        }

        const labels = distributionData.map(item => item.label);
        const data = distributionData.map(item => item.value);
        const colors = generateColors(data.length);

        charts.badgeDistribution = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            padding: 15
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    function updatePointsAccumulationChart(accumulationData) {
        const ctx = document.getElementById('points-accumulation-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.pointsAccumulation) {
            charts.pointsAccumulation.destroy();
        }

        const labels = accumulationData.map(item => formatDate(item.date));
        const data = accumulationData.map(item => item.points_earned);

        charts.pointsAccumulation = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Points Earned',
                    data: data,
                    borderColor: '#f6ad55',
                    backgroundColor: 'rgba(246, 173, 85, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Points Earned'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function updatePointsByActivityChart(activityData) {
        const ctx = document.getElementById('points-by-activity-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.pointsByActivity) {
            charts.pointsByActivity.destroy();
        }

        const labels = activityData.map(item => item.activity_type);
        const data = activityData.map(item => item.total_points);

        charts.pointsByActivity = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Points',
                    data: data,
                    backgroundColor: [
                        '#667eea',
                        '#f093fb',
                        '#4facfe',
                        '#43e97b',
                        '#f093fb'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        display: true
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Total Points'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function updateAchievementDistributionChart(distributionData) {
        const ctx = document.getElementById('achievement-distribution-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.achievementDistribution) {
            charts.achievementDistribution.destroy();
        }

        const labels = distributionData.map(item => item.achievement_level);
        const data = distributionData.map(item => item.user_count);

        charts.achievementDistribution = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Users',
                    data: data,
                    backgroundColor: [
                        '#48bb78',
                        '#ed8936',
                        '#4299e1',
                        '#e53e3e'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        display: true
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Number of Users'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function updateBadgesGrid(badges) {
        const grid = document.getElementById('all-badges-grid');
        if (!grid) return;

        grid.innerHTML = badges.map(badge => `
            <div class="badge-item">
                <div class="badge-icon">🏆</div>
                <div class="badge-details">
                    <h4>${escapeHtml(badge.title)}</h4>
                    <p>${escapeHtml(badge.description || 'Badge description')}</p>
                </div>
                <div class="badge-stats">
                    <div class="earned-count">${formatNumber(badge.earned_count)}</div>
                    <div class="earned-label">earned</div>
                </div>
            </div>
        `).join('');
    }

    function updateLearnersTable(tableId, learners, scoreField, scoreLabel) {
        const tbody = document.getElementById(tableId + '-tbody');
        if (!tbody) return;

        if (learners.length === 0) {
            tbody.innerHTML = `<tr><td colspan="3" class="loading-row">No data available</td></tr>`;
            return;
        }

        tbody.innerHTML = learners.map((learner, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeHtml(learner.display_name)}</td>
                <td>${formatNumber(learner[scoreField])}</td>
            </tr>
        `).join('');

        // Add pagination if needed
        setupTablePagination(tableId, learners.length);
    }

    function updateMainLeaderboard(leaderboard) {
        const tbody = document.getElementById('leaderboard-tbody');
        if (!tbody) return;

        if (leaderboard.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="loading-row">No leaderboard data available</td></tr>`;
            return;
        }

        tbody.innerHTML = leaderboard.map((user, index) => `
            <tr>
                <td class="rank-col">#${index + 1}</td>
                <td class="learner-col">${escapeHtml(user.display_name)}</td>
                <td class="badges-col">${formatNumber(user.badge_count)}</td>
                <td class="points-col">${formatNumber(user.point_total)}</td>
                <td class="score-col">${formatNumber(user.total_score)}</td>
            </tr>
        `).join('');

        // Setup pagination for leaderboard
        setupLeaderboardPagination(leaderboard.length);
    }

    function setupTablePagination(tableId, totalItems) {
        const paginationContainer = document.getElementById(tableId + '-pagination');
        if (!paginationContainer) return;

        const totalPages = Math.ceil(totalItems / 10);
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        // Simple pagination for now
        paginationContainer.innerHTML = `
            <div class="pagination-info">
                Showing 1-${Math.min(10, totalItems)} of ${totalItems}
            </div>
            <div class="pagination-controls">
                <button class="pagination-btn" disabled>Previous</button>
                <button class="pagination-btn active">1</button>
                <button class="pagination-btn" ${totalPages > 1 ? '' : 'disabled'}>Next</button>
            </div>
        `;
    }

    function setupLeaderboardPagination(totalItems) {
        const paginationContainer = document.getElementById('leaderboard-pagination');
        if (!paginationContainer) return;

        const totalPages = Math.ceil(totalItems / leaderboardSettings.perPage);
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        paginationContainer.innerHTML = `
            <div class="pagination-info">
                Page ${leaderboardSettings.page} of ${totalPages}
            </div>
            <div class="pagination-controls">
                <button class="pagination-btn" ${leaderboardSettings.page === 1 ? 'disabled' : ''}>Previous</button>
                <span class="pagination-pages">
                    ${generatePageButtons(leaderboardSettings.page, totalPages)}
                </span>
                <button class="pagination-btn" ${leaderboardSettings.page === totalPages ? 'disabled' : ''}>Next</button>
            </div>
        `;
    }

    function loadLeaderboardData() {
        if (currentTab !== 'leaderboard') return;
        loadTabData('leaderboard');
    }

    function startDataRefresh() {
        // Refresh data every 30 seconds
        refreshInterval = setInterval(() => {
            if (document.visibilityState === 'visible') {
                loadTabData(currentTab);
            }
        }, 30000);
    }

    function setupExportFunctionality() {
        const exportBtn = document.getElementById('export-gamification');
        if (exportBtn) {
            exportBtn.addEventListener('click', function() {
                exportGamificationData();
            });
        }
    }

    function exportGamificationData() {
        // Implementation for data export
        showNotification('Export functionality coming soon!', 'info');
    }

    // Utility functions
    function updateElement(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value;
        }
    }

    function updateChange(id, value) {
        const element = document.getElementById(id);
        if (element) {
            const isPositive = value >= 0;
            element.textContent = (isPositive ? '+' : '') + value + '%';
            element.className = `ler-kpi-change ${isPositive ? 'positive' : 'negative'}`;
        }
    }

    function formatNumber(num) {
        if (num === null || num === undefined) return '0';
        return new Intl.NumberFormat().format(num);
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
    }

    function generateColors(count) {
        const colors = [
            '#667eea', '#764ba2', '#f093fb', '#f5576c',
            '#4facfe', '#00f2fe', '#43e97b', '#38f9d7',
            '#ffecd2', '#fcb69f', '#a8edea', '#fed6e3'
        ];
        return colors.slice(0, count);
    }

    function generatePageButtons(currentPage, totalPages) {
        let buttons = '';
        const maxVisible = 5;
        let start = Math.max(1, currentPage - 2);
        let end = Math.min(totalPages, start + maxVisible - 1);

        if (end - start < maxVisible - 1) {
            start = Math.max(1, end - maxVisible + 1);
        }

        for (let i = start; i <= end; i++) {
            buttons += `<button class="pagination-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }

        return buttons;
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text ? text.replace(/[&<>"']/g, m => map[m]) : '';
    }

    function showDataLoader() {
        // Implementation for showing loading state
    }

    function hideDataLoader() {
        // Implementation for hiding loading state
    }

    function updateDataFreshness() {
        const indicator = document.getElementById('data-freshness');
        if (indicator) {
            const now = new Date();
            indicator.innerHTML = `📊 Data refreshed at ${now.toLocaleTimeString()}`;
            indicator.style.opacity = '1';
            setTimeout(() => {
                if (indicator) indicator.style.opacity = '0.7';
            }, 2000);
        }
    }

    function showError(message) {
        const errorContainer = document.getElementById('gamification-errors');
        if (errorContainer) {
            errorContainer.innerHTML = `
                <div class="error-message">
                    <span class="error-icon">⚠️</span>
                    <span class="error-text">${escapeHtml(message)}</span>
                    <button class="error-close" onclick="this.parentElement.style.display='none'">×</button>
                </div>
            `;
            errorContainer.style.display = 'block';
        }
    }

    function showNotification(message, type = 'info') {
        // Simple notification implementation
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <span>${escapeHtml(message)}</span>
            <button onclick="this.parentElement.remove()">×</button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
        
        // Destroy all charts
        Object.values(charts).forEach(chart => {
            if (chart && typeof chart.destroy === 'function') {
                chart.destroy();
            }
        });
    });
}
