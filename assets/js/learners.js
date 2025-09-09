/**
 * Learners Page JavaScript
 * Chart configurations and interactive functionality
 */

// Chart Color Schemes
const LerLearnersCharts = {
    // Color schemes for charts
    chartColors: {
        orange: {
            primary: 'rgba(249, 115, 22, 0.8)',
            secondary: 'rgba(0, 0, 0, 0.8)',
            primaryBorder: 'rgba(249, 115, 22, 1)',
            secondaryBorder: 'rgba(0, 0, 0, 1)'
        },
        jobProfile: [
            '#60A5FA', // Blue
            '#34D399', // Green  
            '#FBBF24', // Yellow
            '#F87171', // Red
            '#A78BFA', // Purple
            '#FB7185', // Pink
            '#F97316', // Orange
            '#10B981', // Emerald
            '#8B5CF6', // Violet
            '#06B6D4', // Cyan
            '#84CC16', // Lime
            '#F59E0B', // Amber
            '#EF4444', // Rose
            '#6366F1', // Indigo
            '#14B8A6', // Teal
            '#EC4899', // Pink
            '#22C55E', // Green
            '#3B82F6'  // Blue
        ]
    },

    // Chart instances
    jobProfileChart: null,
    enrollmentTrendsChart: null,
    enrollmentChart: null,
    organizationChart: null,
    worldMap: null,

    // Get basic chart configuration without data
    getBasicChartConfig: function(options = {}) {
        const defaultOptions = {
            alternatingColors: true,
            colorScheme: 'orange',
            showLegend: false,
            tooltipSuffix: '',
            yAxisLabel: '',
            animation: true
        };
        
        const config = { ...defaultOptions, ...options };
        
        return {
            type: 'bar',
            data: {
                labels: [],
                datasets: []
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: config.showLegend
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y + config.tooltipSuffix;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: config.yAxisLabel !== '',
                            text: config.yAxisLabel
                        }
                    }
                },
                animation: {
                    duration: config.animation ? 800 : 0
                }
            }
        };
    },

    // Get standard bar chart configuration
    getBarChartConfig: function(data, labels, options = {}) {
        const defaultOptions = {
            alternatingColors: true,
            colorScheme: 'orange',
            showLegend: false,
            tooltipSuffix: '',
            yAxisLabel: '',
            animation: true
        };
        
        const config = { ...defaultOptions, ...options };
        const colors = this.chartColors[config.colorScheme];
        
        // Create color arrays
        let backgroundColors, borderColors;
        
        if (config.alternatingColors) {
            backgroundColors = data.map((_, index) => 
                index % 2 === 0 ? colors.primary : colors.secondary
            );
            borderColors = data.map((_, index) => 
                index % 2 === 0 ? colors.primaryBorder : colors.secondaryBorder
            );
        } else {
            backgroundColors = data.map(() => colors.primary);
            borderColors = data.map(() => colors.primaryBorder);
        }
        
        return {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: config.yAxisLabel,
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 0,
                    borderRadius: 6,
                    borderSkipped: false,
                    barThickness: 'flex',
                    maxBarThickness: 40,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 20,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                },
                plugins: {
                    legend: {
                        display: config.showLegend
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.9)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: 'rgba(249, 115, 22, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title: function(context) {
                                return context[0].label;
                            },
                            label: function(context) {
                                return context.parsed.y + config.tooltipSuffix;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            maxRotation: 0
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            lineWidth: 1
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            stepSize: 1
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: config.animation ? {
                    duration: 800,
                    easing: 'easeOutQuart'
                } : false
            }
        };
    },

    // Get horizontal bar chart configuration for organization distribution
    getHorizontalBarChartConfig: function(data, labels, options = {}) {
        const defaultOptions = {
            colorScheme: 'orange',
            showLegend: false,
            tooltipSuffix: ' learners',
            maxDisplayItems: 10
        };
        
        const config = { ...defaultOptions, ...options };
        
        // Limit data to top items
        const limitedData = data.slice(0, config.maxDisplayItems);
        const limitedLabels = labels.slice(0, config.maxDisplayItems);
        
        // Use alternating colors from the orange scheme
        const colors = limitedData.map((_, index) => {
            return index % 2 === 0 ? 
                this.chartColors.orange.primary : 
                this.chartColors.orange.secondary;
        });
        
        return {
            type: 'bar',
            data: {
                labels: limitedLabels,
                datasets: [{
                    label: 'Learners',
                    data: limitedData,
                    backgroundColor: colors,
                    borderColor: colors.map(color => 
                        color === this.chartColors.orange.primary ? 
                        this.chartColors.orange.primaryBorder : 
                        this.chartColors.orange.secondaryBorder
                    ),
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y', // This makes it horizontal
                plugins: {
                    legend: {
                        display: config.showLegend
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.9)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: 'rgba(249, 115, 22, 0.5)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title: function(context) {
                                return context[0].label;
                            },
                            label: function(context) {
                                return context.parsed.x + config.tooltipSuffix;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            lineWidth: 1
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            stepSize: 1
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            maxRotation: 0
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 800,
                    easing: 'easeOutQuart'
                }
            }
        };
    },

    // Initialize enrollment trends chart (copied from dashboard.php)
    initEnrollmentTrendsChart: function() {
        // Initialize enrollment trends with server data
        if (window.lerLearnersData && window.lerLearnersData.enrollmentData) {
            console.log('Calling updateEnrollmentTrends with:', window.lerLearnersData.enrollmentData);
            this.updateEnrollmentTrends(window.lerLearnersData.enrollmentData);
        }

        // Setup period selector
        this.setupEnrollmentPeriodSelector();
    },

    // Update enrollment trends chart (copied from dashboard.php)
    updateEnrollmentTrends: function(trends) {
        console.log('updateEnrollmentTrends called with:', trends);
        const chartContainer = document.getElementById('enrollment-trends-chart');
        if (!chartContainer) {
            console.error('Chart container not found: enrollment-trends-chart');
            return;
        }
        if (!trends) {
            console.warn('No trends data provided');
            return;
        }
        if (!Array.isArray(trends)) {
            console.error('Trends data is not an array:', trends);
            return;
        }
        console.log('Chart container found, proceeding with chart creation');

        // Destroy existing chart if it exists
        if (this.enrollmentChart) {
            this.enrollmentChart.destroy();
        }

        // Prepare data
        const labels = trends.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('en-US', { 
                month: 'short', 
                day: 'numeric' 
            });
        });

        const enrollmentData = trends.map(item => item.enrollments || 0);

        // Create chart using the new helper function
        const chartConfig = this.getBarChartConfig(enrollmentData, labels, {
            tooltipSuffix: ' new enrollments',
            yAxisLabel: 'New Enrollments'
        });

        this.enrollmentChart = new Chart(chartContainer, chartConfig);
        
        // Add loaded class for animation
        const chartCard = chartContainer.closest('.ler-chart-card');
        if (chartCard) {
            chartCard.classList.add('loaded');
        }
    },

    // Setup enrollment period selector (copied from dashboard.php)
    setupEnrollmentPeriodSelector: function() {
        const periodSelect = document.getElementById('enrollment-period');
        const customRange = document.getElementById('enrollment-custom-range');
        const applyButton = document.getElementById('enrollment-apply-range');

        if (!periodSelect || !customRange || !applyButton) return;

        // Handle period change
        periodSelect.addEventListener('change', (e) => {
            if (e.target.value === 'custom') {
                customRange.style.display = 'flex';
            } else {
                customRange.style.display = 'none';
                this.fetchEnrollmentTrends(e.target.value);
            }
        });

        // Handle custom range apply
        applyButton.addEventListener('click', () => {
            const startDate = document.getElementById('enrollment-start-date').value;
            const endDate = document.getElementById('enrollment-end-date').value;
            
            if (startDate && endDate) {
                this.fetchEnrollmentTrends('custom', startDate, endDate);
            }
        });
    },

    // Fetch enrollment trends data (copied from dashboard.php)
    fetchEnrollmentTrends: function(period, startDate = null, endDate = null) {
        console.log('Fetching enrollment trends for period:', period, startDate, endDate);
        
        // Show loading state
        const chartContainer = document.getElementById('enrollment-trends-chart');
        if (chartContainer) {
            chartContainer.style.opacity = '0.5';
        }
        
        // Prepare AJAX data
        const ajaxData = {
            action: 'ler_get_enrollment_trends',
            period: period,
            nonce: window.lerLearnersData.nonce
        };
        
        if (period === 'custom' && startDate && endDate) {
            ajaxData.start_date = startDate;
            ajaxData.end_date = endDate;
        }
        
        // Make AJAX request
        fetch(ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(ajaxData)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Enrollment trends AJAX response:', data);
            
            if (data.success && data.data) {
                this.updateEnrollmentTrends(data.data);
            } else {
                console.error('Failed to fetch enrollment trends:', data);
            }
            
            // Remove loading state
            if (chartContainer) {
                chartContainer.style.opacity = '1';
            }
        })
        .catch(error => {
            console.error('Error fetching enrollment trends:', error);
            
            // Remove loading state
            if (chartContainer) {
                chartContainer.style.opacity = '1';
            }
        });
    },

    // Update country statistics (copied from dashboard.php)
    updateCountryStats: function(countryDistribution) {
        // Update total countries
        const totalCountriesEl = document.getElementById('total-countries');
        if (totalCountriesEl) {
            totalCountriesEl.textContent = countryDistribution.length;
        }
        
        // Update top country  
        const topCountryEl = document.getElementById('top-country');
        if (topCountryEl && countryDistribution.length > 0) {
            topCountryEl.textContent = countryDistribution[0].country;
        }
        
        // Update total with location
        const totalWithLocationEl = document.getElementById('total-with-location');
        if (totalWithLocationEl) {
            const total = countryDistribution.reduce((sum, country) => {
                return sum + (country.count || country.user_count || 0);
            }, 0);
            totalWithLocationEl.textContent = total;
        }
    },

    // Fetch real-time country data
    fetchCountryData: function(period = '30d') {
        console.log('Fetching country data for period:', period);
        
        // Show loading state
        const container = document.getElementById('country-distribution');
        if (container) {
            container.style.opacity = '0.5';
        }
        
        // Make API request using REST endpoint
        fetch(`${wpApiSettings.root}ler/v1/learners-by-country?period=${period}`, {
            method: 'GET',
            headers: {
                'X-WP-Nonce': wpApiSettings.nonce
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Country data API response:', data);
            
            if (data.success && data.data) {
                // Update world map with new data
                if (this.worldMap) {
                    const countryData = {};
                    data.data.forEach(country => {
                        const count = country.count || country.user_count || 0;
                        countryData[country.country] = count;
                    });
                    
                    this.worldMap.updateData(countryData);
                    this.updateCountryStats(data.data);
                }
            } else {
                console.error('Failed to fetch country data:', data);
            }
            
            // Remove loading state
            if (container) {
                container.style.opacity = '1';
            }
        })
        .catch(error => {
            console.error('Error fetching country data:', error);
            
            // Remove loading state
            if (container) {
                container.style.opacity = '1';
            }
        });
    },

    // Initialize Job Profile Chart
    initJobProfileChart: function() {
        const jobProfileCtx = document.getElementById('jobProfileChart');
        console.log('Job Profile Chart Element:', jobProfileCtx);
        console.log('Job Profile Data:', window.lerLearnersData.jobProfileDistribution);
        
        if (!jobProfileCtx) {
            console.error('Job Profile Chart canvas element not found');
            return;
        }

        const jobData = window.lerLearnersData.jobProfileDistribution || [];
        console.log('Processing job data:', jobData);
        
        if (jobData.length === 0) {
            console.warn('No job profile data available');
            jobProfileCtx.parentElement.innerHTML = '<div class="ler-chart-no-data"><i class="fas fa-info-circle"></i>No job profile data available</div>';
            return;
        }
        
        try {
            const chart = new Chart(jobProfileCtx, {
                type: 'doughnut',
                data: {
                    labels: jobData.map(item => item.job_role),
                    datasets: [{
                        data: jobData.map(item => item.percentage),
                        backgroundColor: this.chartColors.jobProfile.slice(0, jobData.length),
                        borderWidth: 0,
                        hoverBorderWidth: 2,
                        hoverBorderColor: '#ffffff'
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
                                padding: 15,
                                font: {
                                    size: 11
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const dataset = data.datasets[0];
                                            const percentage = dataset.data[i];
                                            const count = jobData[i] ? jobData[i].count : 0;
                                            
                                            return {
                                                text: `${label} ${percentage}%`,
                                                fillStyle: dataset.backgroundColor[i],
                                                strokeStyle: dataset.backgroundColor[i],
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const jobInfo = jobData[context.dataIndex];
                                    return `${context.label}: ${jobInfo.count} learners (${context.parsed}%)`;
                                }
                            }
                        }
                    },
                    cutout: '50%'
                }
            });
            console.log('Job Profile Chart created successfully:', chart);
        } catch (error) {
            console.error('Error creating job profile chart:', error);
        }
    },

    // Initialize Other Charts
    initOtherCharts: function() {
        // Progress Chart
        const progressCtx = document.getElementById('progressChart');
        if (progressCtx) {
            new Chart(progressCtx, {
                type: 'bar',
                data: {
                    labels: ['0-25%', '26-50%', '51-75%', '76-100%'],
                    datasets: [{
                        label: 'Learners',
                        data: [120, 85, 65, 230],
                        backgroundColor: 'rgba(59, 130, 246, 0.8)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // Engagement Chart
        const engagementCtx = document.getElementById('engagementChart');
        if (engagementCtx) {
            new Chart(engagementCtx, {
                type: 'radar',
                data: {
                    labels: ['Forum Posts', 'Assignments', 'Quiz Attempts', 'Video Views', 'Downloads'],
                    datasets: [{
                        label: 'This Month',
                        data: [85, 70, 90, 95, 60],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.2)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }

        // Performance Distribution Chart
        const performanceCtx = document.getElementById('performanceChart');
        if (performanceCtx) {
            new Chart(performanceCtx, {
                type: 'line',
                data: {
                    labels: ['0-20', '21-40', '41-60', '61-80', '81-100'],
                    datasets: [{
                        label: 'Score Distribution',
                        data: [5, 15, 25, 35, 20],
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    },

    // Initialize Organization Distribution Chart
    initOrganizationChart: function() {
        const organizationCtx = document.getElementById('organizationChart');
        console.log('Organization Chart Element:', organizationCtx);
        console.log('Organization Data:', window.lerLearnersData.organizationDistribution);
        
        if (!organizationCtx) {
            console.error('Organization Chart canvas element not found');
            return;
        }

        const orgData = window.lerLearnersData.organizationDistribution || [];
        console.log('Processing organization data:', orgData);
        
        if (orgData.length === 0) {
            console.warn('No organization data available');
            organizationCtx.parentElement.innerHTML = '<div class="ler-chart-no-data"><i class="fas fa-info-circle"></i>No organization data available</div>';
            return;
        }
        
        try {
            // Prepare data for horizontal bar chart
            const labels = orgData.map(item => item.organization);
            const counts = orgData.map(item => item.count);
            
            const chartConfig = this.getHorizontalBarChartConfig(counts, labels, {
                tooltipSuffix: ' learners',
                maxDisplayItems: 10
            });

            this.organizationChart = new Chart(organizationCtx, chartConfig);
            
            // Add loaded class for animation
            const chartCard = organizationCtx.closest('.ler-chart-card');
            if (chartCard) {
                chartCard.classList.add('loaded');
            }
            
            console.log('Organization chart initialized successfully');
        } catch (error) {
            console.error('Error initializing organization chart:', error);
            organizationCtx.parentElement.innerHTML = '<div class="ler-chart-no-data"><i class="fas fa-exclamation-triangle"></i>Error loading organization chart</div>';
        }
    },

    // Initialize all charts
    init: function() {
        console.log('Initializing Learners Charts...');
        this.initEnrollmentTrendsChart();
        this.initJobProfileChart();
        this.initOrganizationChart();
        this.initOtherCharts();
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Learners page initialized');
    console.log('Available data:', window.lerLearnersData);
    
    // Initialize charts
    LerLearnersCharts.init();
    
    // Initialize world map (copied from dashboard.php approach)
    if (typeof LERWorldMap !== 'undefined') {
        // Prepare country data for world map
        let countryData = {};
        if (window.lerLearnersData && window.lerLearnersData.countryDistribution) {
            // Convert PHP array format to JavaScript object
            window.lerLearnersData.countryDistribution.forEach(country => {
                // Handle both 'count' and 'user_count' field names
                const count = country.count || country.user_count || 0;
                countryData[country.country] = count;
            });
        }
        
        console.log('Country data for world map:', countryData);
        
        // Initialize world map with dashboard container ID
        try {
            LerLearnersCharts.worldMap = new LERWorldMap('country-distribution', countryData);
            console.log('World map initialized successfully');
            
            // Update stats after map initialization
            LerLearnersCharts.updateCountryStats(window.lerLearnersData.countryDistribution || []);
        } catch (error) {
            console.error('Error initializing world map:', error);
        }
    } else {
        console.error('LERWorldMap class not found. Make sure world-map.js is loaded.');
    }

    // Initialize Learners Table
    LerLearnersTable.init();
});

/**
 * Learners Table Management
 */
const LerLearnersTable = {
    currentSort: { column: 'id', direction: 'desc' },
    searchTerm: '',

    // Initialize table functionality
    init: function() {
        this.initSearch();
        this.initSorting();
        this.initViewDetails();
        this.initExport();
        console.log('Learners table initialized');
    },

    // Initialize search functionality
    initSearch: function() {
        const searchInput = document.getElementById('learners-search');
        if (!searchInput) return;

        let searchTimeout;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.searchTerm = e.target.value.toLowerCase().trim();
                this.filterTable();
            }, 300);
        });
    },

    // Initialize table sorting
    initSorting: function() {
        const sortableHeaders = document.querySelectorAll('.ler-table-th.sortable');
        
        sortableHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const column = header.dataset.sort;
                
                // Update sort direction
                if (this.currentSort.column === column) {
                    this.currentSort.direction = this.currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    this.currentSort.column = column;
                    this.currentSort.direction = 'asc';
                }

                // Update header indicators
                this.updateSortIndicators();
                
                // Sort table
                this.sortTable(column, this.currentSort.direction);
            });
        });
    },

    // Initialize view details functionality
    initViewDetails: function() {
        const viewButtons = document.querySelectorAll('.view-details-btn');
        
        viewButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const learnerId = button.dataset.learnerId;
                this.showLearnerDetails(learnerId);
            });
        });
    },

    // Initialize export functionality
    initExport: function() {
        const exportBtn = document.getElementById('export-learners');
        if (!exportBtn) return;

        exportBtn.addEventListener('click', () => {
            this.exportTableData();
        });
    },

    // Filter table based on search term
    filterTable: function() {
        const tableRows = document.querySelectorAll('.ler-table-row:not(.ler-no-data)');
        let visibleCount = 0;

        tableRows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const isVisible = this.searchTerm === '' || rowText.includes(this.searchTerm);
            
            row.style.display = isVisible ? '' : 'none';
            if (isVisible) visibleCount++;
        });

        // Show/hide no results message
        this.toggleNoResultsMessage(visibleCount === 0 && this.searchTerm !== '');
    },

    // Sort table by column
    sortTable: function(column, direction) {
        const tbody = document.querySelector('.ler-table tbody');
        const rows = Array.from(tbody.querySelectorAll('.ler-table-row:not(.ler-no-data)'));

        rows.sort((a, b) => {
            let aValue, bValue;

            switch (column) {
                case 'id':
                    aValue = parseInt(a.dataset.learnerId);
                    bValue = parseInt(b.dataset.learnerId);
                    break;
                case 'username':
                    aValue = a.querySelector('.ler-learner-username').textContent.trim();
                    bValue = b.querySelector('.ler-learner-username').textContent.trim();
                    break;
                case 'first_name':
                    aValue = a.querySelector('.ler-learner-firstname').textContent.trim();
                    bValue = b.querySelector('.ler-learner-firstname').textContent.trim();
                    break;
                case 'last_name':
                    aValue = a.querySelector('.ler-learner-lastname').textContent.trim();
                    bValue = b.querySelector('.ler-learner-lastname').textContent.trim();
                    break;
                case 'email':
                    aValue = a.querySelector('.ler-learner-email').textContent.trim();
                    bValue = b.querySelector('.ler-learner-email').textContent.trim();
                    break;
                default:
                    return 0;
            }

            // Handle empty values
            if (aValue === '-' || aValue === '') aValue = '';
            if (bValue === '-' || bValue === '') bValue = '';

            // Compare values
            if (typeof aValue === 'number' && typeof bValue === 'number') {
                return direction === 'asc' ? aValue - bValue : bValue - aValue;
            } else {
                aValue = String(aValue).toLowerCase();
                bValue = String(bValue).toLowerCase();
                
                if (direction === 'asc') {
                    return aValue.localeCompare(bValue);
                } else {
                    return bValue.localeCompare(aValue);
                }
            }
        });

        // Re-append sorted rows
        rows.forEach(row => tbody.appendChild(row));
    },

    // Update sort indicators in headers
    updateSortIndicators: function() {
        const headers = document.querySelectorAll('.ler-table-th.sortable');
        
        headers.forEach(header => {
            const icon = header.querySelector('i');
            header.classList.remove('sorted');
            
            if (header.dataset.sort === this.currentSort.column) {
                header.classList.add('sorted');
                icon.className = this.currentSort.direction === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
            } else {
                icon.className = 'fas fa-sort';
            }
        });
    },

    // Show learner details modal
    showLearnerDetails: function(learnerId) {
        // This will be implemented when we create the modal
        console.log('Showing details for learner:', learnerId);
        
        // For now, show an alert - this will be replaced with a proper modal
        alert(`Learner Details Modal will be implemented next.\nLearner ID: ${learnerId}`);
    },

    // Export table data
    exportTableData: function() {
        const tableData = this.getTableData();
        const csv = this.convertToCSV(tableData);
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        
        const a = document.createElement('a');
        a.href = url;
        a.download = `learners-export-${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    },

    // Get current table data
    getTableData: function() {
        const rows = document.querySelectorAll('.ler-table-row:not(.ler-no-data)');
        const data = [];

        rows.forEach(row => {
            if (row.style.display !== 'none') {
                data.push({
                    id: row.querySelector('.ler-learner-id').textContent.trim(),
                    username: row.querySelector('.ler-learner-username').textContent.trim(),
                    firstName: row.querySelector('.ler-learner-firstname').textContent.trim(),
                    lastName: row.querySelector('.ler-learner-lastname').textContent.trim(),
                    email: row.querySelector('.ler-learner-email').textContent.trim(),
                    coursesEnrolled: row.querySelector('.ler-table-td:nth-child(6) .ler-course-count').textContent.trim(),
                    notStarted: row.querySelector('.ler-table-td:nth-child(7) .ler-course-count').textContent.trim(),
                    inProgress: row.querySelector('.ler-table-td:nth-child(8) .ler-course-count').textContent.trim(),
                    completed: row.querySelector('.ler-table-td:nth-child(9) .ler-course-count').textContent.trim()
                });
            }
        });

        return data;
    },

    // Convert data to CSV format
    convertToCSV: function(data) {
        const headers = ['ID', 'Username', 'First Name', 'Last Name', 'Email', 'Courses Enrolled', 'Not Started', 'In Progress', 'Completed'];
        let csv = headers.join(',') + '\n';

        data.forEach(row => {
            const values = [
                row.id,
                `"${row.username}"`,
                `"${row.firstName}"`,
                `"${row.lastName}"`,
                `"${row.email}"`,
                row.coursesEnrolled,
                row.notStarted,
                row.inProgress,
                row.completed
            ];
            csv += values.join(',') + '\n';
        });

        return csv;
    },

    // Toggle no results message
    toggleNoResultsMessage: function(show) {
        let noResultsRow = document.querySelector('.ler-table-row.ler-no-results');
        
        if (show && !noResultsRow) {
            const tbody = document.querySelector('.ler-table tbody');
            noResultsRow = document.createElement('tr');
            noResultsRow.className = 'ler-table-row ler-no-results';
            noResultsRow.innerHTML = `
                <td colspan="10" class="ler-table-td ler-text-center">
                    <div class="ler-empty-state">
                        <i class="fas fa-search fa-2x"></i>
                        <p>No learners found matching your search</p>
                    </div>
                </td>
            `;
            tbody.appendChild(noResultsRow);
        } else if (!show && noResultsRow) {
            noResultsRow.remove();
        }
    }
};
