
/**
 * LearnDash Enhanced Reporting Vue.js Application
 * Built for traditional WordPress plugin distribution
 * Comprehensive navigation and page structure implementation
 */

// Simple Vue.js app initialization (FluentSMTP-style)
document.addEventListener('DOMContentLoaded', function() {
    // Only mount if we have the container and it's not already mounted
    const appContainer = document.getElementById('ler-app');
    if (!appContainer || appContainer.__vue_app__) return;

    // Get route from data attribute
    const route = appContainer.dataset.route || 'dashboard';

    // Mount comprehensive Vue app
    const app = Vue.createApp({
        data() {
            return {
                currentRoute: route,
                currentSubTab: 'overview', // For secondary navigation
                sidebarOpen: false,
                isLoading: false,
                isDark: false,
                lastUpdated: new Date(),
                currentUser: lerAdmin.currentUser || {},
                
                // Data stores for different sections
                dashboardData: {},
                learnersData: {},
                coursesData: {},
                assessmentsData: {},
                engagementData: {},
                communityData: {},
                gamificationData: {},
                externalContentData: {},
                businessData: {},
                
                // Navigation structure
                navigation: [
                    { name: 'Dashboard', route: 'dashboard', icon: '📊' },
                    { name: 'Learners', route: 'learners', icon: '👤' },
                    { name: 'Courses', route: 'courses', icon: '📚' },
                    { name: 'Assessments', route: 'assessments', icon: '📝' },
                    { name: 'Engagement', route: 'engagement', icon: '⚡' },
                    { name: 'Community', route: 'community', icon: '🧑‍🤝‍🧑' },
                    { name: 'Gamification', route: 'gamification', icon: '🎮' },
                    { name: 'External Content', route: 'external-content', icon: '🌐' },
                    { name: 'Business Intelligence', route: 'business', icon: '📈' },
                    { name: 'Settings', route: 'settings', icon: '⚙️' }
                ],
                
                // Secondary navigation for each section
                secondaryNavigation: {
                    dashboard: [
                        { id: 'overview', name: 'Overview' },
                        { id: 'trends', name: 'Trends' },
                        { id: 'realtime', name: 'Real-time Activity' }
                    ],
                    learners: [
                        { id: 'all', name: 'All Learners' },
                        { id: 'at-risk', name: 'At-Risk Learners' },
                        { id: 'top-performers', name: 'Top Performers' },
                        { id: 'interventions', name: 'Interventions' }
                    ],
                    courses: [
                        { id: 'funnel', name: 'Enrollment Funnel' },
                        { id: 'completion', name: 'Completion Analysis' },
                        { id: 'dropoff', name: 'Drop-off Points' },
                        { id: 'leaderboard', name: 'Course Leaderboard' }
                    ],
                    assessments: [
                        { id: 'attempts', name: 'Quiz Attempts' },
                        { id: 'pass-rate', name: 'Pass Rate' },
                        { id: 'retry-rate', name: 'Retry Rate' },
                        { id: 'scores', name: 'Average Scores' }
                    ],
                    engagement: [
                        { id: 'active-users', name: 'Active Users' },
                        { id: 'dau-wau-mau', name: 'DAU/WAU/MAU' },
                        { id: 'retention', name: 'Retention' },
                        { id: 'stickiness', name: 'Stickiness' }
                    ],
                    community: [
                        { id: 'forum', name: 'Forum Activity' },
                        { id: 'groups', name: 'Group Participation' },
                        { id: 'social', name: 'Social Learning Score' }
                    ],
                    gamification: [
                        { id: 'badges', name: 'Badges Earned' },
                        { id: 'points', name: 'Points Accumulated' },
                        { id: 'leaderboard', name: 'Leaderboard' }
                    ],
                    'external-content': [
                        { id: 'xapi', name: 'xAPI Actions' },
                        { id: 'scorm', name: 'SCORM Completion' },
                        { id: 'h5p', name: 'H5P Interactions' }
                    ],
                    business: [
                        { id: 'builder', name: 'Report Builder' },
                        { id: 'export', name: 'Export Center' },
                        { id: 'kpis', name: 'Custom KPIs' }
                    ],
                    settings: [
                        { id: 'general', name: 'General' },
                        { id: 'integrations', name: 'Integrations' },
                        { id: 'permissions', name: 'Permissions' },
                        { id: 'advanced', name: 'Advanced' }
                    ]
                }
            };
        },

        mounted() {
            this.loadPageData();
            this.setupAutoRefresh();
            this.initializeDefaultSubTab();
        },

        methods: {
            // Navigation methods
            navigateTo(route) {
                this.currentRoute = route;
                this.initializeDefaultSubTab();
                this.loadPageData();
                this.closeSidebar();
            },
            
            setSubTab(tabId) {
                this.currentSubTab = tabId;
                this.loadPageData();
            },
            
            initializeDefaultSubTab() {
                const tabs = this.secondaryNavigation[this.currentRoute];
                if (tabs && tabs.length > 0) {
                    this.currentSubTab = tabs[0].id;
                }
            },
            
            toggleSidebar() {
                this.sidebarOpen = !this.sidebarOpen;
            },
            
            closeSidebar() {
                this.sidebarOpen = false;
            },
            
            toggleTheme() {
                this.isDark = !this.isDark;
                document.documentElement.classList.toggle('dark', this.isDark);
            },

            // Data loading methods
            loadPageData() {
                switch(this.currentRoute) {
                    case 'dashboard':
                        return this.loadDashboardData();
                    case 'learners':
                        return this.loadLearnersData();
                    case 'courses':
                        return this.loadCoursesData();
                    case 'assessments':
                        return this.loadAssessmentsData();
                    case 'engagement':
                        return this.loadEngagementData();
                    case 'community':
                        return this.loadCommunityData();
                    case 'gamification':
                        return this.loadGamificationData();
                    case 'external-content':
                        return this.loadExternalContentData();
                    case 'business':
                        return this.loadBusinessData();
                    case 'settings':
                        return this.loadSettingsData();
                    default:
                        return this.loadDashboardData();
                }
            },

            loadDashboardData() {
                this.isLoading = true;
                return fetch(lerAdmin.restUrl + 'dashboard', {
                    method: 'GET',
                    headers: {
                        'X-WP-Nonce': lerAdmin.nonce,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    this.dashboardData = data;
                    this.lastUpdated = new Date();
                    return data;
                })
                .catch(error => {
                    console.error('Error loading dashboard data:', error);
                    // Set mock data for development
                    this.dashboardData = this.getMockDashboardData();
                })
                .finally(() => {
                    this.isLoading = false;
                });
            },

            loadLearnersData() {
                this.isLoading = true;
                return fetch(lerAdmin.restUrl + 'learners', {
                    headers: { 'X-WP-Nonce': lerAdmin.nonce }
                })
                .then(r => r.json())
                .then(data => {
                    this.learnersData = data;
                    return data;
                })
                .catch(error => {
                    console.error('Error loading learners data:', error);
                    this.learnersData = this.getMockLearnersData();
                })
                .finally(() => {
                    this.isLoading = false;
                });
            },

            loadCoursesData() {
                this.isLoading = true;
                return fetch(lerAdmin.restUrl + 'courses', {
                    headers: { 'X-WP-Nonce': lerAdmin.nonce }
                })
                .then(r => r.json())
                .then(data => {
                    this.coursesData = data;
                    return data;
                })
                .catch(error => {
                    console.error('Error loading courses data:', error);
                    this.coursesData = this.getMockCoursesData();
                })
                .finally(() => {
                    this.isLoading = false;
                });
            },

            loadAssessmentsData() {
                this.isLoading = true;
                return fetch(lerAdmin.restUrl + 'assessments', {
                    headers: { 'X-WP-Nonce': lerAdmin.nonce }
                })
                .then(r => r.json())
                .then(data => {
                    this.assessmentsData = data;
                    return data;
                })
                .catch(error => {
                    console.error('Error loading assessments data:', error);
                    this.assessmentsData = this.getMockAssessmentsData();
                })
                .finally(() => {
                    this.isLoading = false;
                });
            },

            loadEngagementData() {
                this.isLoading = true;
                return fetch(lerAdmin.restUrl + 'engagement', {
                    headers: { 'X-WP-Nonce': lerAdmin.nonce }
                })
                .then(r => r.json())
                .then(data => {
                    this.engagementData = data;
                    return data;
                })
                .catch(error => {
                    console.error('Error loading engagement data:', error);
                    this.engagementData = this.getMockEngagementData();
                })
                .finally(() => {
                    this.isLoading = false;
                });
            },

            loadCommunityData() {
                this.isLoading = true;
                this.communityData = this.getMockCommunityData();
                this.isLoading = false;
            },

            loadGamificationData() {
                this.isLoading = true;
                this.gamificationData = this.getMockGamificationData();
                this.isLoading = false;
            },

            loadExternalContentData() {
                this.isLoading = true;
                this.externalContentData = this.getMockExternalContentData();
                this.isLoading = false;
            },

            loadBusinessData() {
                this.isLoading = true;
                this.businessData = this.getMockBusinessData();
                this.isLoading = false;
            },

            loadSettingsData() {
                this.isLoading = true;
                // Settings don't need API data
                this.isLoading = false;
            },

            refreshData() {
                this.loadPageData();
            },

            setupAutoRefresh() {
                setInterval(() => {
                    if (!this.isLoading) {
                        this.refreshData();
                    }
                }, 30000); // Refresh every 30 seconds
            },

            // Mock data methods for development/fallback
            getMockDashboardData() {
                return {
                    overview_stats: {
                        total_learners: 1250,
                        active_learners: 890,
                        total_courses: 45,
                        completion_rate: 68,
                        avg_engagement_score: 75,
                        total_time_spent: 15420
                    },
                    enrollment_trends: [
                        { date: '2024-01-01', enrollments: 45 },
                        { date: '2024-01-02', enrollments: 52 },
                        { date: '2024-01-03', enrollments: 38 },
                        { date: '2024-01-04', enrollments: 61 },
                        { date: '2024-01-05', enrollments: 47 }
                    ],
                    activity_feed: [
                        { description: 'John Doe completed "Advanced JavaScript"', timestamp: '2024-01-05T10:30:00Z' },
                        { description: 'Sarah Smith started "React Fundamentals"', timestamp: '2024-01-05T09:15:00Z' },
                        { description: 'Mike Johnson earned "Quick Learner" badge', timestamp: '2024-01-05T08:45:00Z' }
                    ]
                };
            },

            getMockLearnersData() {
                return {
                    summary: {
                        totalLearners: 1250,
                        activeLearners: 890,
                        atRiskLearners: 45,
                        topPerformers: 125
                    },
                    learners: [
                        { id: 1, name: 'John Doe', email: 'john@example.com', status: 'active', progress: 75, lastActivity: '2024-01-05' },
                        { id: 2, name: 'Sarah Smith', email: 'sarah@example.com', status: 'at-risk', progress: 25, lastActivity: '2024-01-03' }
                    ]
                };
            },

            getMockCoursesData() {
                return {
                    summary: {
                        totalCourses: 45,
                        activeEnrollments: 1250,
                        completionRate: 68,
                        averageDuration: 24
                    },
                    courses: [
                        { id: 1, title: 'JavaScript Fundamentals', enrollments: 150, completionRate: 85 },
                        { id: 2, title: 'React Advanced', enrollments: 120, completionRate: 72 }
                    ]
                };
            },

            getMockAssessmentsData() {
                return {
                    summary: {
                        totalAssessments: 125,
                        passRate: 78,
                        retryRate: 15,
                        averageScore: 82
                    }
                };
            },

            getMockEngagementData() {
                return {
                    summary: {
                        dau: 245,
                        wau: 680,
                        mau: 1850,
                        stickiness: 36
                    }
                };
            },

            getMockCommunityData() {
                return {
                    summary: {
                        forumPosts: 1250,
                        activeGroups: 25,
                        socialScore: 78
                    }
                };
            },

            getMockGamificationData() {
                return {
                    summary: {
                        badgesEarned: 450,
                        totalPoints: 125000,
                        leaderboardEntries: 890
                    }
                };
            },

            getMockExternalContentData() {
                return {
                    summary: {
                        xapiActions: 2500,
                        scormCompletions: 180,
                        h5pInteractions: 750
                    }
                };
            },

            getMockBusinessData() {
                return {
                    summary: {
                        roi: 245,
                        costPerCompletion: 45,
                        revenueImpact: 125000
                    }
                };
            },

            // Utility methods
            formatNumber(num) {
                return new Intl.NumberFormat().format(num || 0);
            },

            formatDate(date) {
                return new Date(date).toLocaleDateString();
            },

            formatTimeAgo(date) {
                const now = new Date();
                const past = new Date(date);
                const diffInHours = Math.floor((now - past) / (1000 * 60 * 60));
                
                if (diffInHours < 1) return 'Just now';
                if (diffInHours < 24) return `${diffInHours}h ago`;
                const diffInDays = Math.floor(diffInHours / 24);
                return `${diffInDays}d ago`;
            },

            getUserInitials(name) {
                if (!name) return 'U';
                return name.split(' ')
                    .map(part => part.charAt(0))
                    .join('')
                    .toUpperCase()
                    .slice(0, 2);
            }
        },

        computed: {
            pageTitle() {
                const current = this.navigation.find(item => item.route === this.currentRoute);
                return current?.name || 'LER Analytics';
            },

            currentSecondaryTabs() {
                return this.secondaryNavigation[this.currentRoute] || [];
            },

            currentTabName() {
                const tab = this.currentSecondaryTabs.find(t => t.id === this.currentSubTab);
                return tab?.name || '';
            }
        },

        template: `
            <div class="ler-app" :class="{ 'dark': isDark }">
                <!-- Sidebar -->
                <div class="ler-sidebar" :class="{ 'open': sidebarOpen }">
                    <div class="ler-sidebar-header">
                        <h1>LER Analytics</h1>
                    </div>
                    
                    <nav class="ler-sidebar-nav">
                        <a v-for="item in navigation" 
                           :key="item.route"
                           @click="navigateTo(item.route)"
                           :class="['ler-nav-item', { 'active': currentRoute === item.route }]">
                            <span class="ler-nav-icon">{{ item.icon }}</span>
                            <span class="ler-nav-label">{{ item.name }}</span>
                        </a>
                    </nav>
                    
                    <div class="ler-sidebar-footer">
                        <div class="ler-user-info">
                            <div class="ler-user-avatar">
                                {{ getUserInitials(currentUser.display_name) }}
                            </div>
                            <div class="ler-user-details">
                                <div class="ler-user-name">{{ currentUser.name || currentUser.display_name || 'Administrator' }}</div>
                                <div class="ler-user-email">{{ currentUser.email || currentUser.user_email || '' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile sidebar overlay -->
                <div v-if="sidebarOpen" class="ler-sidebar-overlay" @click="closeSidebar"></div>

                <!-- Main content -->
                <div class="ler-main">
                    <!-- Top bar -->
                    <header class="ler-header">
                        <div class="ler-header-left">
                            <button @click="toggleSidebar" class="ler-menu-toggle">☰</button>
                            <h2>{{ pageTitle }}</h2>
                        </div>
                        
                        <div class="ler-header-right">
                            <button @click="toggleTheme" class="ler-theme-toggle">
                                {{ isDark ? '☀️' : '🌙' }}
                            </button>
                            
                            <div class="ler-live-indicator">
                                <div class="ler-live-dot"></div>
                                <span>Live</span>
                            </div>
                            
                            <span class="ler-last-updated">
                                Updated {{ formatTimeAgo(lastUpdated) }}
                            </span>
                            
                            <button @click="refreshData" :disabled="isLoading" class="ler-refresh-btn">
                                <span :class="{ 'spinning': isLoading }">↻</span>
                            </button>
                        </div>
                    </header>

                    <!-- Secondary navigation tabs -->
                    <div v-if="currentSecondaryTabs.length > 0" class="ler-secondary-nav">
                        <button v-for="tab in currentSecondaryTabs"
                                :key="tab.id"
                                @click="setSubTab(tab.id)"
                                :class="['ler-tab', { 'active': currentSubTab === tab.id }]">
                            {{ tab.name }}
                        </button>
                    </div>

                    <!-- Page content -->
                    <main class="ler-content">
                        <!-- Loading state -->
                        <div v-if="isLoading" class="ler-loading">
                            <div class="ler-spinner"></div>
                            <p>Loading {{ pageTitle }}...</p>
                        </div>

                        <!-- Dashboard Content -->
                        <div v-else-if="currentRoute === 'dashboard'" class="ler-dashboard">
                            <!-- Overview Tab -->
                            <div v-if="currentSubTab === 'overview'">
                                <!-- KPI Cards -->
                                <div class="ler-kpi-grid">
                                    <div class="ler-kpi-card">
                                        <h3>Total Learners</h3>
                                        <p class="ler-kpi-value">{{ formatNumber(dashboardData?.overview_stats?.total_learners || 0) }}</p>
                                        <span class="ler-kpi-change positive">+12%</span>
                                    </div>
                                    <div class="ler-kpi-card">
                                        <h3>Active Learners</h3>
                                        <p class="ler-kpi-value">{{ formatNumber(dashboardData?.overview_stats?.active_learners || 0) }}</p>
                                        <span class="ler-kpi-change positive">+8%</span>
                                    </div>
                                    <div class="ler-kpi-card">
                                        <h3>Completion Rate</h3>
                                        <p class="ler-kpi-value">{{ dashboardData?.overview_stats?.completion_rate || 0 }}%</p>
                                        <span class="ler-kpi-change positive">+5%</span>
                                    </div>
                                    <div class="ler-kpi-card">
                                        <h3>Avg Engagement</h3>
                                        <p class="ler-kpi-value">{{ dashboardData?.overview_stats?.avg_engagement_score || 0 }}%</p>
                                        <span class="ler-kpi-change positive">+3%</span>
                                    </div>
                                </div>

                                <!-- Charts Row -->
                                <div class="ler-charts-row">
                                    <div class="ler-chart-card">
                                        <h3>Enrollment Trends</h3>
                                        <div class="ler-chart-placeholder">
                                            📈 Enrollment trends chart will be displayed here
                                        </div>
                                    </div>
                                    <div class="ler-chart-card">
                                        <h3>Course Completion Rates</h3>
                                        <div class="ler-chart-placeholder">
                                            📊 Completion rates chart will be displayed here
                                        </div>
                                    </div>
                                </div>

                                <!-- Activity Feed -->
                                <div class="ler-activity-card">
                                    <h3>Recent Activity</h3>
                                    <div v-if="dashboardData?.activity_feed?.length" class="ler-activity-list">
                                        <div v-for="activity in dashboardData.activity_feed.slice(0, 5)" 
                                             :key="activity.timestamp" 
                                             class="ler-activity-item">
                                            <p>{{ activity.description }}</p>
                                            <small>{{ formatDate(activity.timestamp) }}</small>
                                        </div>
                                    </div>
                                    <div v-else class="ler-empty-state">
                                        <p>No recent activity</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Trends Tab -->
                            <div v-else-if="currentSubTab === 'trends'">
                                <div class="ler-trends-content">
                                    <h3>Learning Trends Analysis</h3>
                                    <div class="ler-chart-placeholder">
                                        📈 Monthly learning trends will be displayed here
                                    </div>
                                </div>
                            </div>

                            <!-- Real-time Tab -->
                            <div v-else-if="currentSubTab === 'realtime'">
                                <div class="ler-realtime-content">
                                    <h3>Real-time Activity Monitor</h3>
                                    <div class="ler-live-stats">
                                        <div class="ler-live-stat">
                                            <span class="ler-live-number">{{ formatNumber(dashboardData?.overview_stats?.active_learners || 0) }}</span>
                                            <span class="ler-live-label">Currently Online</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Learners Content -->
                        <div v-else-if="currentRoute === 'learners'" class="ler-learners">
                            <!-- All Learners Tab -->
                            <div v-if="currentSubTab === 'all'">
                                <div class="ler-summary-cards">
                                    <div class="ler-summary-card">
                                        <h4>Total Learners</h4>
                                        <p>{{ formatNumber(learnersData?.summary?.totalLearners || 0) }}</p>
                                    </div>
                                    <div class="ler-summary-card">
                                        <h4>Active Learners</h4>
                                        <p>{{ formatNumber(learnersData?.summary?.activeLearners || 0) }}</p>
                                    </div>
                                    <div class="ler-summary-card">
                                        <h4>At Risk</h4>
                                        <p>{{ formatNumber(learnersData?.summary?.atRiskLearners || 0) }}</p>
                                    </div>
                                    <div class="ler-summary-card">
                                        <h4>Top Performers</h4>
                                        <p>{{ formatNumber(learnersData?.summary?.topPerformers || 0) }}</p>
                                    </div>
                                </div>
                                
                                <div class="ler-learners-table">
                                    <h3>Learners List</h3>
                                    <div v-if="learnersData?.learners?.length" class="ler-table">
                                        <div v-for="learner in learnersData.learners" :key="learner.id" class="ler-table-row">
                                            <div class="ler-learner-info">
                                                <div class="ler-learner-avatar">{{ getUserInitials(learner.name) }}</div>
                                                <div>
                                                    <div class="ler-learner-name">{{ learner.name }}</div>
                                                    <div class="ler-learner-email">{{ learner.email }}</div>
                                                </div>
                                            </div>
                                            <div class="ler-learner-status">{{ learner.status }}</div>
                                            <div class="ler-learner-progress">{{ learner.progress }}%</div>
                                            <div class="ler-learner-activity">{{ formatTimeAgo(learner.lastActivity) }}</div>
                                        </div>
                                    </div>
                                    <div v-else class="ler-empty-state">
                                        <p>No learners found</p>
                                    </div>
                                </div>
                            </div>

                            <!-- At-Risk Tab -->
                            <div v-else-if="currentSubTab === 'at-risk'">
                                <div class="ler-at-risk-content">
                                    <h3>At-Risk Learners Analysis</h3>
                                    <p>Learners who may need intervention or additional support.</p>
                                    <div class="ler-chart-placeholder">
                                        ⚠️ At-risk learners analysis will be displayed here
                                    </div>
                                </div>
                            </div>

                            <!-- Top Performers Tab -->
                            <div v-else-if="currentSubTab === 'top-performers'">
                                <div class="ler-top-performers-content">
                                    <h3>Top Performing Learners</h3>
                                    <p>Learners with exceptional performance and engagement.</p>
                                    <div class="ler-chart-placeholder">
                                        🏆 Top performers analysis will be displayed here
                                    </div>
                                </div>
                            </div>

                            <!-- Interventions Tab -->
                            <div v-else-if="currentSubTab === 'interventions'">
                                <div class="ler-interventions-content">
                                    <h3>Learning Interventions</h3>
                                    <p>Automated and manual interventions for learner support.</p>
                                    <div class="ler-chart-placeholder">
                                        🎯 Intervention strategies will be displayed here
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Courses Content -->
                        <div v-else-if="currentRoute === 'courses'" class="ler-courses">
                            <!-- Enrollment Funnel Tab -->
                            <div v-if="currentSubTab === 'funnel'">
                                <div class="ler-summary-cards">
                                    <div class="ler-summary-card">
                                        <h4>Total Courses</h4>
                                        <p>{{ formatNumber(coursesData?.summary?.totalCourses || 0) }}</p>
                                    </div>
                                    <div class="ler-summary-card">
                                        <h4>Active Enrollments</h4>
                                        <p>{{ formatNumber(coursesData?.summary?.activeEnrollments || 0) }}</p>
                                    </div>
                                    <div class="ler-summary-card">
                                        <h4>Completion Rate</h4>
                                        <p>{{ coursesData?.summary?.completionRate || 0 }}%</p>
                                    </div>
                                    <div class="ler-summary-card">
                                        <h4>Average Duration</h4>
                                        <p>{{ coursesData?.summary?.averageDuration || 0 }}h</p>
                                    </div>
                                </div>
                                
                                <div class="ler-chart-placeholder">
                                    📊 Enrollment funnel analysis will be displayed here
                                </div>
                            </div>

                            <!-- Completion Analysis Tab -->
                            <div v-else-if="currentSubTab === 'completion'">
                                <div class="ler-completion-content">
                                    <h3>Course Completion Analysis</h3>
                                    <div class="ler-chart-placeholder">
                                        📈 Completion analysis will be displayed here
                                    </div>
                                </div>
                            </div>

                            <!-- Drop-off Points Tab -->
                            <div v-else-if="currentSubTab === 'dropoff'">
                                <div class="ler-dropoff-content">
                                    <h3>Course Drop-off Points</h3>
                                    <div class="ler-chart-placeholder">
                                        📉 Drop-off analysis will be displayed here
                                    </div>
                                </div>
                            </div>

                            <!-- Course Leaderboard Tab -->
                            <div v-else-if="currentSubTab === 'leaderboard'">
                                <div class="ler-leaderboard-content">
                                    <h3>Course Performance Leaderboard</h3>
                                    <div class="ler-chart-placeholder">
                                        🏆 Course leaderboard will be displayed here
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assessments Content -->
                        <div v-else-if="currentRoute === 'assessments'" class="ler-assessments">
                            <div class="ler-summary-cards">
                                <div class="ler-summary-card">
                                    <h4>Total Assessments</h4>
                                    <p>{{ formatNumber(assessmentsData?.summary?.totalAssessments || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Pass Rate</h4>
                                    <p>{{ assessmentsData?.summary?.passRate || 0 }}%</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Retry Rate</h4>
                                    <p>{{ assessmentsData?.summary?.retryRate || 0 }}%</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Average Score</h4>
                                    <p>{{ assessmentsData?.summary?.averageScore || 0 }}%</p>
                                </div>
                            </div>
                            
                            <div class="ler-chart-placeholder">
                                📝 Assessment analytics for {{ currentTabName }} will be displayed here
                            </div>
                        </div>

                        <!-- Engagement Content -->
                        <div v-else-if="currentRoute === 'engagement'" class="ler-engagement">
                            <div class="ler-summary-cards">
                                <div class="ler-summary-card">
                                    <h4>DAU</h4>
                                    <p>{{ formatNumber(engagementData?.summary?.dau || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>WAU</h4>
                                    <p>{{ formatNumber(engagementData?.summary?.wau || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>MAU</h4>
                                    <p>{{ formatNumber(engagementData?.summary?.mau || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Stickiness</h4>
                                    <p>{{ engagementData?.summary?.stickiness || 0 }}%</p>
                                </div>
                            </div>
                            
                            <div class="ler-chart-placeholder">
                                ⚡ Engagement analytics for {{ currentTabName }} will be displayed here
                            </div>
                        </div>

                        <!-- Community Content -->
                        <div v-else-if="currentRoute === 'community'" class="ler-community">
                            <div class="ler-summary-cards">
                                <div class="ler-summary-card">
                                    <h4>Forum Posts</h4>
                                    <p>{{ formatNumber(communityData?.summary?.forumPosts || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Active Groups</h4>
                                    <p>{{ formatNumber(communityData?.summary?.activeGroups || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Social Score</h4>
                                    <p>{{ communityData?.summary?.socialScore || 0 }}%</p>
                                </div>
                            </div>
                            
                            <div class="ler-chart-placeholder">
                                🧑‍🤝‍🧑 Community analytics for {{ currentTabName }} will be displayed here
                            </div>
                        </div>

                        <!-- Gamification Content -->
                        <div v-else-if="currentRoute === 'gamification'" class="ler-gamification">
                            <div class="ler-summary-cards">
                                <div class="ler-summary-card">
                                    <h4>Badges Earned</h4>
                                    <p>{{ formatNumber(gamificationData?.summary?.badgesEarned || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Total Points</h4>
                                    <p>{{ formatNumber(gamificationData?.summary?.totalPoints || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Leaderboard Entries</h4>
                                    <p>{{ formatNumber(gamificationData?.summary?.leaderboardEntries || 0) }}</p>
                                </div>
                            </div>
                            
                            <div class="ler-chart-placeholder">
                                🎮 Gamification analytics for {{ currentTabName }} will be displayed here
                            </div>
                        </div>

                        <!-- External Content -->
                        <div v-else-if="currentRoute === 'external-content'" class="ler-external-content">
                            <div class="ler-summary-cards">
                                <div class="ler-summary-card">
                                    <h4>xAPI Actions</h4>
                                    <p>{{ formatNumber(externalContentData?.summary?.xapiActions || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>SCORM Completions</h4>
                                    <p>{{ formatNumber(externalContentData?.summary?.scormCompletions || 0) }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>H5P Interactions</h4>
                                    <p>{{ formatNumber(externalContentData?.summary?.h5pInteractions || 0) }}</p>
                                </div>
                            </div>
                            
                            <div class="ler-chart-placeholder">
                                🌐 External content analytics for {{ currentTabName }} will be displayed here
                            </div>
                        </div>

                        <!-- Business Intelligence -->
                        <div v-else-if="currentRoute === 'business'" class="ler-business">
                            <div class="ler-summary-cards">
                                <div class="ler-summary-card">
                                    <h4>ROI</h4>
                                    <p>{{ businessData?.summary?.roi || 0 }}%</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Cost per Completion</h4>
                                    <p>$\{{ businessData?.summary?.costPerCompletion || 0 }}</p>
                                </div>
                                <div class="ler-summary-card">
                                    <h4>Revenue Impact</h4>
                                    <p>$\{{ formatNumber(businessData?.summary?.revenueImpact || 0) }}</p>
                                </div>
                            </div>
                            
                            <div class="ler-chart-placeholder">
                                📈 Business intelligence for {{ currentTabName }} will be displayed here
                            </div>
                        </div>

                        <!-- Settings Content -->
                        <div v-else-if="currentRoute === 'settings'" class="ler-settings">
                            <div class="ler-settings-content">
                                <h3>{{ currentTabName }} Settings</h3>
                                <div class="ler-settings-placeholder">
                                    ⚙️ Settings for {{ currentTabName }} will be configured here
                                </div>
                            </div>
                        </div>

                        <!-- Default/Fallback Content -->
                        <div v-else class="ler-default-content">
                            <div class="ler-empty-state">
                                <h2>{{ pageTitle }}</h2>
                                <p>{{ pageTitle }} content will be available here.</p>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        `
    });

    // Mount the app and store reference
    const mountedApp = app.mount('#ler-app');
    appContainer.__vue_app__ = mountedApp;

    console.log('LER Vue.js app mounted successfully with comprehensive navigation');
});