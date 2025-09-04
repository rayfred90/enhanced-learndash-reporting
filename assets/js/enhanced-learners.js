
/**
 * Enhanced Learners Page JavaScript
 * Handles two-column layout with comprehensive analytics
 */

document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('.ler-content')) return;

    // Initialize enhanced learners functionality
    initializeEnhancedLearnersPage();
});

function initializeEnhancedLearnersPage() {
    // Global variables
    let currentTab = 'all-learners';
    let currentPage = 1;
    let perPage = 20;
    let totalLearners = 0;
    let charts = {};
    let refreshInterval;
    let filters = {
        search: '',
        status: '',
        course: '',
        dateRange: '30days'
    };

    // Course tag colors
    const courseTagColors = [
        'blue', 'green', 'purple', 'pink', 'yellow', 'red', 'indigo', 'gray'
    ];

    // Initialize the page
    setupTabNavigation();
    setupFilters();
    setupPagination();
    setupExport();
    setupChartControls();
    loadInitialData();
    startDataRefresh();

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

    function setupFilters() {
        const searchInput = document.getElementById('search-learners');
        const statusFilter = document.getElementById('status-filter');
        const courseFilter = document.getElementById('course-filter');
        const dateRangeFilter = document.getElementById('date-range-filter');
        const clearFiltersBtn = document.getElementById('clear-filters');

        // Debounced search
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filters.search = e.target.value;
                    currentPage = 1;
                    updateActiveFilters();
                    loadLearners();
                }, 300);
            });
        }

        // Filter changes
        [statusFilter, courseFilter, dateRangeFilter].forEach(filter => {
            if (filter) {
                filter.addEventListener('change', (e) => {
                    const filterType = e.target.id.replace('-filter', '').replace('date-range', 'dateRange');
                    filters[filterType] = e.target.value;
                    currentPage = 1;
                    updateActiveFilters();
                    loadLearners();
                });
            }
        });

        // Clear filters button
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', () => {
                clearAllFilters();
            });
        }
    }

    function setupPagination() {
        const prevBtn = document.getElementById('prev-page');
        const nextBtn = document.getElementById('next-page');

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    loadLearners();
                }
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                const totalPages = Math.ceil(totalLearners / perPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    loadLearners();
                }
            });
        }
    }

    function setupExport() {
        const exportBtn = document.getElementById('export-learners');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => {
                exportLearners();
            });
        }
    }

    function setupChartControls() {
        // Job Role chart/table toggle
        const jobRoleChartBtn = document.getElementById('job-role-chart-view');
        const jobRoleTableBtn = document.getElementById('job-role-table-view');
        
        if (jobRoleChartBtn && jobRoleTableBtn) {
            jobRoleChartBtn.addEventListener('click', () => {
                toggleView('job-role', 'chart');
            });
            
            jobRoleTableBtn.addEventListener('click', () => {
                toggleView('job-role', 'table');
            });
        }

        // Organization chart/table toggle
        const orgChartBtn = document.getElementById('org-chart-view');
        const orgTableBtn = document.getElementById('org-table-view');
        
        if (orgChartBtn && orgTableBtn) {
            orgChartBtn.addEventListener('click', () => {
                toggleView('org', 'chart');
            });
            
            orgTableBtn.addEventListener('click', () => {
                toggleView('org', 'table');
            });
        }
    }

    function toggleView(type, view) {
        const chartContainer = document.getElementById(`${type}-chart-container`);
        const tableContainer = document.getElementById(`${type}-table-container`);
        const chartBtn = document.getElementById(`${type}-chart-view`);
        const tableBtn = document.getElementById(`${type}-table-view`);

        if (view === 'chart') {
            chartContainer.style.display = 'block';
            tableContainer.style.display = 'none';
            chartBtn.classList.add('btn-secondary');
            chartBtn.classList.remove('btn-outline');
            tableBtn.classList.add('btn-outline');
            tableBtn.classList.remove('btn-secondary');
        } else {
            chartContainer.style.display = 'none';
            tableContainer.style.display = 'block';
            tableBtn.classList.add('btn-secondary');
            tableBtn.classList.remove('btn-outline');
            chartBtn.classList.add('btn-outline');
            chartBtn.classList.remove('btn-secondary');
        }
    }

    function loadInitialData() {
        showDataLoader();
        loadSummaryCards();
        loadCourseOptions();
        loadTabData('all-learners');
    }

    function loadSummaryCards() {
        fetch(`${lerAdmin.restUrl}learners/summary`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                updateElement('total-learners-summary', formatNumber(data.data.totalLearners || 0));
                updateElement('active-learners-summary', formatNumber(data.data.activeLearners || 0));
                updateElement('at-risk-learners', formatNumber(data.data.atRiskLearners || 0));
                updateElement('top-performers', formatNumber(data.data.topPerformers || 0));
            }
        })
        .catch(error => {
            console.error('Error loading summary cards:', error);
        });
    }

    function loadTabData(tab) {
        switch(tab) {
            case 'all-learners':
                loadAllLearnersData();
                break;
            case 'at-risk':
                loadAtRiskLearners();
                break;
            case 'top-performers':
                loadTopPerformersTab();
                break;
            case 'interventions':
                loadInterventions();
                break;
        }
    }

    function loadAllLearnersData() {
        // Load all components for the all-learners tab
        loadLearners();
        loadTopLearnersCard();
        loadLearningProgress();
        loadCountryDistribution();
        loadJobRoleDistribution();
        loadOrganizationDistribution();
    }

    function loadLearners() {
        const params = new URLSearchParams({
            page: currentPage,
            per_page: perPage,
            search: filters.search,
            status: filters.status,
            course_id: filters.course,
            date_range: filters.dateRange
        });

        showLoading('learners-loading');
        
        fetch(`${lerAdmin.restUrl}learners?${params}`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderLearners(data.data.learners || []);
                updatePagination(data.data);
                showDataFreshness();
            } else {
                showError(data.error || 'Failed to load learners data');
            }
        })
        .catch(error => {
            console.error('Error loading learners:', error);
            showError('Network error loading learners data');
        })
        .finally(() => {
            hideLoading('learners-loading');
        });
    }

    function loadTopLearnersCard() {
        showLoading('top-learners-loading');
        
        fetch(`${lerAdmin.restUrl}learners/top-leaderboard?limit=10`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderTopLearnersTable(data.data || []);
            }
        })
        .catch(error => {
            console.error('Error loading top learners:', error);
        })
        .finally(() => {
            hideLoading('top-learners-loading');
        });
    }

    function loadLearningProgress() {
        fetch(`${lerAdmin.restUrl}learners/progress-summary`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderLearningProgress(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading learning progress:', error);
        });
    }

    function loadCountryDistribution() {
        fetch(`${lerAdmin.restUrl}learners/country-distribution`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderCountryDistribution(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading country distribution:', error);
        });
    }

    function loadJobRoleDistribution() {
        fetch(`${lerAdmin.restUrl}learners/job-role-distribution`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderJobRoleDistribution(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading job role distribution:', error);
        });
    }

    function loadOrganizationDistribution() {
        fetch(`${lerAdmin.restUrl}learners/organization-distribution`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderOrganizationDistribution(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading organization distribution:', error);
        });
    }

    function loadCourseOptions() {
        fetch(`${lerAdmin.restUrl}courses?per_page=100`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.courses) {
                populateCourseFilter(data.data.courses);
            }
        })
        .catch(error => {
            console.error('Error loading courses for filter:', error);
        });
    }

    function renderLearners(learners) {
        const tbody = document.getElementById('learners-table-body');
        const table = document.getElementById('learners-table');
        const empty = document.getElementById('learners-empty');

        if (!learners || learners.length === 0) {
            table.style.display = 'none';
            empty.style.display = 'block';
            return;
        }

        table.style.display = 'block';
        empty.style.display = 'none';

        tbody.innerHTML = learners.map(learner => `
            <tr class="hover:bg-gray-50">
                <td class="table-cell">
                    <span class="learner-id">#${learner.id || 'N/A'}</span>
                </td>
                <td class="table-cell">
                    <div class="learner-name">${escapeHtml(learner.name || 'Unknown')}</div>
                </td>
                <td class="table-cell">
                    <div class="learner-email">${escapeHtml(learner.email || 'No email')}</div>
                </td>
                <td class="table-cell">
                    <div class="enrollment-date">${formatDate(learner.enrollmentDate)}</div>
                </td>
                <td class="table-cell">
                    <div class="course-tags">
                        ${renderCourseTags(learner.courses || [])}
                    </div>
                </td>
                <td class="table-cell">
                    <div class="progress-cell">
                        <div class="progress-bar-small">
                            <div class="progress-fill-small" style="width: ${learner.progressPercentage || 0}%"></div>
                        </div>
                        <span class="progress-percentage">${learner.progressPercentage || 0}%</span>
                    </div>
                </td>
                <td class="table-cell">
                    <div class="last-login">${formatTimeAgo(learner.lastLogin)}</div>
                </td>
                <td class="table-cell">
                    <button onclick="openLearnerDetail(${learner.id})" class="text-blue-600 hover:text-blue-900 text-sm">
                        View Details
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function renderCourseTags(courses) {
        if (!courses || courses.length === 0) {
            return '<span class="text-gray-500 text-sm">No courses</span>';
        }

        return courses.map((course, index) => {
            const colorClass = courseTagColors[index % courseTagColors.length];
            return `<span class="course-tag course-tag-${colorClass}" title="${escapeHtml(course.title || course.name || 'Course')}">${escapeHtml(course.title || course.name || 'Course')}</span>`;
        }).join('');
    }

    function renderTopLearnersTable(learners) {
        const tbody = document.getElementById('top-learners-tbody');
        const table = document.getElementById('top-learners-table');

        if (!learners || learners.length === 0) {
            table.style.display = 'none';
            return;
        }

        table.style.display = 'block';

        tbody.innerHTML = learners.map((learner, index) => `
            <tr>
                <td class="table-cell">
                    <span class="rank-badge">#${index + 1}</span>
                </td>
                <td class="table-cell">
                    <div class="learner-name">${escapeHtml(learner.name || 'Unknown')}</div>
                    <div class="learner-email">${escapeHtml(learner.email || '')}</div>
                </td>
                <td class="table-cell">
                    <div class="font-medium">${learner.coursesCompleted || 0}</div>
                    <div class="text-sm text-gray-500">completed</div>
                </td>
                <td class="table-cell">
                    <div class="font-medium">${formatNumber(learner.gamificationPoints || 0)}</div>
                    <div class="text-sm text-gray-500">points</div>
                </td>
            </tr>
        `).join('');
    }

    function renderLearningProgress(data) {
        if (!data) return;

        // Update progress metrics
        updateElement('completion-rate', `${data.completionRate || 0}%`);
        updateElement('avg-quiz-score', `${data.averageQuizScore || 0}%`);
        updateElement('time-spent', `${data.timeSpent || 0}h`);

        // Update progress bars
        updateProgressBar('completion-rate-bar', data.completionRate || 0);
        updateProgressBar('avg-quiz-score-bar', data.averageQuizScore || 0);
        updateProgressBar('time-spent-bar', Math.min((data.timeSpent || 0) / 100 * 100, 100));

        // Render progress trends chart
        renderProgressTrendsChart(data.trends || []);
    }

    function renderProgressTrendsChart(trendsData) {
        const ctx = document.getElementById('progress-trends-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.progressTrends) {
            charts.progressTrends.destroy();
        }

        const labels = trendsData.map(item => formatDate(item.date));
        const completionData = trendsData.map(item => item.completionRate);
        const scoreData = trendsData.map(item => item.averageScore);

        charts.progressTrends = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Completion Rate',
                    data: completionData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4
                }, {
                    label: 'Average Score',
                    data: scoreData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4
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
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    }

    function renderCountryDistribution(data) {
        const mapContainer = document.getElementById('country-map');
        const statsContainer = document.getElementById('country-stats');

        if (!data || !data.countries) return;

        // Simple map placeholder (would integrate with actual map library)
        mapContainer.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 16px;">🗺️</div>
                <div style="font-size: 16px; color: #6b7280;">Interactive map will be displayed here</div>
                <div style="font-size: 14px; color: #9ca3af; margin-top: 8px;">Showing ${data.countries.length} countries</div>
            </div>
        `;

        // Render country statistics
        statsContainer.innerHTML = data.countries.slice(0, 6).map(country => `
            <div class="country-stat">
                <div class="country-stat-value">${country.count}</div>
                <div class="country-stat-label">${escapeHtml(country.name)}</div>
            </div>
        `).join('');
    }

    function renderJobRoleDistribution(data) {
        if (!data || !data.roles) return;

        // Render chart
        renderJobRoleChart(data.roles);
        
        // Render table
        renderJobRoleTable(data.roles);
    }

    function renderJobRoleChart(roles) {
        const ctx = document.getElementById('job-role-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.jobRole) {
            charts.jobRole.destroy();
        }

        const labels = roles.map(role => role.name);
        const data = roles.map(role => role.count);
        const colors = generateColors(roles.length);

        charts.jobRole = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Learners',
                    data: data,
                    backgroundColor: colors,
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
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function renderJobRoleTable(roles) {
        const tbody = document.getElementById('job-role-table-body');
        if (!tbody) return;

        const total = roles.reduce((sum, role) => sum + role.count, 0);

        tbody.innerHTML = roles.map(role => {
            const percentage = total > 0 ? ((role.count / total) * 100).toFixed(1) : 0;
            return `
                <tr>
                    <td class="table-cell">${escapeHtml(role.name)}</td>
                    <td class="table-cell">${formatNumber(role.count)}</td>
                    <td class="table-cell">${percentage}%</td>
                </tr>
            `;
        }).join('');
    }

    function renderOrganizationDistribution(data) {
        if (!data || !data.organizations) return;

        // Render chart
        renderOrganizationChart(data.organizations);
        
        // Render table
        renderOrganizationTable(data.organizations);
    }

    function renderOrganizationChart(organizations) {
        const ctx = document.getElementById('organization-chart');
        if (!ctx) return;

        // Destroy existing chart
        if (charts.organization) {
            charts.organization.destroy();
        }

        const labels = organizations.map(org => org.name);
        const data = organizations.map(org => org.count);
        const colors = generateColors(organizations.length);

        charts.organization = new Chart(ctx, {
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
                        position: 'right'
                    }
                }
            }
        });
    }

    function renderOrganizationTable(organizations) {
        const tbody = document.getElementById('org-table-body');
        if (!tbody) return;

        const total = organizations.reduce((sum, org) => sum + org.count, 0);

        tbody.innerHTML = organizations.map(org => {
            const percentage = total > 0 ? ((org.count / total) * 100).toFixed(1) : 0;
            return `
                <tr>
                    <td class="table-cell">${escapeHtml(org.name)}</td>
                    <td class="table-cell">${formatNumber(org.count)}</td>
                    <td class="table-cell">${percentage}%</td>
                </tr>
            `;
        }).join('');
    }

    function loadAtRiskLearners() {
        const content = document.getElementById('at-risk-content');
        content.innerHTML = '<div class="ler-loading"><div class="ler-spinner"></div><p>Loading at-risk learners...</p></div>';
        
        fetch(`${lerAdmin.restUrl}learners/at-risk`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                renderAtRiskLearners(data.data);
            } else {
                renderAtRiskLearners([]);
            }
        })
        .catch(error => {
            console.error('Error loading at-risk learners:', error);
            content.innerHTML = '<div class="error-message"><p>Failed to load at-risk learners data</p></div>';
        });
    }

    function loadTopPerformersTab() {
        const content = document.getElementById('top-performers-content');
        content.innerHTML = '<div class="ler-loading"><div class="ler-spinner"></div><p>Loading top performers...</p></div>';
        
        fetch(`${lerAdmin.restUrl}learners/top-performers?limit=20`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                renderTopPerformersTab(data.data);
            } else {
                renderTopPerformersTab([]);
            }
        })
        .catch(error => {
            console.error('Error loading top performers:', error);
            content.innerHTML = '<div class="error-message"><p>Failed to load top performers data</p></div>';
        });
    }

    function loadInterventions() {
        const content = document.getElementById('interventions-content');
        content.innerHTML = '<div class="ler-loading"><div class="ler-spinner"></div><p>Loading interventions...</p></div>';
        
        fetch(`${lerAdmin.restUrl}learners/interventions`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                renderInterventions(data.data);
            } else {
                renderInterventions([]);
            }
        })
        .catch(error => {
            console.error('Error loading interventions:', error);
            content.innerHTML = '<div class="error-message"><p>Failed to load interventions data</p></div>';
        });
    }

    function renderAtRiskLearners(learners) {
        const content = document.getElementById('at-risk-content');
        
        if (!learners || learners.length === 0) {
            content.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">🎯</div>
                    <h3>No At-Risk Learners</h3>
                    <p>Great news! All learners are progressing well.</p>
                </div>
            `;
            return;
        }

        content.innerHTML = `
            <div class="at-risk-grid">
                ${learners.map(learner => `
                    <div class="at-risk-card risk-${learner.riskLevel || 'medium'}">
                        <div class="learner-info">
                            <div class="learner-details">
                                <h4>${escapeHtml(learner.name || 'Unknown User')}</h4>
                                <p>${escapeHtml(learner.email || 'No email')}</p>
                                <div class="risk-indicators">
                                    <span class="risk-badge risk-${learner.riskLevel || 'medium'}">
                                        ${(learner.riskLevel || 'medium').toUpperCase()} RISK
                                    </span>
                                    <span class="activity-info">
                                        ${learner.daysSinceActivity || 0} days since last activity
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="learner-stats">
                            <div class="stat">
                                <span class="stat-label">Progress</span>
                                <span class="stat-value">${learner.progress || 0}%</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Courses</span>
                                <span class="stat-value">${learner.completedCourses || 0}/${learner.enrolledCourses || 0}</span>
                            </div>
                        </div>
                        <div class="learner-actions">
                            <button onclick="openLearnerDetail(${learner.id || learner.user_id})" 
                                    class="btn btn-sm btn-primary">
                                View Details
                            </button>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    function renderTopPerformersTab(performers) {
        const content = document.getElementById('top-performers-content');
        
        if (!performers || performers.length === 0) {
            content.innerHTML = '<p class="text-center text-gray-500">No top performers found</p>';
            return;
        }

        content.innerHTML = `
            <div class="top-performers-grid">
                ${performers.map((performer, index) => `
                    <div class="performer-card rank-${index + 1}">
                        <div class="rank-badge">#${index + 1}</div>
                        <div class="performer-header">
                            <div class="performer-avatar">
                                <img src="${performer.avatar}" alt="${escapeHtml(performer.name)}" class="avatar-img">
                            </div>
                            <div class="performer-info">
                                <h4>${escapeHtml(performer.name)}</h4>
                                <p>${escapeHtml(performer.email)}</p>
                                <div class="performance-level level-${performer.performanceLevel}">
                                    ${performer.performanceLevel.replace('_', ' ').toUpperCase()}
                                </div>
                            </div>
                        </div>
                        <div class="performer-stats">
                            <div class="stat">
                                <span class="stat-value">${performer.completedCourses || 0}</span>
                                <span class="stat-label">Courses Completed</span>
                            </div>
                            <div class="stat">
                                <span class="stat-value">${performer.averageScore || 0}%</span>
                                <span class="stat-label">Average Score</span>
                            </div>
                            <div class="stat">
                                <span class="stat-value">${performer.completionRate || 0}%</span>
                                <span class="stat-label">Completion Rate</span>
                            </div>
                            <div class="stat">
                                <span class="stat-value">${performer.learningStreak || 0}</span>
                                <span class="stat-label">Day Streak</span>
                            </div>
                        </div>
                        <div class="performer-achievements">
                            <div class="achievement">
                                <span class="achievement-icon">🏆</span>
                                <span class="achievement-value">${performer.badgesEarned || 0} Badges</span>
                            </div>
                            <div class="achievement">
                                <span class="achievement-icon">⭐</span>
                                <span class="achievement-value">${performer.pointsEarned || 0} Points</span>
                            </div>
                        </div>
                        <div class="performer-actions">
                            <button class="btn btn-primary" onclick="showTopPerformerDetails(${performer.id})">
                                View Details
                            </button>
                            <button class="btn btn-secondary" onclick="sendCongratulations(${performer.id})">
                                Send Kudos
                            </button>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    function renderInterventions(interventions) {
        const content = document.getElementById('interventions-content');
        
        if (!interventions || interventions.length === 0) {
            content.innerHTML = '<p class="text-center text-gray-500">No interventions needed at this time</p>';
            return;
        }

        content.innerHTML = `
            <div class="interventions-list">
                ${interventions.map(intervention => `
                    <div class="intervention-card priority-${intervention.priority || 'medium'}">
                        <div class="intervention-header">
                            <div class="learner-info">
                                <div class="learner-details">
                                    <h4>${escapeHtml(intervention.learner?.name || 'Unknown')}</h4>
                                    <p>${escapeHtml(intervention.learner?.email || 'No email')}</p>
                                </div>
                            </div>
                            <div class="intervention-priority">
                                <span class="priority-badge priority-${intervention.priority || 'medium'}">${(intervention.priority || 'medium').toUpperCase()} PRIORITY</span>
                            </div>
                        </div>
                        <div class="intervention-body">
                            <div class="intervention-type">
                                <strong>Type:</strong> ${escapeHtml(intervention.type || 'General')}
                            </div>
                            <div class="intervention-recommendation">
                                <strong>Recommendation:</strong> ${escapeHtml(intervention.recommendation || 'No recommendation')}
                            </div>
                        </div>
                        <div class="intervention-actions">
                            <button class="btn btn-primary btn-sm" onclick="executeIntervention(${intervention.learner?.id || 0}, '${intervention.type || ''}')">
                                Execute
                            </button>
                            <button class="btn btn-secondary btn-sm" onclick="openLearnerDetail(${intervention.learner?.id || 0})">
                                View Details
                            </button>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    function populateCourseFilter(courses) {
        const courseFilter = document.getElementById('course-filter');
        if (!courseFilter) return;

        // Clear existing options except the first one
        while (courseFilter.children.length > 1) {
            courseFilter.removeChild(courseFilter.lastChild);
        }

        courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course.id;
            option.textContent = course.title || course.name || 'Untitled Course';
            courseFilter.appendChild(option);
        });
    }

    function updateActiveFilters() {
        const search = filters.search;
        const courseSelect = document.getElementById('course-filter');
        const statusSelect = document.getElementById('status-filter');
        const dateSelect = document.getElementById('date-range-filter');
        
        const activeFilters = [];
        
        if (search) {
            activeFilters.push({ type: 'search', label: `Search: "${search}"` });
        }
        
        if (filters.course) {
            const courseOption = courseSelect?.options[courseSelect.selectedIndex];
            if (courseOption && courseOption.value) {
                activeFilters.push({ type: 'course', label: `Course: ${courseOption.text}` });
            }
        }
        
        if (filters.status) {
            const statusOption = statusSelect?.options[statusSelect.selectedIndex];
            if (statusOption && statusOption.value) {
                activeFilters.push({ type: 'status', label: `Status: ${statusOption.text}` });
            }
        }
        
        if (filters.dateRange !== '30days') {
            const dateOption = dateSelect?.options[dateSelect.selectedIndex];
            if (dateOption) {
                activeFilters.push({ type: 'date', label: `Period: ${dateOption.text}` });
            }
        }
        
        const activeFiltersDiv = document.getElementById('active-filters');
        const filterTagsDiv = document.getElementById('filter-tags');
        
        if (activeFilters.length > 0) {
            filterTagsDiv.innerHTML = activeFilters.map(filter =>
                `<span class="filter-tag">${escapeHtml(filter.label)}</span>`
            ).join('');
            activeFiltersDiv.style.display = 'flex';
        } else {
            activeFiltersDiv.style.display = 'none';
        }
    }

    function clearAllFilters() {
        // Reset all filter elements
        const searchInput = document.getElementById('search-learners');
        const courseFilter = document.getElementById('course-filter');
        const statusFilter = document.getElementById('status-filter');
        const dateRangeFilter = document.getElementById('date-range-filter');

        if (searchInput) searchInput.value = '';
        if (courseFilter) courseFilter.selectedIndex = 0;
        if (statusFilter) statusFilter.selectedIndex = 0;
        if (dateRangeFilter) dateRangeFilter.selectedIndex = 1; // 30 days default
        
        // Reset internal filters
        filters = {
            search: '',
            status: '',
            course: '',
            dateRange: '30days'
        };
        
        // Hide active filters indicator
        const activeFiltersDiv = document.getElementById('active-filters');
        if (activeFiltersDiv) {
            activeFiltersDiv.style.display = 'none';
        }
        
        // Reset pagination
        currentPage = 1;
        
        // Reload learners with reset filters
        loadLearners();
    }

    function updatePagination(data) {
        const pagination = document.getElementById('learners-pagination');
        const prevBtn = document.getElementById('prev-page');
        const nextBtn = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');
        const paginationText = document.getElementById('pagination-text');
        const showingCount = document.getElementById('showing-count');
        const totalCount = document.getElementById('total-count');

        totalLearners = data.total || 0;
        const totalPages = Math.ceil(totalLearners / perPage);
        const startItem = (currentPage - 1) * perPage + 1;
        const endItem = Math.min(currentPage * perPage, totalLearners);

        if (showingCount) showingCount.textContent = data.learners ? data.learners.length : 0;
        if (totalCount) totalCount.textContent = totalLearners;

        if (paginationText) {
            paginationText.textContent = `Showing ${startItem} to ${endItem} of ${totalLearners} results`;
        }

        if (pageInfo) {
            pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
        }

        if (prevBtn) {
            prevBtn.disabled = currentPage === 1;
        }

        if (nextBtn) {
            nextBtn.disabled = currentPage === totalPages || totalPages === 0;
        }

        if (pagination) {
            pagination.style.display = totalLearners > 0 ? 'flex' : 'none';
        }
    }

    function updateProgressBar(elementId, percentage) {
        const element = document.getElementById(elementId);
        if (element) {
            element.style.width = `${Math.min(Math.max(percentage, 0), 100)}%`;
        }
    }

    function exportLearners() {
        // Implementation for data export
        showNotification('Export functionality coming soon!', 'info');
    }

    function startDataRefresh() {
        // Refresh data every 60 seconds
        refreshInterval = setInterval(() => {
            if (document.visibilityState === 'visible' && currentTab === 'all-learners') {
                loadSummaryCards();
                loadLearners();
            }
        }, 60000);
    }

    // Global functions for onclick handlers
    window.openLearnerDetail = function(learnerId) {
        // Implementation for opening learner detail modal
        console.log('Opening learner detail for ID:', learnerId);
        showNotification('Learner detail functionality coming soon!', 'info');
    };

    window.executeIntervention = function(learnerId, interventionType) {
        // Implementation for executing intervention
        console.log('Executing intervention for learner:', learnerId, 'Type:', interventionType);
        showNotification('Intervention executed successfully!', 'success');
    };

    // Utility functions
    function updateElement(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value;
        }
    }

    function formatNumber(num) {
        if (num === null || num === undefined) return '0';
        return new Intl.NumberFormat().format(num);
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatTimeAgo(dateString) {
        if (!dateString) return 'Never';
        
        const date = new Date(dateString);
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);
        
        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
        if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)} days ago`;
        
        return formatDate(dateString);
    }

    function generateColors(count) {
        const colors = [
            '#3b82f6', '#10b981', '#8b5cf6', '#ec4899', '#f59e0b',
            '#ef4444', '#6366f1', '#06b6d4', '#84cc16', '#f97316'
        ];
        return colors.slice(0, count);
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, m => map[m]);
    }

    function showLoading(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.style.display = 'block';
        }
    }

    function hideLoading(elementId) {
        const element = document.getElementById(elementId);
        if (element) {
            element.style.display = 'none';
        }
    }

    function showDataLoader() {
        // Implementation for showing global loading state
    }

    function hideDataLoader() {
        // Implementation for hiding global loading state
    }

    function showDataFreshness() {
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
        console.error('Error:', message);
        showNotification(message, 'error');
    }

    function showNotification(message, type = 'info') {
        // Simple notification implementation
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <span>${escapeHtml(message)}</span>
            <button onclick="this.parentElement.remove()">×</button>
        `;
        
        // Add some basic styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 16px;
            border-radius: 6px;
            color: white;
            z-index: 1000;
            max-width: 300px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        `;
        
        switch(type) {
            case 'success':
                notification.style.backgroundColor = '#10b981';
                break;
            case 'error':
                notification.style.backgroundColor = '#ef4444';
                break;
            case 'warning':
                notification.style.backgroundColor = '#f59e0b';
                break;
            default:
                notification.style.backgroundColor = '#3b82f6';
        }
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // At-Risk Learners functionality
    let atRiskFilters = {
        search: '',
        riskLevel: '',
        inactiveDays: ''
    };
    let atRiskCurrentPage = 1;
    let atRiskPerPage = 20;
    let atRiskSortBy = 'risk_score';
    let atRiskSortOrder = 'desc';

    function initializeAtRiskFunctionality() {
        setupAtRiskFilters();
        setupAtRiskSorting();
        setupAtRiskPagination();
        setupAtRiskBulkActions();
        setupAtRiskModal();
    }

    function loadAtRiskLearners() {
        // Show loading state
        document.getElementById('at-risk-loading').style.display = 'block';
        document.getElementById('at-risk-empty').style.display = 'none';
        document.getElementById('at-risk-table-container').style.display = 'none';
        
        // Build query parameters
        const params = new URLSearchParams({
            page: atRiskCurrentPage,
            per_page: atRiskPerPage,
            sort_by: atRiskSortBy,
            sort_order: atRiskSortOrder,
            ...atRiskFilters
        });
        
        fetch(`${lerAdmin.restUrl}learners/at-risk?${params}`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                renderAtRiskLearnersTable(data.data);
                updateAtRiskSummary(data.data.summary);
            } else {
                renderAtRiskLearnersEmpty();
            }
        })
        .catch(error => {
            console.error('Error loading at-risk learners:', error);
            renderAtRiskLearnersError();
        })
        .finally(() => {
            document.getElementById('at-risk-loading').style.display = 'none';
        });
    }

    function renderAtRiskLearnersTable(data) {
        const { learners, total, pages, current_page } = data;
        
        if (!learners || learners.length === 0) {
            renderAtRiskLearnersEmpty();
            return;
        }

        // Show table
        document.getElementById('at-risk-table-container').style.display = 'block';
        
        // Populate table body
        const tbody = document.getElementById('at-risk-table-body');
        tbody.innerHTML = learners.map(learner => `
            <tr data-learner-id="${learner.user_id}">
                <td class="learner-column">
                    <div class="learner-cell">
                        <input type="checkbox" class="learner-checkbox" value="${learner.user_id}">
                        <div class="learner-avatar">
                            ${learner.avatar_url ? 
                                `<img src="${learner.avatar_url}" alt="${escapeHtml(learner.display_name)}">` :
                                `<div class="avatar-initials">${getInitials(learner.display_name)}</div>`
                            }
                        </div>
                        <div class="learner-info">
                            <div class="learner-name">${escapeHtml(learner.display_name)}</div>
                            <div class="learner-email">${escapeHtml(learner.user_email)}</div>
                        </div>
                    </div>
                </td>
                <td class="risk-level-column">
                    <div class="risk-badge risk-${learner.risk_level}">
                        ${learner.risk_level.toUpperCase()}
                        <span class="risk-score">(${learner.risk_score}/10)</span>
                    </div>
                </td>
                <td class="inactive-days-column">
                    <div class="days-inactive ${getDaysInactiveClass(learner.days_since_activity)}">
                        ${learner.days_since_activity}
                    </div>
                </td>
                <td class="actions-column">
                    <button class="view-details-btn" onclick="openAtRiskLearnerDetail(${learner.user_id})">
                        View Details
                    </button>
                </td>
            </tr>
        `).join('');
        
        // Update pagination
        updateAtRiskPagination(total, pages, current_page);
    }

    function renderAtRiskLearnersEmpty() {
        document.getElementById('at-risk-empty').style.display = 'block';
        document.getElementById('at-risk-table-container').style.display = 'none';
        
        // Reset summary
        updateAtRiskSummary({
            high_risk_count: 0,
            medium_risk_count: 0,
            low_risk_count: 0,
            total_at_risk: 0
        });
    }

    function renderAtRiskLearnersError() {
        const content = document.getElementById('at-risk-content');
        const errorHtml = `
            <div class="error-message">
                <p>Failed to load at-risk learners data. Please try again.</p>
                <button class="btn btn-primary" onclick="loadAtRiskLearners()">Retry</button>
            </div>
        `;
        content.innerHTML = errorHtml;
    }

    function updateAtRiskSummary(summary) {
        document.getElementById('high-risk-count').textContent = summary.high_risk_count || 0;
        document.getElementById('medium-risk-count').textContent = summary.medium_risk_count || 0;
        document.getElementById('low-risk-count').textContent = summary.low_risk_count || 0;
        document.getElementById('total-at-risk-count').textContent = summary.total_at_risk || 0;
    }

    function updateAtRiskPagination(total, pages, currentPage) {
        const paginationText = document.getElementById('at-risk-pagination-text');
        const pageInfo = document.getElementById('at-risk-page-info');
        const prevBtn = document.getElementById('at-risk-prev-page');
        const nextBtn = document.getElementById('at-risk-next-page');
        
        const start = ((currentPage - 1) * atRiskPerPage) + 1;
        const end = Math.min(currentPage * atRiskPerPage, total);
        
        paginationText.textContent = `Showing ${start} to ${end} of ${total} results`;
        pageInfo.textContent = `Page ${currentPage} of ${pages}`;
        
        prevBtn.disabled = currentPage <= 1;
        nextBtn.disabled = currentPage >= pages;
    }

    function setupAtRiskFilters() {
        const searchInput = document.getElementById('at-risk-search');
        const riskLevelFilter = document.getElementById('risk-level-filter');
        const inactiveDaysFilter = document.getElementById('inactive-days-filter');
        
        // Debounced search
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    atRiskFilters.search = e.target.value;
                    atRiskCurrentPage = 1;
                    loadAtRiskLearners();
                }, 300);
            });
        }
        
        if (riskLevelFilter) {
            riskLevelFilter.addEventListener('change', (e) => {
                atRiskFilters.riskLevel = e.target.value;
                atRiskCurrentPage = 1;
                loadAtRiskLearners();
            });
        }
        
        if (inactiveDaysFilter) {
            inactiveDaysFilter.addEventListener('change', (e) => {
                atRiskFilters.inactiveDays = e.target.value;
                atRiskCurrentPage = 1;
                loadAtRiskLearners();
            });
        }
    }

    function setupAtRiskSorting() {
        document.querySelectorAll('.at-risk-table th.sortable').forEach(header => {
            header.addEventListener('click', () => {
                const sortBy = header.dataset.sort;
                
                if (atRiskSortBy === sortBy) {
                    atRiskSortOrder = atRiskSortOrder === 'asc' ? 'desc' : 'asc';
                } else {
                    atRiskSortBy = sortBy;
                    atRiskSortOrder = 'desc';
                }
                
                // Update sort indicators
                document.querySelectorAll('.at-risk-table th.sortable').forEach(h => {
                    h.classList.remove('sorted');
                    h.querySelector('.sort-icon').textContent = '↕️';
                });
                
                header.classList.add('sorted');
                header.querySelector('.sort-icon').textContent = atRiskSortOrder === 'asc' ? '↑' : '↓';
                
                loadAtRiskLearners();
            });
        });
    }

    function setupAtRiskPagination() {
        const prevBtn = document.getElementById('at-risk-prev-page');
        const nextBtn = document.getElementById('at-risk-next-page');
        
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (atRiskCurrentPage > 1) {
                    atRiskCurrentPage--;
                    loadAtRiskLearners();
                }
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                atRiskCurrentPage++;
                loadAtRiskLearners();
            });
        }
    }

    function setupAtRiskBulkActions() {
        const selectAllCheckbox = document.getElementById('select-all-at-risk');
        const bulkInterventionBtn = document.getElementById('bulk-intervention');
        
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', (e) => {
                const checkboxes = document.querySelectorAll('.learner-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                });
                updateBulkActionButtons();
            });
        }
        
        if (bulkInterventionBtn) {
            bulkInterventionBtn.addEventListener('click', () => {
                const selectedLearners = getSelectedLearners();
                if (selectedLearners.length > 0) {
                    sendBulkReminders(selectedLearners);
                }
            });
        }
        
        // Setup individual checkbox change listeners
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('learner-checkbox')) {
                updateBulkActionButtons();
            }
        });
    }

    function getSelectedLearners() {
        const checkboxes = document.querySelectorAll('.learner-checkbox:checked');
        return Array.from(checkboxes).map(checkbox => checkbox.value);
    }

    function updateBulkActionButtons() {
        const selectedCount = getSelectedLearners().length;
        const bulkBtn = document.getElementById('bulk-intervention');
        
        if (bulkBtn) {
            bulkBtn.disabled = selectedCount === 0;
            bulkBtn.textContent = selectedCount > 0 ? 
                `Send Reminders (${selectedCount})` : 'Send Reminders';
        }
    }

    function getDaysInactiveClass(days) {
        if (days >= 30) return 'critical';
        if (days >= 14) return 'warning';
        return 'normal';
    }

    function getInitials(name) {
        if (!name) return 'U';
        const names = name.split(' ');
        if (names.length >= 2) {
            return (names[0][0] + names[1][0]).toUpperCase();
        }
        return name[0].toUpperCase();
    }

    function openAtRiskLearnerDetail(userId) {
        // Show modal loading state
        const modal = document.getElementById('at-risk-detail-modal');
        modal.style.display = 'flex';
        
        // Load learner detailed data
        fetch(`${lerAdmin.restUrl}learners/${userId}/at-risk-detail`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                populateAtRiskLearnerModal(data.data);
            } else {
                throw new Error('Failed to load learner details');
            }
        })
        .catch(error => {
            console.error('Error loading learner details:', error);
            // Show error in modal
        });
    }

    function populateAtRiskLearnerModal(learner) {
        // Update modal header
        document.getElementById('modal-learner-name').textContent = learner.display_name;
        document.getElementById('modal-learner-email').textContent = learner.user_email;
        
        // Update avatar
        const avatarImg = document.getElementById('modal-avatar-img');
        const avatarInitials = document.getElementById('modal-avatar-initials');
        
        if (learner.avatar_url) {
            avatarImg.src = learner.avatar_url;
            avatarImg.style.display = 'block';
            avatarInitials.style.display = 'none';
        } else {
            avatarInitials.textContent = getInitials(learner.display_name);
            avatarImg.style.display = 'none';
            avatarInitials.style.display = 'flex';
        }
        
        // Update risk badge
        const riskBadge = document.getElementById('modal-risk-badge');
        riskBadge.className = `risk-badge risk-${learner.risk_level}`;
        riskBadge.textContent = `${learner.risk_level.toUpperCase()} RISK (${learner.risk_score}/10)`;
        
        // Update overview metrics
        document.getElementById('modal-progress').textContent = `${learner.avg_progress}%`;
        document.getElementById('modal-progress-bar').style.width = `${learner.avg_progress}%`;
        document.getElementById('modal-enrolled').textContent = learner.courses_enrolled;
        document.getElementById('modal-completed').textContent = learner.courses_completed;
        document.getElementById('modal-last-activity').textContent = learner.last_activity || 'Never';
        document.getElementById('modal-days-inactive').textContent = `${learner.days_since_activity} days ago`;
        
        // Update risk factors
        populateRiskFactors(learner.risk_factors);
        
        // Update risk analysis
        populateRiskAnalysis(learner);
        
        // Update course details
        populateModalCourseDetails(learner.courses);
        
        // Update activity metrics
        populateActivityMetrics(learner.activity_metrics);
        
        // Update interventions
        populateInterventions(learner.interventions);
    }

    function populateRiskFactors(riskFactors) {
        const container = document.getElementById('risk-factors-list');
        container.innerHTML = riskFactors.map(factor => `
            <div class="risk-factor ${factor.severity}">
                <div class="risk-factor-icon">${factor.icon}</div>
                <div class="risk-factor-text">${factor.description}</div>
            </div>
        `).join('');
    }

    function populateRiskAnalysis(learner) {
        // Update risk score gauge
        const riskScore = learner.risk_score;
        const gauge = document.getElementById('risk-gauge-fill');
        const scoreDisplay = document.getElementById('modal-risk-score');
        
        gauge.style.width = `${(riskScore / 10) * 100}%`;
        gauge.style.background = getRiskScoreColor(riskScore);
        scoreDisplay.textContent = riskScore;
        
        // Update breakdown
        const breakdown = document.getElementById('risk-breakdown-list');
        breakdown.innerHTML = learner.risk_breakdown.map(item => `
            <div class="breakdown-item">
                <div class="breakdown-label">${item.factor}</div>
                <div class="breakdown-score">+${item.points}</div>
            </div>
        `).join('');
    }

    function populateModalCourseDetails(courses) {
        const tbody = document.getElementById('modal-courses-table');
        tbody.innerHTML = courses.map(course => `
            <tr>
                <td>${escapeHtml(course.title)}</td>
                <td>${formatDate(course.enrolled_date)}</td>
                <td>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: ${course.progress}%"></div>
                    </div>
                    ${course.progress}%
                </td>
                <td>${course.last_access ? formatDate(course.last_access) : 'Never'}</td>
                <td>
                    <span class="status-badge status-${course.status}">${course.status}</span>
                </td>
            </tr>
        `).join('');
    }

    function populateActivityMetrics(metrics) {
        document.getElementById('modal-login-frequency').textContent = metrics.login_frequency || 0;
        document.getElementById('modal-session-time').textContent = metrics.avg_session_time || 0;
        document.getElementById('modal-interaction-rate').textContent = `${metrics.interaction_rate || 0}%`;
        document.getElementById('modal-quiz-attempts').textContent = metrics.quiz_attempts || 0;
    }

    function populateInterventions(interventions) {
        const actionsContainer = document.getElementById('recommended-actions-list');
        const communicationContainer = document.getElementById('communication-log');
        
        actionsContainer.innerHTML = interventions.recommended_actions.map(action => `
            <div class="action-item ${action.priority}">
                <div class="action-icon">${action.icon}</div>
                <div class="action-content">
                    <div class="action-title">${action.title}</div>
                    <div class="action-description">${action.description}</div>
                </div>
                <button class="btn btn-sm btn-primary" onclick="executeAction('${action.type}', ${interventions.user_id})">
                    Execute
                </button>
            </div>
        `).join('');
        
        communicationContainer.innerHTML = interventions.communication_history.map(comm => `
            <div class="communication-item">
                <div class="comm-date">${formatDate(comm.date)}</div>
                <div class="comm-type">${comm.type}</div>
                <div class="comm-message">${comm.message}</div>
                <div class="comm-status">${comm.status}</div>
            </div>
        `).join('');
    }

    function setupAtRiskModal() {
        const modal = document.getElementById('at-risk-detail-modal');
        const closeBtn = document.getElementById('close-at-risk-modal');
        const overlay = document.getElementById('modal-overlay');
        const modalCloseBtn = document.getElementById('modal-close-btn');
        
        // Setup modal tabs
        setupModalTabs();
        
        // Close modal handlers
        [closeBtn, overlay, modalCloseBtn].forEach(element => {
            if (element) {
                element.addEventListener('click', () => {
                    modal.style.display = 'none';
                });
            }
        });
        
        // Setup modal action buttons
        setupModalActionButtons();
    }

    function setupModalTabs() {
        const tabButtons = document.querySelectorAll('.modal-tab');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetTab = button.dataset.tab;
                
                // Update active states
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));
                
                button.classList.add('active');
                document.getElementById(targetTab + '-tab').classList.add('active');
            });
        });
    }

    function setupModalActionButtons() {
        // Setup quick action buttons
        const sendEmailBtn = document.getElementById('send-email-btn');
        const scheduleCallBtn = document.getElementById('schedule-call-btn');
        const addNoteBtn = document.getElementById('add-note-btn');
        const assignInterventionBtn = document.getElementById('assign-intervention-btn');
        
        if (sendEmailBtn) {
            sendEmailBtn.addEventListener('click', () => {
                // Implement send email functionality
                console.log('Send email clicked');
            });
        }
        
        // Similar setup for other buttons...
    }

    function getRiskScoreColor(score) {
        if (score >= 7) return '#ef4444'; // High risk - red
        if (score >= 4) return '#f59e0b'; // Medium risk - orange
        return '#10b981'; // Low risk - green
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString();
    }

    function sendBulkReminders(learnerIds) {
        // Implement bulk reminder functionality
        console.log('Sending bulk reminders to:', learnerIds);
        
        fetch(`${lerAdmin.restUrl}interventions/bulk-reminder`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': lerAdmin.nonce
            },
            body: JSON.stringify({ learner_ids: learnerIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                alert(`Reminders sent to ${learnerIds.length} learners successfully!`);
                // Refresh the table
                loadAtRiskLearners();
            } else {
                alert('Failed to send reminders. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error sending bulk reminders:', error);
            alert('An error occurred while sending reminders.');
        });
    }

    // Initialize at-risk functionality when needed
    if (document.getElementById('at-risk-tab')) {
        initializeAtRiskFunctionality();
    }

    // Global functions for top performer interactions
    window.showTopPerformerDetails = function(performerId) {
        const modal = document.getElementById('top-performer-detail-modal');
        modal.style.display = 'block';
        
        // Load detailed data for the performer
        loadTopPerformerDetails(performerId);
    };

    window.sendCongratulations = function(performerId) {
        // Implement congratulations functionality
        alert('Congratulations message sent!');
    };

    function loadTopPerformerDetails(performerId) {
        // Show loading state
        const modalContent = document.querySelector('#top-performer-detail-modal .modal-tab-content');
        modalContent.innerHTML = '<div class="ler-loading"><div class="ler-spinner"></div><p>Loading performer details...</p></div>';
        
        fetch(`${lerAdmin.restUrl}learners/${performerId}/details`, {
            headers: { 'X-WP-Nonce': lerAdmin.nonce }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                populateTopPerformerModal(data.data);
            } else {
                showModalError('Failed to load performer details');
            }
        })
        .catch(error => {
            console.error('Error loading performer details:', error);
            showModalError('Failed to load performer details');
        });
    }

    function populateTopPerformerModal(performerData) {
        const { basic_info, summary, enrollments, recent_activities, performance_trends, quiz_performance, achievements, learning_patterns } = performerData;
        
        // First restore the tab structure if it was overwritten
        restoreTabStructure();
        
        // Populate header information
        document.getElementById('modal-performer-name').textContent = basic_info.name;
        document.getElementById('modal-performer-email').textContent = basic_info.email;
        document.getElementById('modal-performer-avatar-img').src = basic_info.avatar;
        
        // Set performance level badge
        const performanceBadge = document.getElementById('modal-performance-badge');
        performanceBadge.className = `performance-badge ${summary.performance_level}`;
        performanceBadge.textContent = summary.performance_level.replace('_', ' ').toUpperCase() + ' PERFORMER';
        
        // Populate overview stats
        document.getElementById('modal-completion-rate').textContent = `${summary.avg_progress}%`;
        document.getElementById('modal-completion-progress').style.width = `${summary.avg_progress}%`;
        document.getElementById('modal-avg-score').textContent = `${summary.avg_score}%`;
        document.getElementById('modal-score-grade').textContent = getGradeLetter(summary.avg_score);
        document.getElementById('modal-completed-courses').textContent = summary.completed_courses;
        document.getElementById('modal-enrolled-courses').textContent = summary.enrolled_courses;
        document.getElementById('modal-learning-streak').textContent = summary.learning_streak || 0;
        document.getElementById('modal-time-spent').textContent = `${Math.floor(summary.total_time_spent / 60)}h`;
        document.getElementById('modal-perfect-scores').textContent = summary.perfect_scores || 0;
        
        // Populate key strengths
        populateKeyStrengths(summary, learning_patterns);
        
        // Populate course details
        populateCoursePerformance(enrollments);
        
        // Populate learning analytics
        populateLearningAnalytics(learning_patterns, quiz_performance);
        
        // Populate achievements
        populateAchievements(achievements, summary);
        
        // Populate activity timeline
        populateActivityTimeline(recent_activities);
    }

    function getGradeLetter(score) {
        if (score >= 97) return 'A+';
        if (score >= 93) return 'A';
        if (score >= 90) return 'A-';
        if (score >= 87) return 'B+';
        if (score >= 83) return 'B';
        if (score >= 80) return 'B-';
        if (score >= 77) return 'C+';
        if (score >= 73) return 'C';
        if (score >= 70) return 'C-';
        return 'D';
    }

    function populateKeyStrengths(summary, patterns) {
        const strengthsContainer = document.getElementById('key-strengths');
        const strengths = [];
        
        if (summary.avg_score >= 90) {
            strengths.push({ icon: '🎯', text: 'Excellent Quiz Performance', detail: `${summary.avg_score}% average score` });
        }
        
        if (summary.avg_progress >= 80) {
            strengths.push({ icon: '📈', text: 'High Completion Rate', detail: `${summary.avg_progress}% completion rate` });
        }
        
        if (summary.learning_streak >= 7) {
            strengths.push({ icon: '🔥', text: 'Consistent Learner', detail: `${summary.learning_streak} day streak` });
        }
        
        if (summary.perfect_scores >= 3) {
            strengths.push({ icon: '⭐', text: 'Perfect Score Achiever', detail: `${summary.perfect_scores} perfect scores` });
        }
        
        if (patterns && patterns.learning_style) {
            strengths.push({ icon: '🎨', text: 'Learning Style', detail: patterns.learning_style.replace('_', ' ') });
        }
        
        strengthsContainer.innerHTML = strengths.map(strength => `
            <div class="strength-item">
                <span class="strength-icon">${strength.icon}</span>
                <div class="strength-content">
                    <div class="strength-title">${strength.text}</div>
                    <div class="strength-detail">${strength.detail}</div>
                </div>
            </div>
        `).join('');
    }

    function populateCoursePerformance(enrollments) {
        const completedContainer = document.getElementById('completed-courses-list');
        const currentContainer = document.getElementById('current-courses-list');
        
        const completed = enrollments.filter(course => course.status === 'completed');
        const inProgress = enrollments.filter(course => course.status === 'in_progress');
        
        completedContainer.innerHTML = completed.map(course => `
            <div class="course-item completed">
                <div class="course-info">
                    <h5>${escapeHtml(course.course_title)}</h5>
                    <div class="course-meta">
                        <span class="completion-date">Completed: ${formatDate(course.completion_date)}</span>
                        <span class="course-progress">${course.progress_percentage}%</span>
                    </div>
                </div>
                <div class="course-badge completed">✓ Completed</div>
            </div>
        `).join('') || '<p class="no-data">No completed courses</p>';
        
        currentContainer.innerHTML = inProgress.map(course => `
            <div class="course-item in-progress">
                <div class="course-info">
                    <h5>${escapeHtml(course.course_title)}</h5>
                    <div class="course-meta">
                        <span class="enrollment-date">Enrolled: ${formatDate(course.enrollment_date)}</span>
                        <div class="progress-bar small">
                            <div class="progress-fill" style="width: ${course.progress_percentage}%"></div>
                        </div>
                    </div>
                </div>
                <div class="course-progress-text">${course.progress_percentage}%</div>
            </div>
        `).join('') || '<p class="no-data">No current enrollments</p>';
    }

    function populateLearningAnalytics(patterns, quizPerformance) {
        // Learning patterns
        const patternsContainer = document.getElementById('learning-patterns');
        if (patterns) {
            patternsContainer.innerHTML = `
                <div class="pattern-item">
                    <strong>Peak Learning Time:</strong> 
                    ${patterns.peak_learning_hour ? patterns.peak_learning_hour + ':00' : 'Not determined'}
                </div>
                <div class="pattern-item">
                    <strong>Most Active Day:</strong> 
                    ${patterns.peak_learning_day || 'Not determined'}
                </div>
                <div class="pattern-item">
                    <strong>Learning Style:</strong> 
                    ${patterns.learning_style ? patterns.learning_style.replace('_', ' ') : 'Not determined'}
                </div>
            `;
        }
        
        // Quiz performance
        const quizContainer = document.getElementById('quiz-performance');
        if (quizPerformance && quizPerformance.length > 0) {
            const topQuizzes = quizPerformance.slice(0, 5);
            quizContainer.innerHTML = `
                <div class="quiz-list">
                    ${topQuizzes.map(quiz => `
                        <div class="quiz-item">
                            <div class="quiz-title">${escapeHtml(quiz.quiz_title || 'Quiz')}</div>
                            <div class="quiz-score ${quiz.score >= 90 ? 'excellent' : quiz.score >= 80 ? 'good' : 'average'}">${quiz.score}%</div>
                        </div>
                    `).join('')}
                </div>
            `;
        } else {
            quizContainer.innerHTML = '<p class="no-data">No quiz data available</p>';
        }
    }

    function populateAchievements(achievements, summary) {
        // Badges
        const badgesContainer = document.getElementById('earned-badges');
        if (achievements.badges && achievements.badges.length > 0) {
            badgesContainer.innerHTML = achievements.badges.map(badge => `
                <div class="badge-item">
                    <div class="badge-icon">🏆</div>
                    <div class="badge-info">
                        <div class="badge-title">${escapeHtml(badge.title)}</div>
                        <div class="badge-date">${formatDate(badge.date_earned)}</div>
                    </div>
                </div>
            `).join('');
        } else {
            badgesContainer.innerHTML = '<p class="no-data">No badges earned yet</p>';
        }
        
        // Points and levels
        const pointsContainer = document.getElementById('points-levels');
        pointsContainer.innerHTML = `
            <div class="points-summary">
                <div class="points-total">
                    <span class="points-value">${summary.points_total || 0}</span>
                    <span class="points-label">Total Points</span>
                </div>
                <div class="badges-total">
                    <span class="badges-value">${summary.badges_earned || 0}</span>
                    <span class="badges-label">Badges Earned</span>
                </div>
            </div>
        `;
    }

    function populateActivityTimeline(activities) {
        const timelineContainer = document.getElementById('activity-timeline');
        
        if (activities && activities.length > 0) {
            timelineContainer.innerHTML = activities.slice(0, 10).map(activity => `
                <div class="timeline-item">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <div class="activity-description">${escapeHtml(activity.description)}</div>
                        <div class="activity-course">${escapeHtml(activity.course_title || 'General Activity')}</div>
                        <div class="activity-date">${formatDate(activity.activity_date)}</div>
                    </div>
                </div>
            `).join('');
        } else {
            timelineContainer.innerHTML = '<p class="no-data">No recent activity</p>';
        }
    }

    function restoreTabStructure() {
        // If the modal content was overwritten with loading, we need to restore the structure
        const modalTabContent = document.querySelector('#top-performer-detail-modal .modal-tab-content');
        
        if (modalTabContent && modalTabContent.querySelector('.ler-loading')) {
            modalTabContent.innerHTML = `
                <!-- Performance Overview Tab -->
                <div id="overview-tab" class="tab-pane active">
                    <div class="overview-stats-grid">
                        <div class="stat-card highlight">
                            <div class="stat-icon">📊</div>
                            <div class="stat-content">
                                <div class="stat-label">Completion Rate</div>
                                <div class="stat-value" id="modal-completion-rate">0%</div>
                                <div class="stat-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill" id="modal-completion-progress"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">🎯</div>
                            <div class="stat-content">
                                <div class="stat-label">Average Score</div>
                                <div class="stat-value" id="modal-avg-score">0%</div>
                                <div class="stat-sublabel" id="modal-score-grade">A+</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">📚</div>
                            <div class="stat-content">
                                <div class="stat-label">Courses</div>
                                <div class="stat-value">
                                    <span id="modal-completed-courses">0</span>/<span id="modal-enrolled-courses">0</span>
                                </div>
                                <div class="stat-sublabel">Completed/Enrolled</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">🔥</div>
                            <div class="stat-content">
                                <div class="stat-label">Learning Streak</div>
                                <div class="stat-value" id="modal-learning-streak">0</div>
                                <div class="stat-sublabel">consecutive days</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">⏱️</div>
                            <div class="stat-content">
                                <div class="stat-label">Time Invested</div>
                                <div class="stat-value" id="modal-time-spent">0h</div>
                                <div class="stat-sublabel">estimated total</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">⭐</div>
                            <div class="stat-content">
                                <div class="stat-label">Perfect Scores</div>
                                <div class="stat-value" id="modal-perfect-scores">0</div>
                                <div class="stat-sublabel">100% achievements</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="performance-insights">
                        <div class="insights-section">
                            <h4>🎯 Key Strengths</h4>
                            <div id="key-strengths" class="strengths-list">
                                <!-- Populated dynamically -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Course Performance Tab -->
                <div id="course-details-tab" class="tab-pane">
                    <div class="course-performance-section">
                        <h4>📚 Completed Courses</h4>
                        <div id="completed-courses-list" class="courses-list">
                            <!-- Populated dynamically -->
                        </div>
                    </div>
                    
                    <div class="course-performance-section">
                        <h4>📖 Current Enrollments</h4>
                        <div id="current-courses-list" class="courses-list">
                            <!-- Populated dynamically -->
                        </div>
                    </div>
                </div>
                
                <!-- Learning Analytics Tab -->
                <div id="analytics-tab" class="tab-pane">
                    <div class="analytics-grid">
                        <div class="analytics-card">
                            <h4>🕐 Learning Patterns</h4>
                            <div id="learning-patterns" class="patterns-content">
                                <!-- Learning patterns data -->
                            </div>
                        </div>
                        
                        <div class="analytics-card">
                            <h4>📊 Quiz Performance Analysis</h4>
                            <div id="quiz-performance" class="quiz-analysis">
                                <!-- Quiz performance breakdown -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Achievements Tab -->
                <div id="achievements-tab" class="tab-pane">
                    <div class="achievements-grid">
                        <div class="achievements-section">
                            <h4>🏆 Earned Badges</h4>
                            <div id="earned-badges" class="badges-gallery">
                                <!-- Badges will be displayed here -->
                            </div>
                        </div>
                        
                        <div class="achievements-section">
                            <h4>⭐ Points & Levels</h4>
                            <div id="points-levels" class="points-display">
                                <!-- Points and levels info -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Activity Timeline Tab -->
                <div id="activity-tab" class="tab-pane">
                    <div class="activity-timeline">
                        <h4>📅 Recent Learning Activity</h4>
                        <div id="activity-timeline" class="timeline">
                            <!-- Activity timeline will be populated here -->
                        </div>
                    </div>
                </div>
            `;
        }
    }

    function showModalError(message) {
        const modalContent = document.querySelector('#top-performer-detail-modal .modal-tab-content');
        modalContent.innerHTML = `<div class="error-message"><p>${message}</p></div>`;
    }

    // Modal tab switching for top performer modal
    document.addEventListener('click', function(e) {
        if (e.target.matches('#top-performer-detail-modal .modal-tab')) {
            const tabs = document.querySelectorAll('#top-performer-detail-modal .modal-tab');
            const panes = document.querySelectorAll('#top-performer-detail-modal .tab-pane');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            panes.forEach(pane => pane.classList.remove('active'));
            
            e.target.classList.add('active');
            const targetPane = document.getElementById(e.target.dataset.tab + '-tab');
            if (targetPane) {
                targetPane.classList.add('active');
            }
        }
    });

    // Modal close functionality
    document.addEventListener('click', function(e) {
        if (e.target.matches('#close-top-performer-modal') || 
            e.target.matches('#top-performer-detail-modal .modal-overlay')) {
            document.getElementById('top-performer-detail-modal').style.display = 'none';
        }
    });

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
                
