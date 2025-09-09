/**
 * LearnDash Enhanced Reporting Styles
 * FluentSMTP-style TailAdmin-inspired CSS
 * Enhanced with comprehensive navigation and layout
 * Modern Bar Chart Design with Orange & Black Theme
 */

/* Colors - TailAdmin compatible */
:root {
  --ler-primary: #3C50E0;
  --ler-secondary: #80CAEE;
  --ler-body: #637381;
  --ler-body-dark: #8A99AF;
  --ler-meta-1: #AEB7C0;
  --ler-meta-2: #64748B;
  --ler-whiten: #F1F5F9;
  --ler-whiter: #F8FAFC;
  --ler-meta-9: #8B5CF6;
  --ler-meta-10: #A855F7;
  --ler-danger: #DC2626;
  --ler-warning: #F59E0B;
  --ler-meta-8: #10B981;
  --ler-success: #10B981;

  /* Dark mode variables */
  --ler-boxdark: #24303F;
  --ler-boxdark-2: #1A222C;
  --ler-strokedark: #2E3A47;
  --ler-form-input: #1F2937;
}

/* Base styles */
.ler-app {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  line-height: 1.6;
  display: flex;
  min-height: calc(100vh - 32px); /* Account for WordPress admin bar */
  height: auto;
  background-color: #f8fafc;
  width: 100%;
  max-width: 100%;
}

/* Sidebar */
.ler-sidebar {
  width: 280px;
  background: white;
  border-right: 1px solid #e5e7eb;
  display: flex;
  flex-direction: column;
  position: fixed;
  left: 0;
  top: 0;
  height: 100vh;
  z-index: 50;
  transform: translateX(-100%);
  transition: transform 0.3s ease-in-out;
}

.ler-sidebar.open {
  transform: translateX(0);
}

.ler-sidebar-header {
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
  background: var(--ler-primary);
}

.ler-sidebar-header h1 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 700;
  color: white;
}

.ler-sidebar-nav {
  flex: 1;
  padding: 1rem 0;
  overflow-y: auto;
}

.ler-nav-item {
  display: flex;
  align-items: center;
  padding: 0.75rem 1.5rem;
  color: #6b7280;
  text-decoration: none;
  transition: all 0.2s;
  cursor: pointer;
  border: none;
  background: none;
  width: 100%;
  text-align: left;
}

.ler-nav-item:hover {
  background: #f3f4f6;
  color: var(--ler-primary);
}

.ler-nav-item.active {
  background: var(--ler-primary);
  color: white;
  box-shadow: 0 2px 4px rgba(60, 80, 224, 0.2);
}

.ler-nav-icon {
  margin-right: 0.75rem;
  font-size: 1.25rem;
}

.ler-nav-label {
  font-weight: 500;
  font-size: 0.875rem;
}

.ler-sidebar-footer {
  padding: 1rem 1.5rem;
  border-top: 1px solid #e5e7eb;
}

.ler-user-info {
  display: flex;
  align-items: center;
}

.ler-user-avatar {
  width: 2.5rem;
  height: 2.5rem;
  background: var(--ler-primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 0.875rem;
  margin-right: 0.75rem;
}

.ler-user-details {
  flex: 1;
}

.ler-user-name {
  font-weight: 600;
  font-size: 0.875rem;
  color: #1f2937;
  margin: 0;
}

.ler-user-email {
  font-size: 0.75rem;
  color: #6b7280;
  margin: 0;
}

/* Sidebar overlay for mobile */
.ler-sidebar-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 40;
}

/* Main content area */
.ler-main {
  flex: 1;
  display: flex;
  flex-direction: column;
  margin-left: 0;
  transition: margin-left 0.3s ease-in-out;
}

/* Header */
.ler-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  background: white;
  border-bottom: 1px solid #e5e7eb;
  position: sticky;
  top: 0;
  z-index: 30;
}

.ler-header-left {
  display: flex;
  align-items: center;
}

.ler-menu-toggle {
  background: none;
  border: none;
  font-size: 1.25rem;
  color: #6b7280;
  cursor: pointer;
  margin-right: 1rem;
  padding: 0.5rem;
  border-radius: 0.375rem;
  transition: background-color 0.2s;
}

.ler-menu-toggle:hover {
  background: #f3f4f6;
}

.ler-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #1f2937;
}

.ler-header-right {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.ler-theme-toggle {
  background: none;
  border: none;
  font-size: 1.25rem;
  cursor: pointer;
  padding: 0.5rem;
  border-radius: 0.375rem;
  transition: background-color 0.2s;
}

.ler-theme-toggle:hover {
  background: #f3f4f6;
}

.ler-live-indicator {
  display: flex;
  align-items: center;
  background: #dcfce7;
  color: #166534;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 500;
}

.ler-live-dot {
  width: 0.5rem;
  height: 0.5rem;
  background: #22c55e;
  border-radius: 50%;
  margin-right: 0.5rem;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.ler-last-updated {
  font-size: 0.875rem;
  color: #6b7280;
}

.ler-refresh-btn {
  background: none;
  border: 1px solid #d1d5db;
  padding: 0.5rem;
  border-radius: 0.375rem;
  cursor: pointer;
  color: #6b7280;
  transition: all 0.2s;
}

.ler-refresh-btn:hover {
  background: #f3f4f6;
  border-color: #9ca3af;
}

.ler-refresh-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.spinning {
  animation: ler-spin 1s linear infinite;
}

/* Secondary navigation */
.ler-secondary-nav {
  background: white;
  border-bottom: 1px solid #e5e7eb;
  padding: 0 1.5rem;
  display: flex;
  gap: 0;
  overflow-x: auto;
}

.ler-tab {
  background: none;
  border: none;
  padding: 1rem 1.5rem;
  font-weight: 500;
  font-size: 0.875rem;
  color: #6b7280;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
  white-space: nowrap;
}

.ler-tab:hover {
  color: var(--ler-primary);
}

.ler-tab.active {
  color: var(--ler-primary);
  border-bottom-color: var(--ler-primary);
}

/* Content area */
.ler-content {
  flex: 1;
  padding: 1.5rem;
  overflow-y: auto;
  overflow-x: hidden; /* Prevent horizontal scroll */
  background: #f8fafc;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

/* Space utilities */
.space-y-6 > * + * {
  margin-top: 1.5rem;
}

/* Loading state */
.ler-loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 3rem;
  color: #6b7280;
}

.ler-loading p {
  margin-top: 1rem;
  font-size: 0.875rem;
}

/* KPI Grid */
.ler-kpi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

/* 2-Column KPI Grid for Assessments */
.ler-kpi-grid-2col {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
  margin-bottom: 2rem;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .ler-kpi-grid-2col {
    grid-template-columns: 1fr;
  }
}

/* Enhanced KPI Card with Icons */
.ler-kpi-grid-2col .ler-kpi-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 1.75rem;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.ler-kpi-grid-2col .ler-kpi-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--ler-primary), var(--ler-secondary));
}

.ler-kpi-grid-2col .ler-kpi-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(60, 80, 224, 0.1);
  border-color: var(--ler-primary);
}

.kpi-icon {
  font-size: 2.5rem;
  width: 3.5rem;
  height: 3.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--ler-primary), var(--ler-secondary));
  border-radius: 50%;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(60, 80, 224, 0.2);
}

.kpi-content {
  flex: 1;
  min-width: 0;
}

.kpi-content h3 {
  margin: 0 0 0.5rem 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.ler-kpi-grid-2col .ler-kpi-value {
  font-size: 2rem;
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 0.25rem;
  line-height: 1.2;
}

.ler-kpi-grid-2col .ler-kpi-change {
  font-size: 0.875rem;
  font-weight: 600;
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  display: inline-block;
}

.ler-kpi-grid-2col .ler-kpi-change.positive {
  color: var(--ler-success);
  background: #dcfce7;
}

.ler-kpi-grid-2col .ler-kpi-change.negative {
  color: var(--ler-danger);
  background: #fee2e2;
}

.ler-kpi-grid-2col .ler-kpi-change.neutral {
  color: var(--ler-meta-2);
  background: #f1f5f9;
}

/* Assessment Filters Section */
.ler-filters-section {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.filters-row {
  display: flex;
  align-items: flex-end;
  gap: 1.5rem;
  flex-wrap: wrap;
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  min-width: 160px;
}

.filter-group label {
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.25rem;
}

.ler-select {
  padding: 0.75rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  background: white;
  font-size: 0.875rem;
  color: #374151;
  transition: border-color 0.2s, box-shadow 0.2s;
  cursor: pointer;
}

.ler-select:focus {
  outline: none;
  border-color: var(--ler-primary);
  box-shadow: 0 0 0 3px rgba(60, 80, 224, 0.1);
}

.ler-btn-outline {
  padding: 0.75rem 1.5rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  background: white;
  color: #374151;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.ler-btn-outline:hover {
  border-color: var(--ler-primary);
  color: var(--ler-primary);
  background: #f8fafc;
}

@media (max-width: 768px) {
  .filters-row {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-group {
    min-width: 100%;
  }
}

.ler-kpi-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  transition: transform 0.2s, box-shadow 0.2s;
  position: relative;
  min-width: 0; /* Prevent overflow */
}

.ler-kpi-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.kpi-header {
  margin-bottom: 1rem;
}

.ler-kpi-card h3 {
  margin: 0 0 0.25rem 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}

.kpi-help-text {
  font-size: 0.75rem;
  color: #6b7280;
  font-weight: 400;
  display: block;
  margin-top: 0.25rem;
}

.ler-kpi-value {
  font-size: 2rem;
  font-weight: 700;
  color: #1f2937;
  margin: 0.5rem 0;
  line-height: 1;
}

.ler-kpi-change {
  font-size: 0.875rem;
  font-weight: 500;
}

.ler-kpi-change.positive {
  color: var(--ler-success);
}

.ler-kpi-change.negative {
  color: var(--ler-danger);
}

.ler-kpi-change.neutral {
  color: #6b7280;
}

.realtime-indicator {
  position: absolute;
  top: 0.75rem;
  right: 0.75rem;
  font-size: 0.65rem;
  color: #10B981;
  display: flex;
  align-items: center;
  gap: 0.25rem;
  background: rgba(16, 185, 129, 0.1);
  padding: 0.25rem 0.5rem;
  border-radius: 12px;
  font-weight: 500;
  border: 1px solid rgba(16, 185, 129, 0.2);
}

.realtime-pulse {
  width: 8px;
  height: 8px;
  background: #10B981;
  border-radius: 50%;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0% { opacity: 1; }
  50% { opacity: 0.5; }
  100% { opacity: 1; }
}

/* Charts */
.ler-charts-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.ler-charts-row-3 {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.ler-charts-row-4 {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.ler-chart-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  min-width: 0; /* Prevent overflow */
  box-sizing: border-box;
}

/* Modern Bar Chart Styling - Orange & Black Theme */
.ler-chart-card canvas {
  border-radius: 8px;
}

/* Chart.js Custom Styling */
.chartjs-tooltip {
  background: rgba(0, 0, 0, 0.9) !important;
  color: white !important;
  border: 1px solid rgba(249, 115, 22, 0.5) !important;
  border-radius: 8px !important;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  font-size: 12px !important;
  font-weight: 500 !important;
  padding: 12px !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}

/* Bar Chart Color Variables */
:root {
  --ler-chart-orange: #f97316;
  --ler-chart-orange-light: rgba(249, 115, 22, 0.8);
  --ler-chart-black: #000000;
  --ler-chart-black-light: rgba(0, 0, 0, 0.8);
  --ler-chart-grid: rgba(229, 231, 235, 0.5);
  --ler-chart-text: #6b7280;
}

/* Enhanced Chart Container */
.ler-chart {
  position: relative;
  background: white;
  border-radius: 8px;
  padding: 1rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

/* Chart Header Styling */
.ler-chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #f3f4f6;
}

.ler-chart-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
  margin: 0;
}

.ler-chart-subtitle {
  font-size: 0.875rem;
  color: #6b7280;
  margin: 0.25rem 0 0 0;
}

.ler-chart-controls {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.ler-form-select {
  padding: 0.5rem 2rem 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  background: white url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") no-repeat right 0.5rem center/1.25rem 1.25rem;
  font-size: 0.875rem;
  color: #374151;
  cursor: pointer;
  transition: all 0.2s ease;
  appearance: none;
  min-width: 140px;
}

.ler-form-select:focus {
  outline: none;
  border-color: var(--ler-chart-orange);
  box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
}

/* Custom Date Range Styling */
.ler-custom-date-range {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem;
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  margin-top: 0.5rem;
}

.ler-form-input {
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 4px;
  font-size: 0.875rem;
  background: white;
  color: #374151;
  transition: border-color 0.2s ease;
}

.ler-form-input:focus {
  outline: none;
  border-color: var(--ler-chart-orange);
  box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.1);
}

.ler-btn {
  padding: 0.5rem 1rem;
  border-radius: 6px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.ler-btn-primary {
  background: var(--ler-chart-orange);
  color: white;
}

.ler-btn-primary:hover {
  background: #ea580c;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
}

.ler-btn-secondary {
  background: #f3f4f6;
  color: #374151;
  border: 1px solid #d1d5db;
}

.ler-btn-secondary:hover {
  background: #e5e7eb;
  border-color: #9ca3af;
}

.ler-btn-secondary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.ler-btn-secondary:disabled:hover {
  background: #f3f4f6;
  border-color: #d1d5db;
  transform: none;
}

/* Chart Loading States */
.ler-chart-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 300px;
  color: #9ca3af;
  font-style: italic;
}

.ler-chart-error {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 300px;
  color: #dc2626;
  text-align: center;
}

/* Chart Animation Enhancement */
@keyframes chartFadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.ler-chart-card.loaded {
  animation: chartFadeIn 0.6s ease-out;
}

.chart-header {
  margin-bottom: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.chart-header h3 {
  margin: 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.chart-help-text {
  font-size: 0.75rem;
  color: #6b7280;
  font-weight: 400;
}

.ler-chart-card h3 {
  margin: 0 0 1rem 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.chart-container {
  width: 100%;
  height: 300px;
  position: relative;
  overflow: hidden;
}

.chart-container canvas {
  width: 100% !important;
  height: 100% !important;
  max-width: 100%;
}

.chart-container-small {
  height: 320px;
}

.mini-chart-container {
  height: 100px;
  margin-top: 1rem;
}

.chart-period-select {
  padding: 0.5rem;
  border: 1px solid #d1d5db;
  border-radius: 4px;
  font-size: 0.875rem;
  background: white;
  margin-left: auto;
}

.chart-controls {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-left: auto;
}

.custom-date-range {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-left: 1rem;
}

.date-input {
  padding: 0.4rem;
  border: 1px solid #d1d5db;
  border-radius: 4px;
  font-size: 0.8rem;
  background: white;
  width: 130px;
}

.apply-range-btn {
  padding: 0.4rem 0.8rem;
  background: var(--ler-primary);
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 0.8rem;
  cursor: pointer;
  transition: background-color 0.2s;
}

.apply-range-btn:hover {
  background: var(--ler-primary-dark);
}

.ler-chart-placeholder {
  background: #f9fafb;
  border: 2px dashed #d1d5db;
  border-radius: 8px;
  padding: 3rem;
  text-align: center;
  color: #6b7280;
  font-size: 0.875rem;
}

.no-data {
  text-align: center;
  padding: 2rem;
  color: #6b7280;
}

.no-data p {
  margin: 0 0 0.5rem 0;
  font-weight: 500;
}

/* Enrollment Status Chart Styles */
.enrollment-stats {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;
}

.stat-row {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 0.75rem;
}

.stat-row:last-child {
  margin-bottom: 0;
}

.stat-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  flex-shrink: 0;
}

.stat-dot.enrolled {
  background-color: #F97316; /* Orange */
}

.stat-dot.not-enrolled {
  background-color: #000000; /* Black */
}

.stat-label {
  font-size: 0.875rem;
  color: #374151;
  font-weight: 500;
  flex: 1;
}

.stat-value {
  font-size: 0.875rem;
  font-weight: 600;
  color: #1f2937;
}

.stat-percentage {
  font-size: 0.75rem;
  color: #6b7280;
  margin-left: 0.25rem;
}

.no-data small {
  font-size: 0.75rem;
  color: #9ca3af;
}

/* Activity Card */
.ler-activity-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  min-width: 0;
  box-sizing: border-box;
}

.ler-activity-card h3 {
  margin: 0 0 1rem 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.ler-activity-list {
  max-height: 400px;
  overflow-y: auto;
}

.ler-activity-item {
  padding: 0.75rem;
  border-bottom: 1px solid #f3f4f6;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.ler-activity-item:last-child {
  border-bottom: none;
}

.activity-item {
  padding: 0.75rem 0;
  border-bottom: 1px solid #f3f4f6;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.activity-item:last-child {
  border-bottom: none;
}

.activity-content {
  flex: 1;
}

.activity-description {
  font-size: 0.875rem;
  color: #374151;
  margin-bottom: 0.25rem;
}

.activity-time {
  font-size: 0.75rem;
  color: #6b7280;
}

.activity-type-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 500;
  background: #e5e7eb;
  color: #374151;
}

/* Top Courses */
.top-courses-list {
  max-height: 400px;
  overflow-y: auto;
}

.course-item {
  padding: 1rem 0;
  border-bottom: 1px solid #f3f4f6;
  display: flex;
  align-items: center;
  gap: 1rem;
}

.course-item:last-child {
  border-bottom: none;
}

.course-item.loading-item {
  opacity: 0.6;
}

.course-rank {
  font-size: 1.25rem;
  font-weight: 700;
  color: #3C50E0;
  min-width: 2rem;
  text-align: center;
}

.course-info {
  flex: 1;
  min-width: 0;
}

.course-info h4 {
  margin: 0 0 0.25rem 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #1f2937;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.course-info p {
  margin: 0;
  font-size: 0.75rem;
  color: #6b7280;
}

.course-stats {
  text-align: right;
  min-width: 4rem;
}

.completion-rate {
  font-size: 1.25rem;
  font-weight: 700;
  color: #10B981;
  line-height: 1;
}

.completion-label {
  font-size: 0.75rem;
  color: #6b7280;
}

/* Performance Metrics */
.performance-metrics {
  margin-bottom: 1rem;
}

.metric-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem 0;
  border-bottom: 1px solid #f3f4f6;
}

.metric-row:last-child {
  border-bottom: none;
}

.metric-label {
  font-size: 0.875rem;
  color: #6b7280;
}

.metric-value {
  font-weight: 600;
  font-size: 0.875rem;
  color: #1f2937;
}

.metric-success {
  color: #10B981;
}

.metric-danger {
  color: #DC2626;
}

/* Legacy activity item styles - keeping for compatibility */
.ler-activity-item.legacy {
  background: #f9fafb;
  border-radius: 6px;
  margin-bottom: 0.5rem;
}

.ler-activity-item:last-child {
  margin-bottom: 0;
}

.ler-activity-item p {
  margin: 0 0 0.25rem 0;
  font-size: 0.875rem;
  color: #1f2937;
}

.ler-activity-item small {
  font-size: 0.75rem;
  color: #6b7280;
}

/* Activity Log Styles - Learner Activity Log Format */
.activity-controls {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
  align-items: center;
}

.activity-search {
  flex: 1;
}

.activity-search-input {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 0.875rem;
  background: white;
}

.activity-search-input:focus {
  outline: none;
  border-color: var(--ler-primary);
  box-shadow: 0 0 0 3px rgba(60, 80, 224, 0.1);
}

.activity-period-select {
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 0.875rem;
  background: white;
  min-width: 120px;
}

.activity-headers {
  display: flex;
  padding: 0.75rem 1rem;
  background: #f9fafb;
  border-bottom: 1px solid #e5e7eb;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  color: #6b7280;
  margin-bottom: 0;
}

.activity-header-learners {
  flex: 1;
}

.activity-header-date {
  width: 120px;
  text-align: right;
}

.learner-activity-group {
  border-bottom: 1px solid #f3f4f6;
}

.learner-header {
  padding: 1rem;
  background: white;
  border-bottom: 1px solid #f3f4f6;
}

.learner-info {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.learner-date {
  font-size: 0.875rem;
  color: #6b7280;
  min-width: 100px;
}

.learner-name {
  font-weight: 600;
  color: var(--ler-primary);
  font-size: 0.875rem;
  flex: 1;
}

.expand-toggle {
  background: none;
  border: none;
  cursor: pointer;
  padding: 0.25rem;
  color: #6b7280;
  transition: transform 0.2s ease;
}

.learner-activity-group:not(.expanded) .expand-toggle .toggle-icon {
  transform: rotate(-90deg);
}

.learner-activities {
  display: none;
  background: #fafbfc;
}

.learner-activity-group.expanded .learner-activities {
  display: block;
}

.activity-entry {
  display: flex;
  align-items: center;
  padding: 0.75rem 1rem;
  border-bottom: 1px solid #f3f4f6;
  gap: 1rem;
}

.activity-entry:last-child {
  border-bottom: none;
}

.activity-type {
  font-size: 0.75rem;
  font-weight: 500;
  color: #374151;
  min-width: 60px;
}

.activity-details {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.activity-title {
  font-weight: 500;
  color: #111827;
  font-size: 0.875rem;
}

.course-name {
  font-size: 0.75rem;
  color: #6b7280;
}

.activity-status {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: 500;
  text-transform: capitalize;
  min-width: 60px;
  text-align: center;
}

.activity-status.visited {
  background: #dbeafe;
  color: #1e40af;
}

.activity-status.completed {
  background: #d1fae5;
  color: #065f46;
}

.activity-status.failed {
  background: #fee2e2;
  color: #dc2626;
}

.activity-status.started {
  background: #fef3c7;
  color: #92400e;
}

.activity-view-more {
  padding: 1rem;
  text-align: center;
  border-top: 1px solid #f3f4f6;
}

.view-more-btn {
  padding: 0.5rem 1rem;
  background: var(--ler-primary);
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 0.875rem;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.view-more-btn:hover {
  background: #2938d4;
}

.no-activities {
  padding: 2rem;
  text-align: center;
  color: #6b7280;
  font-style: italic;
}

/* Course Completion List Styles */
.course-completion-list {
  min-height: 300px;
  max-height: 400px;
  overflow-y: auto;
}

.completion-item {
  display: flex;
  align-items: center;
  padding: 0.75rem 1rem;
  border-bottom: 1px solid #f3f4f6;
  transition: background-color 0.2s ease;
}

.completion-item:hover {
  background-color: #f9fafb;
}

.completion-item:last-child {
  border-bottom: none;
}

.completion-rank {
  font-weight: 600;
  color: #6b7280;
  min-width: 30px;
  font-size: 0.875rem;
}

.completion-course {
  flex: 1;
  margin-left: 0.75rem;
  font-size: 0.875rem;
  color: #111827;
  line-height: 1.4;
}

.completion-course .course-title {
  font-weight: 500;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.course-title {
  font-weight: 500;
  margin-bottom: 0.25rem;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.course-stats {
  font-size: 0.75rem;
  color: #6b7280;
  font-weight: 400;
}

.completion-course:hover {
  color: var(--ler-primary);
  cursor: pointer;
}

.completion-rate {
  font-weight: 600;
  font-size: 0.875rem;
  min-width: 50px;
  text-align: right;
  color: #ffffff;
  background-color: #f97316; /* Orange background */
  padding: 4px 8px;
  border-radius: 4px;
  display: inline-block;
}

.completion-rate.high {
  background-color: #22c55e; /* Green for high completion rates */
  color: #ffffff;
}

.completion-rate.medium {
  background-color: #f97316; /* Orange for medium completion rates */
  color: #ffffff;
}

.completion-rate.low {
  background-color: #ef4444; /* Red for low completion rates */
  color: #ffffff;
}

.completion-pagination {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  border-top: 1px solid #f3f4f6;
  background: #fafbfc;
}

.completion-pagination .pagination-btn {
  padding: 0.5rem 0.75rem;
  background: var(--ler-primary);
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.completion-pagination .pagination-btn:hover:not(:disabled) {
  background: #2938d4;
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.completion-pagination .pagination-btn:disabled {
  background: #9ca3af;
  color: #ffffff;
  cursor: not-allowed;
  opacity: 0.7;
}

.completion-pagination .page-info {
  font-size: 0.875rem;
  color: #6b7280;
  font-weight: 500;
}

.completion-item.loading {
  color: #9ca3af;
  font-style: italic;
}

.completion-item.error {
  color: var(--ler-danger);
  font-style: italic;
}

.completion-item.error .completion-rank {
  color: var(--ler-danger);
}

/* Activity Heatmap Styles */
.heatmap-container {
  padding: 1rem;
  overflow: hidden;
}

.heatmap-legend {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  margin-bottom: 1rem;
  font-size: 0.75rem;
  color: #6b7280;
  flex-wrap: wrap;
}

.legend-colors {
  display: flex;
  gap: 2px;
  align-items: center;
}

.legend-color {
  width: 14px;
  height: 14px;
  border-radius: 2px;
  border: 1px solid #e5e7eb;
}

.legend-color[data-level="0"] {
  background-color: #ebedf0;
}

.legend-color[data-level="1"] {
  background-color: #c6e48b;
}

.legend-color[data-level="2"] {
  background-color: #7bc96f;
}

.legend-color[data-level="3"] {
  background-color: #239a3b;
}

.legend-color[data-level="4"] {
  background-color: #196127;
}

.legend-label {
  font-weight: 500;
  color: #374151;
}

.activity-heatmap {
  position: relative;
  overflow-x: auto;
  min-height: 200px;
  padding: 0.5rem;
  background: #ffffff;
  border-radius: 6px;
}

.heatmap-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 200px;
  color: #9ca3af;
  font-style: italic;
}

.heatmap-grid {
  display: block;
  font-size: 0.75rem;
  width: fit-content;
  min-width: 100%;
  background: #ffffff;
}

.heatmap-days {
  display: flex;
  margin-bottom: 0.5rem;
  padding-left: 70px; /* Space for hour labels */
  gap: 2px;
}

.heatmap-day-label {
  width: 40px;
  min-width: 40px;
  text-align: center;
  font-weight: 600;
  color: #374151;
  padding: 0.25rem 0;
  font-size: 0.75rem;
}

.heatmap-row {
  display: flex;
  align-items: center;
  margin-bottom: 2px;
  width: 100%;
}

.heatmap-hour-label {
  width: 65px;
  min-width: 65px;
  text-align: right;
  padding-right: 0.5rem;
  font-size: 0.7rem;
  color: #6b7280;
  font-weight: 500;
  flex-shrink: 0;
}

.heatmap-cells {
  display: flex;
  gap: 2px;
  flex-wrap: nowrap;
  align-items: center;
}

.heatmap-cell {
  width: 40px;
  height: 18px;
  min-width: 40px;
  border-radius: 3px;
  border: 1px solid #e5e7eb;
  cursor: pointer;
  transition: all 0.2s ease;
  position: relative;
  flex-shrink: 0;
  background-color: #ebedf0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.heatmap-cell:hover {
  border-color: #3b82f6;
  transform: scale(1.05);
  z-index: 10;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
}

.heatmap-cell[data-level="0"] {
  background-color: #ebedf0 !important;
  border: 1px solid #d1d5da;
}

.heatmap-cell[data-level="1"] {
  background-color: #c6e48b !important;
  border: 1px solid #9be9a8;
}

.heatmap-cell[data-level="2"] {
  background-color: #7bc96f !important;
  border: 1px solid #40c463;
}

.heatmap-cell[data-level="3"] {
  background-color: #239a3b !important;
  border: 1px solid #30a14e;
}

.heatmap-cell[data-level="4"] {
  background-color: #196127 !important;
  border: 1px solid #216e39;
}

.heatmap-cell[data-level="5"] {
  background-color: #0f4d1c !important;
  border: 1px solid #1a5f2a;
}

.heatmap-tooltip {
  position: absolute;
  background: #111827;
  color: white;
  padding: 0.75rem;
  border-radius: 6px;
  font-size: 0.75rem;
  pointer-events: none;
  z-index: 1000;
  opacity: 0;
  transition: opacity 0.2s ease;
  white-space: nowrap;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
  max-width: 200px;
}

.heatmap-tooltip.visible {
  opacity: 1;
}

.heatmap-tooltip::after {
  content: '';
  position: absolute;
  top: 100%;
  left: 50%;
  transform: translateX(-50%);
  border: 5px solid transparent;
  border-top-color: #111827;
}

.heatmap-placeholder {
  text-align: center;
  padding: 3rem;
  color: #6b7280;
  font-size: 0.875rem;
  background: #f9fafb;
  border: 2px dashed #d1d5db;
  border-radius: 8px;
  margin: 1rem 0;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 200px;
}

/* Responsive Heatmap Styles */
@media (max-width: 768px) {
  .heatmap-container {
    padding: 0.5rem;
  }
  
  .heatmap-legend {
    font-size: 0.7rem;
    gap: 0.25rem;
  }
  
  .legend-color {
    width: 12px;
    height: 12px;
  }
  
  .heatmap-day-label {
    width: 32px;
    min-width: 32px;
    font-size: 0.7rem;
  }
  
  .heatmap-hour-label {
    width: 55px;
    min-width: 55px;
    font-size: 0.65rem;
  }
  
  .heatmap-cell {
    width: 32px;
    height: 16px;
    min-width: 32px;
  }
  
  .heatmap-days {
    padding-left: 60px;
  }
  
  .activity-heatmap {
    padding: 0.25rem;
  }
}

@media (max-width: 480px) {
  .heatmap-day-label {
    width: 28px;
    min-width: 28px;
    font-size: 0.6rem;
  }
  
  .heatmap-hour-label {
    width: 50px;
    min-width: 50px;
    font-size: 0.6rem;
  }
  
  .heatmap-cell {
    width: 28px;
    height: 14px;
    min-width: 28px;
  }
  
  .heatmap-days {
    padding-left: 55px;
    gap: 1px;
  }
  
    .heatmap-cells {
        gap: 1px;
    }
}

/* Performance Overview Styles */
.performance-controls {
    margin-bottom: 1rem;
    padding: 0.5rem;
    background: #f8fafc;
    border-radius: 6px;
}

.performance-controls .period-selector {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.performance-controls .period-btn {
    padding: 0.5rem 1rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    transition: all 0.2s ease;
}

.performance-controls .period-btn:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.performance-controls .period-btn.active {
    background: var(--ler-primary);
    color: white;
    border-color: var(--ler-primary);
}

/* Weekly Active Learners Chart Styles */
.weekly-learners-controls {
    display: flex;
    justify-content: center;
    margin-bottom: 1rem;
}

.weekly-learners-controls .period-selector {
    display: flex;
    gap: 0.5rem;
}

.weekly-learners-controls .period-btn {
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    color: #374151;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.weekly-learners-controls .period-btn:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
}

.weekly-learners-controls .period-btn.active {
    background: var(--ler-primary);
    color: white;
    border-color: var(--ler-primary);
}

.weekly-learners-container {
    position: relative;
    height: 300px;
    margin-bottom: 1.5rem;
}

#weekly-learners-chart {
    width: 100% !important;
    height: 100% !important;
}

.chart-loading {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: rgba(255, 255, 255, 0.9);
    z-index: 10;
}

.chart-loading .loading-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f4f6;
    border-top: 4px solid var(--ler-primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 1rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.chart-loading p {
    color: #6b7280;
    font-size: 0.875rem;
    margin: 0;
}

.weekly-learners-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 0.5rem;
    border: 1px solid #e5e7eb;
}

.weekly-learners-stats .stat-item {
    text-align: center;
}

.weekly-learners-stats .stat-label {
    display: block;
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.weekly-learners-stats .stat-value {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
}

/* Responsive design for weekly learners */
@media (max-width: 768px) {
    .weekly-learners-controls .period-selector {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .weekly-learners-controls .period-btn {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
    }
    
    .weekly-learners-container {
        height: 250px;
    }
    
    .weekly-learners-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* World Map Styles */
.world-map-container {
    position: relative;
    height: 400px;
    margin-bottom: 1rem;
    border-radius: 8px;
    overflow: hidden;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    display: flex;
    flex-direction: column;
}

.world-map-svg-container {
    flex: 1;
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 300px;
    overflow: hidden;
    border-radius: 8px 8px 0 0;
}

.world-map-svg {
    width: 100%;
    height: 100%;
    display: block;
    background: #f8fafc;
    cursor: grab;
    transition: cursor 0.2s ease;
}

.world-map-svg:active {
    cursor: grabbing;
}

/* Zoom Controls */
.zoom-controls {
    position: absolute;
    top: 15px;
    right: 15px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    z-index: 1000;
}

.zoom-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 6px;
    cursor: pointer;
    font-size: 18px;
    font-weight: bold;
    color: #374151;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.zoom-btn:hover {
    background: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.zoom-btn:active {
    transform: translateY(0);
}

.center-africa-btn {
    width: 100px;
    height: 32px;
    font-size: 11px;
    font-weight: 600;
    padding: 0 8px;
}

/* Country Labels */
.country-label-group {
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.country-label {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    font-size: 11px;
    font-weight: 600;
    text-anchor: middle;
    pointer-events: none;
    fill: #1f2937;
    text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.9);
}

.map-legend {
    padding: 1rem;
    background: white;
    border-top: 1px solid #e5e7eb;
    border-radius: 0 0 8px 8px;
}

.legend-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
}

.legend-scale {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.legend-color {
    width: 16px;
    height: 16px;
    border-radius: 3px;
    border: 1px solid #d1d5db;
}

.legend-label {
    font-size: 0.75rem;
    color: #6b7280;
}

.map-loading {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: rgba(255, 255, 255, 0.95);
    z-index: 10;
    border-radius: 8px;
}

.map-loading .loading-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f4f6;
    border-top: 4px solid var(--ler-primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 1rem;
}

.map-loading p {
    color: #6b7280;
    font-size: 0.875rem;
    margin: 0;
    font-weight: 500;
}

/* Tooltip styles (added via JavaScript) */
.tooltip {
    position: absolute;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 12px;
    pointer-events: none;
    z-index: 1000;
    max-width: 200px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.country-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 0.5rem;
    border: 1px solid #e5e7eb;
    margin-top: 1rem;
}

.country-stats .stat-item {
    text-align: center;
}

.country-stats .stat-label {
    display: block;
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.country-stats .stat-value {
    display: block;
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
}

/* Responsive design for world map */
@media (max-width: 768px) {
    .world-map-container {
        height: 350px;
    }
    
    .zoom-controls {
        top: 10px;
        right: 10px;
        gap: 6px;
    }
    
    .zoom-btn {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }
    
    .center-africa-btn {
        width: 85px;
        height: 28px;
        font-size: 10px;
    }
    
    .country-label {
        font-size: 10px;
    }
    
    .country-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        padding: 0.75rem;
    }
    
    .country-stats .stat-value {
        font-size: 1.1rem;
    }
}

@media (max-width: 480px) {
    .world-map-container {
        height: 280px;
    }
    
    .zoom-controls {
        top: 8px;
        right: 8px;
        gap: 4px;
    }
    
    .zoom-btn {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .center-africa-btn {
        width: 75px;
        height: 26px;
        font-size: 9px;
    }
    
    .country-label {
        font-size: 9px;
    }
    
    .country-stats {
        grid-template-columns: 1fr;
        text-align: left;
    }
    
    .country-stats .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem;
        background: white;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
    }
    
    .country-stats .stat-label {
        margin-bottom: 0;
        text-transform: none;
        letter-spacing: normal;
        font-size: 0.875rem;
    }
}

/* Activity Feed Styles */
.ler-activity-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.activity-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    gap: 1rem;
}

.activity-search-input {
    flex: 1;
    max-width: 300px;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

.activity-period-select {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    min-width: 120px;
}

.activity-headers {
    display: grid;
    grid-template-columns: 1fr auto;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e5e7eb;
    margin-bottom: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.ler-activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.ler-activity-item {
    display: grid;
    grid-template-columns: 40px 1fr auto;
    gap: 0.75rem;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f3f4f6;
    transition: background-color 0.2s;
}

.ler-activity-item:hover {
    background-color: #f9fafb;
    border-radius: 0.375rem;
    padding: 0.75rem;
    margin: 0 -0.75rem;
}

.ler-activity-item:last-child {
    border-bottom: none;
}

.activity-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    background: #f3f4f6;
}

.activity-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.activity-details {
    min-width: 0;
}

.activity-details p {
    margin: 0 0 0.25rem 0;
    font-size: 0.875rem;
    line-height: 1.25;
    color: #374151;
}

.activity-details small {
    font-size: 0.75rem;
    color: #6b7280;
}

.activity-type {
    display: flex;
    align-items: center;
}

.activity-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: capitalize;
}

.activity-badge-quiz {
    background: #fef3c7;
    color: #92400e;
}

.activity-badge-course {
    background: #dbeafe;
    color: #1e40af;
}

.activity-badge-lesson {
    background: #d1fae5;
    color: #065f46;
}

.activity-badge-enrollment {
    background: #f3e8ff;
    color: #7c3aed;
}

.activity-view-more {
    text-align: center;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
}

.view-more-btn {
    background: transparent;
    color: var(--ler-primary);
    border: 1px solid var(--ler-primary);
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.view-more-btn:hover {
    background: var(--ler-primary);
    color: white;
}

.ler-activity-item.loading {
    grid-template-columns: 1fr;
    text-align: center;
    padding: 2rem 0;
    color: #6b7280;
}

/* Real-time indicator */
.activity-realtime-indicator {
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    margin-right: 0.5rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}
.custom-date-range {
    margin-top: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    padding: 0.75rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 0.5rem;
}

.custom-date-range label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-right: 0.25rem;
}

.custom-date-range input[type="date"] {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-family: inherit;
    background: white;
    min-width: 150px;
    cursor: pointer;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.custom-date-range input[type="date"]:focus {
    outline: none;
    border-color: var(--ler-primary);
    box-shadow: 0 0 0 3px rgba(60, 80, 224, 0.1);
}

.custom-date-range input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    font-size: 1.1em;
    opacity: 0.7;
    transition: opacity 0.2s;
}

.custom-date-range input[type="date"]:hover::-webkit-calendar-picker-indicator {
    opacity: 1;
}

.custom-date-range span {
    color: #6b7280;
    font-size: 0.875rem;
    font-weight: 500;
}

.apply-btn {
    background: var(--ler-primary);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.apply-btn:hover {
    background: #2938cd;
    transform: translateY(-1px);
}

.performance-metrics {
    margin: 1rem 0;
}

.metric-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f3f4f6;
}

.metric-row:last-child {
    border-bottom: none;
}

.metric-label {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 500;
}

.metric-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
}

.metric-value.metric-success {
    color: #10b981;
}

.metric-value.metric-danger {
    color: #ef4444;
}

.mini-chart-container {
    margin-top: 1rem;
    padding: 0.5rem;
    background: #f9fafb;
    border-radius: 4px;
    min-height: 100px;
}

.mini-chart-container canvas {
    width: 100%;
    height: 100px;
}

@media (max-width: 768px) {
    .performance-controls .period-selector {
        justify-content: center;
    }
    
    .performance-controls .period-btn {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
    }
    
    .metric-row {
        padding: 0.5rem 0;
    }
    
    .metric-value {
        font-size: 1.1rem;
    }
}

/* Country Distribution Styles */
.country-controls {
    margin-bottom: 1rem;
    padding: 0.5rem;
    background: #f8fafc;
    border-radius: 6px;
}

.country-period-selector {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.country-controls .period-btn {
    padding: 0.5rem 1rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    transition: all 0.2s ease;
}

.country-controls .period-btn:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.country-controls .period-btn.active {
    background: var(--ler-primary);
    color: white;
    border-color: var(--ler-primary);
}

.country-distribution {
    min-height: 300px;
    margin-bottom: 1rem;
}

.country-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    color: #6b7280;
}

.loading-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid #e5e7eb;
    border-top: 2px solid var(--ler-primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 0.5rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.country-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.country-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.country-item:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-color: #d1d5db;
}

.country-rank {
    width: 2rem;
    height: 2rem;
    background: #f3f4f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
    color: #374151;
    margin-right: 1rem;
    flex-shrink: 0;
}

.country-info {
    display: flex;
    align-items: center;
    flex: 1;
    min-width: 0;
}

.country-flag {
    font-size: 1.5rem;
    margin-right: 0.75rem;
    flex-shrink: 0;
}

.country-details h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.25;
}

.country-details p {
    margin: 0.25rem 0 0 0;
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.25;
}

.country-stats {
    text-align: right;
    flex-shrink: 0;
}

.country-percentage {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ler-primary);
    line-height: 1.25;
}

.country-label {
    font-size: 0.75rem;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    margin-top: 0.125rem;
}

.country-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 1rem;
    padding: 1rem;
    background: #f9fafb;
    border-radius: 6px;
}

.stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.stat-label {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.stat-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
}

.no-data {
    text-align: center;
    padding: 3rem;
    color: #6b7280;
}

.no-data p {
    margin: 0 0 0.5rem 0;
    font-size: 1rem;
    font-weight: 500;
}

.no-data small {
    font-size: 0.875rem;
    color: #9ca3af;
}

@media (max-width: 768px) {
    .country-item {
        padding: 0.75rem;
    }
    
    .country-rank {
        width: 1.75rem;
        height: 1.75rem;
        font-size: 0.8rem;
        margin-right: 0.75rem;
    }
    
    .country-flag {
        font-size: 1.25rem;
        margin-right: 0.5rem;
    }
    
    .country-details h4 {
        font-size: 0.9rem;
    }
    
    .country-details p {
        font-size: 0.8rem;
    }
    
    .country-percentage {
        font-size: 1rem;
    }
    
    .country-controls .period-btn {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
    }
    
    .country-stats {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
}/* Summary Cards */
.ler-summary-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.ler-summary-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.25rem;
  text-align: center;
}

.ler-summary-card h4 {
  margin: 0 0 0.5rem 0;
  font-size: 0.875rem;
  font-weight: 500;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}

.ler-summary-card p {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 700;
  color: #1f2937;
}

/* Tables */
.ler-learners-table {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
}

.ler-learners-table h3 {
  margin: 0 0 1rem 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.ler-table {
  width: 100%;
}

.ler-table-row {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 1rem;
  padding: 1rem;
  border-bottom: 1px solid #f3f4f6;
  align-items: center;
}

.ler-table-row:last-child {
  border-bottom: none;
}

.ler-learner-info {
  display: flex;
  align-items: center;
}

.ler-learner-avatar {
  width: 2.5rem;
  height: 2.5rem;
  background: var(--ler-primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 0.875rem;
  margin-right: 0.75rem;
}

.ler-learner-name {
  font-weight: 600;
  font-size: 0.875rem;
  color: #1f2937;
  margin: 0;
}

.ler-learner-email {
  font-size: 0.75rem;
  color: #6b7280;
  margin: 0;
}

.ler-learner-status,
.ler-learner-progress,
.ler-learner-activity {
  font-size: 0.875rem;
  color: #1f2937;
}

/* Live stats */
.ler-live-stats {
  display: flex;
  justify-content: center;
  margin: 2rem 0;
}

.ler-live-stat {
  text-align: center;
}

.ler-live-number {
  display: block;
  font-size: 3rem;
  font-weight: 700;
  color: var(--ler-success);
  margin-bottom: 0.5rem;
}

.ler-live-label {
  font-size: 0.875rem;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}

/* Empty state */
.ler-empty-state {
  text-align: center;
  padding: 3rem 1.5rem;
  color: #6b7280;
}

.ler-empty-state h2 {
  margin: 0 0 0.5rem 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #1f2937;
}

.ler-empty-state p {
  margin: 0;
  font-size: 1rem;
}

/* Spinner */
.ler-spinner {
  width: 1.5rem;
  height: 1.5rem;
  border: 2px solid transparent;
  border-top: 2px solid var(--ler-primary);
  border-right: 2px solid var(--ler-primary);
  border-radius: 50%;
  animation: ler-spin 1s linear infinite;
}

@keyframes ler-spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Loading states */
.ler-loading-state {
  background: linear-gradient(110deg, #ececec 8%, #f5f5f5 18%, #ececec 33%);
  border-radius: 8px;
  background-size: 200% 100%;
  animation: shine 1.5s ease-in-out infinite;
}

@keyframes shine {
  to {
    background-position-x: -200%;
  }
}

/* Responsive design */
@media (min-width: 1024px) {
  .ler-sidebar {
    position: static;
    transform: translateX(0);
    height: auto;
    min-height: calc(100vh - 32px);
  }
  
  .ler-main {
    margin-left: 0;
    flex: 1;
    width: calc(100% - 280px);
  }
  
  .ler-menu-toggle {
    display: none;
  }
}

@media (max-width: 1023px) {
  .ler-sidebar {
    width: 280px;
  }
  
  .ler-main {
    margin-left: 0;
  }
}

@media (max-width: 768px) {
  .ler-header {
    padding: 1rem;
  }
  
  .ler-content {
    padding: 0.75rem;
  }
  
  .ler-kpi-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .ler-charts-row {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .ler-charts-row-3 {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .ler-kpi-card {
    padding: 1rem;
  }
  
  .ler-chart-card {
    padding: 1rem;
  }
  
  .chart-container {
    height: 250px;
  }
  
  .chart-container-small {
    height: 180px;
  }
  
  .ler-charts-row {
    grid-template-columns: 1fr;
  }
  
  .ler-summary-cards {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .ler-table-row {
    grid-template-columns: 1fr;
    gap: 0.5rem;
  }
  
  .ler-secondary-nav {
    padding: 0 1rem;
  }
  
  .ler-tab {
    padding: 0.75rem 1rem;
    font-size: 0.8rem;
  }
}

@media (max-width: 480px) {
  .ler-summary-cards {
    grid-template-columns: 1fr;
  }
  
  .ler-header-right {
    gap: 0.5rem;
  }
  
  .ler-last-updated {
    display: none;
  }
}

/* Dark mode support */
.ler-app.dark {
  background-color: var(--ler-boxdark-2);
  color: #f3f4f6;
}

.ler-app.dark .ler-sidebar {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .ler-header {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .ler-header h2 {
  color: #f3f4f6;
}

.ler-app.dark .ler-secondary-nav {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .ler-content {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .ler-kpi-card,
.ler-app.dark .ler-chart-card,
.ler-app.dark .ler-activity-card,
.ler-app.dark .ler-summary-card,
.ler-app.dark .ler-learners-table {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .ler-kpi-card h3,
.ler-app.dark .ler-summary-card h4 {
  color: #9ca3af;
}

.ler-app.dark .ler-kpi-value,
.ler-app.dark .ler-summary-card p,
.ler-app.dark .ler-chart-card h3,
.ler-app.dark .ler-activity-card h3,
.ler-app.dark .ler-learners-table h3 {
  color: #f3f4f6;
}

.ler-app.dark .ler-activity-item {
  background: var(--ler-boxdark-2);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .ler-chart-placeholder {
  background: var(--ler-boxdark-2);
  border-color: var(--ler-strokedark);
  color: #9ca3af;
}

.ler-app.dark .ler-user-name,
.ler-app.dark .ler-learner-name {
  color: #f3f4f6;
}

.ler-app.dark .ler-empty-state h2 {
  color: #f3f4f6;
}

/* Additional styles for new page layouts */

/* Page Header Styles */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.page-header-left h1.page-title {
  margin: 0 0 0.25rem 0;
  font-size: 1.875rem;
  font-weight: 700;
  color: #1f2937;
}

.page-header-left .page-subtitle {
  margin: 0;
  color: #6b7280;
  font-size: 0.875rem;
}

.page-header-right {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

/* Button Styles */
.btn {
  display: inline-flex;
  align-items: center;
  padding: 0.5rem 1rem;
  border: 1px solid transparent;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-primary {
  background: var(--ler-primary);
  color: white;
  border-color: var(--ler-primary);
}

.btn-primary:hover {
  background: #2563eb;
  border-color: #2563eb;
}

.btn-secondary {
  background: white;
  color: #374151;
  border-color: #d1d5db;
}

.btn-secondary:hover {
  background: #f9fafb;
  border-color: #9ca3af;
}

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
}

.btn-icon {
  margin-right: 0.5rem;
}

/* Chart Header Styles */
.chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.chart-subtitle {
  margin: 0;
  font-size: 0.875rem;
  color: #6b7280;
}

.chart-period-select {
  padding: 0.375rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  background: white;
}

/* Grid Layouts */
.ler-charts-row-3 {
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.ler-kpi-grid-3 {
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}

/* Performance Metrics */
.performance-metrics {
  margin-bottom: 1rem;
}

.metric-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem 0;
  border-bottom: 1px solid #f3f4f6;
}

.metric-row:last-child {
  border-bottom: none;
}

.metric-label {
  font-size: 0.875rem;
  color: #6b7280;
}

.metric-value {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.metric-success {
  color: var(--ler-success);
}

.metric-danger {
  color: var(--ler-danger);
}

.mini-chart-container {
  height: 100px;
  margin-top: 1rem;
}

/* Activity Heatmap */
.activity-heatmap {
  display: grid;
  grid-template-columns: repeat(24, 1fr);
  gap: 0.25rem;
  margin: 1rem 0;
}

.heatmap-hour {
  height: 2rem;
  border-radius: 0.25rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.75rem;
  font-weight: 500;
  color: white;
  cursor: pointer;
}

/* Top Courses List - Additional styles already defined above */

.course-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem;
  background: #f9fafb;
  border-radius: 0.5rem;
  margin-bottom: 0.75rem;
}

.course-info h4 {
  margin: 0 0 0.25rem 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #1f2937;
}

.course-info p {
  margin: 0;
  font-size: 0.75rem;
  color: #6b7280;
}

.course-stats {
  text-align: right;
}

.completion-rate {
  font-size: 1.125rem;
  font-weight: 700;
  color: var(--ler-success);
}

.completion-label {
  font-size: 0.75rem;
  color: #6b7280;
}

/* Filters */
.filters-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  padding: 1rem;
}

.filter-group {
  display: flex;
  flex-direction: column;
}

.filter-label {
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
  margin-bottom: 0.5rem;
}

.search-input-container {
  position: relative;
}

.search-input {
  width: 100%;
  padding: 0.5rem 0.75rem 0.5rem 2.5rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.search-icon {
  position: absolute;
  left: 0.75rem;
  top: 50%;
  transform: translateY(-50%);
  color: #9ca3af;
}

.filter-select {
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  background: white;
}

/* Summary Cards */
.summary-card-content {
  display: flex;
  align-items: center;
}

.summary-icon {
  width: 3rem;
  height: 3rem;
  border-radius: 0.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  margin-right: 1rem;
}

.summary-icon-blue {
  background: #dbeafe;
}

.summary-icon-green {
  background: #dcfce7;
}

.summary-icon-yellow {
  background: #fef3c7;
}

.summary-icon-purple {
  background: #ede9fe;
}

.summary-info {
  flex: 1;
}

.summary-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 0.25rem;
}

.summary-label {
  font-size: 0.875rem;
  color: #6b7280;
}

/* Table Styles */
.table-container {
  overflow-x: auto;
}

.table-header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.table-info {
  font-size: 0.875rem;
  color: #6b7280;
}

.table-pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-top: 1px solid #e5e7eb;
}

.pagination-info {
  font-size: 0.875rem;
  color: #6b7280;
}

.pagination-controls {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.page-info {
  font-size: 0.875rem;
  color: #6b7280;
}

/* Modal Styles */
.modal {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 100;
}

.modal-content {
  background: white;
  border-radius: 0.5rem;
  max-width: 32rem;
  width: 90%;
  max-height: 80vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.modal-header h3 {
  margin: 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
}

.modal-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #6b7280;
  padding: 0.25rem;
}

.modal-close:hover {
  color: #374151;
}

.modal-body {
  padding: 1.5rem;
}

/* Settings Styles */
.settings-tabs {
  border-bottom: 1px solid #e5e7eb;
}

.tab-nav {
  display: flex;
  gap: 0;
}

.tab-button {
  background: none;
  border: none;
  padding: 1rem 1.5rem;
  font-weight: 500;
  font-size: 0.875rem;
  color: #6b7280;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
}

.tab-button:hover {
  color: var(--ler-primary);
}

.tab-button.active {
  color: var(--ler-primary);
  border-bottom-color: var(--ler-primary);
}

.settings-content {
  padding: 1.5rem;
}

.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}

.settings-form {
  max-width: 32rem;
}

.form-group {
  margin-bottom: 1rem;
}

.form-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
  margin-bottom: 0.5rem;
}

.form-input {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.form-input:focus {
  outline: none;
  border-color: var(--ler-primary);
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.settings-description {
  color: #6b7280;
  font-size: 0.875rem;
}

.settings-footer {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  padding: 1rem 1.5rem;
  border-top: 1px solid #e5e7eb;
  background: #f9fafb;
}

/* Empty State */
.empty-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

/* Vue.js specific */
[v-cloak] {
  display: none;
}

/* Space utility */
.space-y-6 > * + * {
  margin-top: 1.5rem;
}

/* Dark mode support for new elements */
.ler-app.dark .page-header-left h1.page-title {
  color: #f3f4f6;
}

.ler-app.dark .metric-value {
  color: #f3f4f6;
}

.ler-app.dark .course-item {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .course-info h4 {
  color: #f3f4f6;
}

.ler-app.dark .summary-value {
  color: #f3f4f6;
}

.ler-app.dark .modal-content {
  background: var(--ler-boxdark);
}

.ler-app.dark .modal-header h3 {
  color: #f3f4f6;
}

.ler-app.dark .form-input {
  background: var(--ler-form-input);
  border-color: var(--ler-strokedark);
  color: #f3f4f6;
}

.ler-app.dark .settings-footer {
  background: var(--ler-boxdark-2);
}

/* ========================================
   LEARNERS PAGE STYLES
   ======================================== */

/* Tab Navigation */
.tab-navigation {
  border-bottom: 1px solid #e5e7eb;
  margin-bottom: 1rem;
}

.tab-nav {
  display: flex;
  gap: 0;
}

.tab-button {
  padding: 0.75rem 1.5rem;
  border: none;
  background: none;
  color: #6b7280;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
}

.tab-button:hover {
  color: #374151;
  background-color: #f9fafb;
}

.tab-button.active {
  color: #3b82f6;
  border-bottom-color: #3b82f6;
  background-color: #eff6ff;
}

.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}

/* At-Risk Learners */
.at-risk-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1rem;
}

.at-risk-card {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1rem;
  background: white;
}

.at-risk-card.risk-high {
  border-left: 4px solid #ef4444;
}

.at-risk-card.risk-medium {
  border-left: 4px solid #f59e0b;
}

.at-risk-card.risk-low {
  border-left: 4px solid #10b981;
}

/* Top Performers */
.top-performers-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.performer-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 0.75rem;
  padding: 1.5rem;
  text-align: center;
  position: relative;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.performer-card.rank-1 {
  border-color: #fbbf24;
  background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%);
}

.performer-card.rank-2 {
  border-color: #9ca3af;
  background: linear-gradient(135deg, #f3f4f6 0%, #ffffff 100%);
}

.performer-card.rank-3 {
  border-color: #d97706;
  background: linear-gradient(135deg, #fed7aa 0%, #ffffff 100%);
}

.rank-badge {
  position: absolute;
  top: -0.5rem;
  right: -0.5rem;
  background: #3b82f6;
  color: white;
  border-radius: 50%;
  width: 2rem;
  height: 2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  font-size: 0.875rem;
}

.performer-card.rank-1 .rank-badge {
  background: #fbbf24;
}

.performer-card.rank-2 .rank-badge {
  background: #9ca3af;
}

.performer-card.rank-3 .rank-badge {
  background: #d97706;
}

.performer-avatar,
.performer-avatar img {
  width: 4rem;
  height: 4rem;
  border-radius: 50%;
  margin: 0 auto 1rem;
}

.avatar-placeholder {
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #6b7280;
}

.performer-stats {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.75rem;
  margin-top: 1rem;
}

.stat {
  text-align: center;
}

.stat-value {
  display: block;
  font-size: 1.25rem;
  font-weight: bold;
  color: #1f2937;
}

.stat-label {
  display: block;
  font-size: 0.75rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

/* Interventions */
.interventions-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.intervention-card {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1rem;
  background: white;
}

.intervention-card.priority-high {
  border-left: 4px solid #ef4444;
}

.intervention-card.priority-medium {
  border-left: 4px solid #f59e0b;
}

.intervention-card.priority-low {
  border-left: 4px solid #10b981;
}

.intervention-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.learner-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.learner-avatar-small,
.learner-avatar-small img {
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 50%;
}

.avatar-placeholder-small {
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #6b7280;
  font-size: 0.875rem;
}

.priority-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 0.25rem;
  font-size: 0.75rem;
  font-weight: bold;
}

.priority-badge.priority-high {
  background: #fef2f2;
  color: #dc2626;
}

.priority-badge.priority-medium {
  background: #fffbeb;
  color: #d97706;
}

.priority-badge.priority-low {
  background: #f0fdf4;
  color: #16a34a;
}

.intervention-body {
  margin-bottom: 1rem;
}

.intervention-body > div {
  margin-bottom: 0.5rem;
}

.intervention-actions {
  display: flex;
  gap: 0.5rem;
}

/* Modal Styles */
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-content {
  background: white;
  border-radius: 0.5rem;
  max-width: 800px;
  max-height: 90vh;
  overflow-y: auto;
  margin: 1rem;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  border-bottom: 1px solid #e5e7eb;
}

.modal-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #6b7280;
}

.modal-body {
  padding: 1rem;
}

/* Learner Detail Modal */
.learner-detail {
  max-width: 100%;
}

.learner-header {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.learner-avatar-large,
.learner-avatar-large img {
  width: 5rem;
  height: 5rem;
  border-radius: 50%;
}

.avatar-placeholder-large {
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #6b7280;
  font-size: 1.5rem;
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.summary-item {
  text-align: center;
  padding: 1rem;
  background: #f9fafb;
  border-radius: 0.5rem;
}

.summary-label {
  display: block;
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.summary-value {
  display: block;
  font-size: 1.25rem;
  font-weight: bold;
  color: #1f2937;
}

.enrollments-list,
.activities-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.enrollment-item,
.activity-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem;
  background: #f9fafb;
  border-radius: 0.5rem;
}

.progress-bar {
  width: 100px;
  height: 0.5rem;
  background: #e5e7eb;
  border-radius: 0.25rem;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  background: #3b82f6;
  transition: width 0.3s;
}

.status-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 0.25rem;
  font-size: 0.75rem;
  font-weight: medium;
}

.status-active {
  background: #dcfce7;
  color: #16a34a;
}

.status-inactive {
  background: #f3f4f6;
  color: #6b7280;
}

.status-completed {
  background: #dcfce7;
  color: #16a34a;
}

.status-in_progress {
  background: #dbeafe;
  color: #2563eb;
}

.risk-indicators {
  display: flex;
  gap: 0.5rem;
  margin-top: 0.5rem;
}

.risk-badge {
  padding: 0.125rem 0.375rem;
  border-radius: 0.25rem;
  font-size: 0.625rem;
  font-weight: bold;
}

.risk-badge.risk-high {
  background: #fef2f2;
  color: #dc2626;
}

.risk-badge.risk-medium {
  background: #fffbeb;
  color: #d97706;
}

.risk-badge.risk-low {
  background: #f0fdf4;
  color: #16a34a;
}

.activity-info {
  font-size: 0.75rem;
  color: #6b7280;
}

/* Tab Navigation Styles */
.ler-tabs {
  margin-bottom: 2rem;
}

.tab-nav {
  display: flex;
  border-bottom: 2px solid #e5e7eb;
  background: white;
  border-radius: 8px 8px 0 0;
  overflow-x: auto;
}

.tab-button {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem 1.5rem;
  background: none;
  border: none;
  color: #6b7280;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
  border-bottom: 3px solid transparent;
}

.tab-button:hover {
  color: var(--ler-primary);
  background: #f8fafc;
}

.tab-button.active {
  color: var(--ler-primary);
  border-bottom-color: var(--ler-primary);
  background: #f8fafc;
}

.tab-icon {
  font-size: 1.1rem;
}

/* Tab Content */
.tab-content {
  background: white;
  border-radius: 0 0 8px 8px;
  min-height: 400px;
}

.tab-pane {
  display: none;
  padding: 2rem;
}

.tab-pane.active {
  display: block;
}

/* Status Indicator */
.status-indicator {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
}

.status-indicator.live {
  background: #dcfce7;
  color: #166534;
}

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #22c55e;
  animation: pulse 2s infinite;
}

.last-updated {
  color: #6b7280;
  font-size: 0.875rem;
}

/* Filters */
.ler-filters {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.5rem;
  background: #f8fafc;
  border-radius: 8px;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.filter-group {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.filter-group label {
  font-weight: 500;
  color: #374151;
  font-size: 0.875rem;
}

.filter-select {
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  background: white;
  color: #374151;
  font-size: 0.875rem;
  min-width: 120px;
}

.filter-select:focus {
  outline: none;
  border-color: var(--ler-primary);
  box-shadow: 0 0 0 3px rgba(60, 80, 224, 0.1);
}

/* Active Filters */
.active-filters {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 1rem;
  padding: 0.75rem 1rem;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  border: 1px solid #e2e8f0;
  border-radius: 8px;
}

.filters-label {
  font-size: 0.875rem;
  font-weight: 600;
  color: #475569;
}

.filter-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.375rem;
}

.filter-tag {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem 0.5rem;
  background: #3b82f6;
  color: white;
  font-size: 0.75rem;
  font-weight: 500;
  border-radius: 4px;
  white-space: nowrap;
}

/* Clear Filters Button */
.btn-secondary {
  background: #6b7280;
  color: white;
  border: 1px solid #6b7280;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  transition: all 0.2s ease;
}

.btn-secondary:hover {
  background: #4b5563;
  border-color: #4b5563;
  transform: translateY(-1px);
}

.btn-icon {
  margin-right: 0.375rem;
  font-size: 1rem;
}

/* Enhanced filter inputs */
.filter-input {
  padding: 0.5rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  background: white;
  color: #374151;
  font-size: 0.875rem;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.filter-input:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
  outline: none;
}

/* Tab Content Specific Styles */

/* At-Risk Learners Styles */
.at-risk-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 1.5rem;
  margin-top: 1rem;
}

.at-risk-card {
  background: white;
  border-radius: 8px;
  padding: 1.5rem;
  border-left: 4px solid #fbbf24;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.at-risk-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.at-risk-card.risk-high {
  border-left-color: #ef4444;
}

.at-risk-card.risk-medium {
  border-left-color: #f59e0b;
}

.at-risk-card.risk-low {
  border-left-color: #10b981;
}

.learner-info {
  display: flex;
  align-items: center;
  margin-bottom: 1rem;
}

.learner-avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  overflow: hidden;
  margin-right: 1rem;
}

.learner-avatar .avatar-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-placeholder {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  color: #6b7280;
  font-size: 1.125rem;
}

.learner-details h4 {
  margin: 0 0 0.25rem 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

.learner-details p {
  margin: 0 0 0.5rem 0;
  color: #6b7280;
  font-size: 0.875rem;
}

.risk-indicators {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.risk-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
}

.risk-badge.risk-high {
  background: #fef2f2;
  color: #dc2626;
}

.risk-badge.risk-medium {
  background: #fffbeb;
  color: #d97706;
}

.risk-badge.risk-low {
  background: #f0fdf4;
  color: #16a34a;
}

.activity-info {
  padding: 0.25rem 0.5rem;
  background: #f3f4f6;
  border-radius: 4px;
  font-size: 0.75rem;
  color: #374151;
}

.learner-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
  gap: 1rem;
  margin-bottom: 1rem;
}

.stat {
  text-align: center;
}

.stat-label {
  display: block;
  font-size: 0.75rem;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.stat-value {
  display: block;
  font-size: 1.25rem;
  font-weight: 600;
  color: #111827;
}

.learner-actions {
  display: flex;
  gap: 0.5rem;
  justify-content: flex-end;
}

/* Top Performers Styles */
.top-performers-section {
  margin-top: 1rem;
}

.top-performers-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.performer-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  position: relative;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.performer-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.performer-card.rank-1 {
  border-top: 4px solid #ffd700;
}

.performer-card.rank-2 {
  border-top: 4px solid #c0c0c0;
}

.performer-card.rank-3 {
  border-top: 4px solid #cd7f32;
}

.rank-badge {
  position: absolute;
  top: -10px;
  right: 1rem;
  background: #3b82f6;
  color: white;
  padding: 0.5rem 0.75rem;
  border-radius: 50px;
  font-weight: 600;
  font-size: 0.875rem;
}

.performer-card.rank-1 .rank-badge {
  background: #ffd700;
  color: #333;
}

.performer-card.rank-2 .rank-badge {
  background: #c0c0c0;
  color: #333;
}

.performer-card.rank-3 .rank-badge {
  background: #cd7f32;
  color: white;
}

.performer-avatar {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  overflow: hidden;
  margin: 0 auto 1rem auto;
}

.performer-info {
  text-align: center;
  margin-bottom: 1rem;
}

.performer-info h4 {
  margin: 0 0 0.25rem 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #111827;
}

.performer-info p {
  margin: 0;
  color: #6b7280;
  font-size: 0.875rem;
}

.performer-stats {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
  margin-bottom: 1rem;
}

.performer-actions {
  display: flex;
  justify-content: center;
}

.other-performers {
  margin-top: 2rem;
}

.other-performers h4 {
  margin-bottom: 1rem;
  font-size: 1.25rem;
  font-weight: 600;
  color: #111827;
}

.performers-table {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.performer-mini {
  display: flex;
  align-items: center;
}

.performer-avatar-small {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  overflow: hidden;
  margin-right: 0.75rem;
}

.avatar-placeholder-small {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  color: #6b7280;
  font-size: 0.875rem;
}

.performer-details {
  flex: 1;
}

.performer-name {
  font-weight: 500;
  color: #111827;
  margin-bottom: 0.125rem;
}

.performer-email {
  font-size: 0.875rem;
  color: #6b7280;
}

/* Interventions Styles */
.interventions-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-top: 1rem;
}

.intervention-card {
  background: white;
  border-radius: 8px;
  padding: 1.5rem;
  border-left: 4px solid #3b82f6;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.intervention-card.priority-high {
  border-left-color: #ef4444;
}

.intervention-card.priority-medium {
  border-left-color: #f59e0b;
}

.intervention-card.priority-low {
  border-left-color: #10b981;
}

.intervention-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.intervention-priority {
  margin-left: 1rem;
}

.priority-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
}

.priority-badge.priority-high {
  background: #fef2f2;
  color: #dc2626;
}

.priority-badge.priority-medium {
  background: #fffbeb;
  color: #d97706;
}

.priority-badge.priority-low {
  background: #f0fdf4;
  color: #16a34a;
}

.intervention-body {
  margin-bottom: 1rem;
}

.intervention-body > div {
  margin-bottom: 0.5rem;
}

.intervention-body strong {
  color: #374151;
  margin-right: 0.5rem;
}

.intervention-actions {
  display: flex;
  gap: 0.5rem;
  justify-content: flex-end;
}

/* Empty State Styles */
.empty-state {
  text-align: center;
  padding: 3rem 1.5rem;
  color: #6b7280;
}

.empty-state .empty-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.empty-state h3 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
}

.empty-state p {
  font-size: 0.875rem;
  margin: 0;
}

/* Error Message Styles */
.error-message {
  text-align: center;
  padding: 2rem;
  background: #fef2f2;
  border-radius: 8px;
  border: 1px solid #fecaca;
}

.error-message p {
  color: #dc2626;
  margin-bottom: 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
  .at-risk-grid {
    grid-template-columns: 1fr;
  }
  
  .top-performers-cards {
    grid-template-columns: 1fr;
  }
  
  .performer-stats {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .learner-stats {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .intervention-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  
  .intervention-actions {
    justify-content: flex-start;
  }
}

/* Analysis Sections */
.analysis-section {
  margin-bottom: 3rem;
}

.analysis-section h4 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1rem;
  padding-bottom: 0.5rem;
  border-bottom: 2px solid #e5e7eb;
}

/* Leaderboard Styles */
.leaderboard-container {
  padding: 2rem;
}

.leaderboard-section {
  margin-bottom: 3rem;
}

.leaderboard-section h3 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.top-performers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.top-performer-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  position: relative;
  transition: all 0.2s;
}

.top-performer-card:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.performer-rank {
  position: absolute;
  top: -10px;
  right: -10px;
  background: var(--ler-primary);
  color: white;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 0.875rem;
}

.performer-rank.gold {
  background: #f59e0b;
}

.performer-rank.silver {
  background: #6b7280;
}

.performer-rank.bronze {
  background: #cd7c2f;
}

.performer-name {
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 0.5rem;
}

.performer-stats {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-top: 1rem;
}

.performer-stat {
  text-align: center;
}

.performer-stat-value {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--ler-primary);
}

.performer-stat-label {
  font-size: 0.75rem;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.engagement-stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
}

.engagement-stat-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  text-align: center;
}

.engagement-stat-icon {
  font-size: 2rem;
  margin-bottom: 0.5rem;
}

.engagement-stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 0.25rem;
}

.engagement-stat-label {
  color: #6b7280;
  font-size: 0.875rem;
}

/* Progress Bars */
.progress-bar {
  width: 100%;
  height: 8px;
  background: #e5e7eb;
  border-radius: 4px;
  overflow: hidden;
  margin: 0.5rem 0;
}

.progress-fill {
  height: 100%;
  background: var(--ler-primary);
  transition: width 0.3s ease;
}

.progress-fill.success {
  background: var(--ler-success);
}

.progress-fill.warning {
  background: var(--ler-warning);
}

.progress-fill.danger {
  background: var(--ler-danger);
}

/* Badge Styles */
.badge {
  display: inline-flex;
  align-items: center;
  padding: 0.25rem 0.75rem;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.badge.success {
  background: #dcfce7;
  color: #166534;
}

.badge.warning {
  background: #fef3c7;
  color: #92400e;
}

.badge.danger {
  background: #fee2e2;
  color: #991b1b;
}

.badge.info {
  background: #dbeafe;
  color: #1e40af;
}

.badge.secondary {
  background: #f1f5f9;
  color: #475569;
}

/* Table Enhancements */
.table-container {
  overflow-x: auto;
  margin: 1rem 0;
}

.ler-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
}

.ler-table thead {
  background: #f8fafc;
}

.ler-table th,
.ler-table td {
  padding: 0.75rem 1rem;
  text-align: left;
  border-bottom: 1px solid #e5e7eb;
}

.ler-table th {
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.ler-table td {
  color: #1f2937;
  font-size: 0.875rem;
}

.ler-table tbody tr:hover {
  background: #f8fafc;
}

/* Responsive Design for New Components */
@media (max-width: 768px) {
  .tab-nav {
    flex-direction: column;
  }
  
  .tab-button {
    justify-content: center;
    border-bottom: none;
    border-right: 3px solid transparent;
  }
  
  .tab-button.active {
    border-bottom: none;
    border-right-color: var(--ler-primary);
  }
  
  .ler-filters {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-group {
    flex-direction: column;
    align-items: stretch;
  }
  
  .top-performers-grid {
    grid-template-columns: 1fr;
  }
  
  .engagement-stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 480px) {
  .tab-pane {
    padding: 1rem;
  }
  
  .leaderboard-container {
    padding: 1rem;
  }
  
  .engagement-stats-grid {
    grid-template-columns: 1fr;
  }
  
  .performer-stats {
    grid-template-columns: 1fr;
  }
}

/* Dark Mode Support for New Components */
.ler-app.dark .tab-nav {
  background: var(--ler-boxdark);
  border-bottom-color: var(--ler-strokedark);
}

.ler-app.dark .tab-button {
  color: var(--ler-body-dark);
}

.ler-app.dark .tab-button:hover,
.ler-app.dark .tab-button.active {
  color: var(--ler-secondary);
  background: var(--ler-boxdark-2);
}

.ler-app.dark .tab-content {
  background: var(--ler-boxdark);
}

.ler-app.dark .top-performer-card,
.ler-app.dark .engagement-stat-card {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .analysis-section h4,
.ler-app.dark .leaderboard-section h3 {
  color: white;
  border-bottom-color: var(--ler-strokedark);
}

.ler-app.dark .ler-table {
  background: var(--ler-boxdark);
}

.ler-app.dark .ler-table thead {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .ler-table th,
.ler-app.dark .ler-table td {
  border-bottom-color: var(--ler-strokedark);
  color: #f3f4f6;
}

.ler-app.dark .ler-table tbody tr:hover {
  background: var(--ler-boxdark-2);
}

/* Historical Data Styles */
.data-freshness-indicator {
  margin-left: 16px;
  font-size: 12px;
}

.freshness-indicator {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: var(--ler-success);
  font-weight: 500;
}

.historical-data-section {
  margin-top: 24px;
  border-top: 1px solid #e5e7eb;
  padding-top: 24px;
}

.learner-detail-header {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 24px;
  padding-bottom: 16px;
  border-bottom: 1px solid #e5e7eb;
}

.learner-avatar-large {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  overflow: hidden;
  background: #f3f4f6;
  display: flex;
  align-items: center;
  justify-content: center;
}

.learner-avatar-large img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-placeholder-large {
  font-size: 24px;
  font-weight: 600;
  color: var(--ler-body);
}

.learner-basic-info h2 {
  margin: 0 0 4px 0;
  font-size: 24px;
  font-weight: 600;
  color: #1f2937;
}

.learner-email {
  color: var(--ler-body);
  margin: 0 0 4px 0;
  font-size: 14px;
}

.learner-registered {
  color: var(--ler-meta-2);
  margin: 0;
  font-size: 12px;
}

.learner-stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  background: white;
  padding: 16px;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  text-align: center;
}

.stat-value {
  font-size: 24px;
  font-weight: 700;
  color: var(--ler-primary);
  margin-bottom: 4px;
}

.stat-label {
  font-size: 12px;
  color: var(--ler-body);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Activity Timeline */
.activity-timeline {
  max-height: 400px;
  overflow-y: auto;
  padding: 16px 0;
}

.timeline-item {
  display: flex;
  align-items: flex-start;
  margin-bottom: 16px;
  position: relative;
}

.timeline-item:not(:last-child)::before {
  content: '';
  position: absolute;
  left: 8px;
  top: 24px;
  bottom: -16px;
  width: 2px;
  background: #e5e7eb;
}

.timeline-marker {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: var(--ler-primary);
  margin-right: 12px;
  margin-top: 4px;
  position: relative;
  z-index: 1;
}

.timeline-content {
  flex: 1;
}

.activity-type {
  font-size: 12px;
  color: var(--ler-primary);
  text-transform: uppercase;
  font-weight: 600;
  margin-bottom: 2px;
}

.activity-title {
  font-weight: 500;
  color: #1f2937;
  margin-bottom: 2px;
}

.activity-date {
  font-size: 12px;
  color: var(--ler-meta-2);
}

/* Progress Trends */
.progress-trends {
  padding: 16px 0;
}

.trends-summary {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.summary-stat {
  text-align: center;
  padding: 12px;
  background: #f8fafc;
  border-radius: 6px;
}

.summary-stat .stat-value {
  font-size: 20px;
  font-weight: 700;
  color: var(--ler-primary);
  display: block;
}

.summary-stat .stat-label {
  font-size: 11px;
  color: var(--ler-body);
  text-transform: uppercase;
  margin-top: 4px;
}

.trends-chart {
  background: white;
  padding: 16px;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
}

/* Quiz Performance */
.quiz-performance {
  padding: 16px 0;
}

.quiz-history-list {
  max-height: 400px;
  overflow-y: auto;
}

.quiz-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  margin-bottom: 8px;
  background: white;
}

.quiz-title {
  font-weight: 500;
  color: #1f2937;
  flex: 1;
}

.quiz-score {
  display: flex;
  align-items: center;
  gap: 8px;
}

.score-percentage {
  font-weight: 700;
  color: var(--ler-primary);
}

.score-details {
  font-size: 12px;
  color: var(--ler-meta-2);
}

.quiz-date {
  font-size: 12px;
  color: var(--ler-meta-2);
  min-width: 80px;
  text-align: right;
}

/* Enrollment History */
.enrollment-history {
  padding: 16px 0;
}

.enrollment-list {
  max-height: 400px;
  overflow-y: auto;
}

.enrollment-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  margin-bottom: 8px;
  background: white;
}

.enrollment-course {
  font-weight: 500;
  color: #1f2937;
  flex: 1;
}

.enrollment-action {
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  background: var(--ler-success);
  color: white;
}

.enrollment-date {
  font-size: 12px;
  color: var(--ler-meta-2);
  min-width: 80px;
  text-align: right;
}

/* Real-time Data Indicators */
.realtime-indicator {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 11px;
  color: var(--ler-success);
  background: #ecfdf5;
  padding: 2px 6px;
  border-radius: 4px;
  margin-left: 8px;
}

.realtime-pulse {
  width: 6px;
  height: 6px;
  background: var(--ler-success);
  border-radius: 50%;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

/* Historical Chart Placeholder */
.historical-chart-placeholder {
  height: 200px;
  background: #f8fafc;
  border: 2px dashed #d1d5db;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--ler-meta-2);
  font-style: italic;
}

/* Dark mode for historical data */
.ler-app.dark .historical-data-section {
  border-top-color: var(--ler-strokedark);
}

.ler-app.dark .learner-detail-header {
  border-bottom-color: var(--ler-strokedark);
}

.ler-app.dark .learner-basic-info h2 {
  color: white;
}

.ler-app.dark .stat-card {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .timeline-item:not(:last-child)::before {
  background: var(--ler-strokedark);
}

.ler-app.dark .activity-title {
  color: white;
}

.ler-app.dark .summary-stat {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .trends-chart,
.ler-app.dark .quiz-item,
.ler-app.dark .enrollment-item {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .quiz-title,
.ler-app.dark .enrollment-course {
  color: white;
}

.ler-app.dark .historical-chart-placeholder {
  background: var(--ler-boxdark-2);
  border-color: var(--ler-strokedark);
}

/* Funnel Visualization Styles for Courses */
.funnel-visualization {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 20px;
  background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
  border-radius: 12px;
  margin: 20px 0;
}

.funnel-stage {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 60px;
  border-radius: 8px;
  color: white;
  font-weight: 600;
  font-size: 14px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
  position: relative;
  margin: 4px 0;
}

.funnel-stage:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 12px -2px rgba(0, 0, 0, 0.15);
}

.funnel-stage span {
  padding: 0 16px;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

/* Top performer cards */
.top-performer-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 16px;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.top-performer-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.2);
}

.performer-rank {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 8px;
}

.performer-name {
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 4px;
}

.performer-score {
  font-size: 14px;
  opacity: 0.9;
  margin-bottom: 4px;
}

.performer-course {
  font-size: 12px;
  opacity: 0.8;
}

/* Rank badges and metrics styling */
.rank-badge {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 12px;
}

.completion-rate {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 12px;
}

.performance-score {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 12px;
}

.engagement-score {
  background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 12px;
}

.time-spent {
  background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 12px;
}

/* Animation for updating KPI values */
@keyframes kpiUpdate {
  0% {
    transform: scale(1);
    opacity: 1;
  }
  50% {
    transform: scale(1.05);
    opacity: 0.8;
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

.updating {
  animation: kpiUpdate 0.3s ease-in-out;
}

/* Courses-specific responsive grid */
.top-performers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-top: 16px;
}

/* Dark mode adjustments for courses */
.ler-app.dark .funnel-visualization {
  background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
}

.ler-app.dark .top-performer-card {
  background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
}

/* Responsive design for courses page */
@media (max-width: 768px) {
  .top-performers-grid {
    grid-template-columns: 1fr;
  }
  
  .funnel-stage {
    height: 50px;
    font-size: 12px;
  }
}

/* Enhanced Courses Page Styles */

/* Historical Button Active State */
.btn.active {
  background: #1d4ed8;
  color: white;
  border-color: #1d4ed8;
}

/* Funnel Chart Styles */
.funnel-chart {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
  padding: 2rem;
}

.funnel-stage {
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
  color: white;
  padding: 1rem;
  border-radius: 8px;
  text-align: center;
  position: relative;
  min-width: 200px;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
  transition: transform 0.2s ease;
}

.funnel-stage:hover {
  transform: translateY(-2px);
}

.stage-label {
  font-size: 0.875rem;
  font-weight: 500;
  margin-bottom: 0.5rem;
  opacity: 0.9;
}

.stage-value {
  font-size: 1.5rem;
  font-weight: 700;
}

/* Completion Analysis Styles */
.completion-analysis {
  padding: 1rem;
}

.completion-stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  text-align: center;
}

.stat-card h4 {
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.stat-card .stat-value {
  font-size: 1.875rem;
  font-weight: 700;
  color: #111827;
}

.stat-card .stat-value.positive {
  color: #059669;
}

.stat-card .stat-value.negative {
  color: #dc2626;
}

.course-completion-table {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.course-completion-table h4 {
  padding: 1rem;
  margin: 0;
  background: #f9fafb;
  border-bottom: 1px solid #e5e7eb;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

/* Drop-off Analysis Styles */
.dropoff-analysis {
  padding: 1rem;
}

.dropoff-summary {
  background: white;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
}

.dropoff-summary h4 {
  margin-bottom: 1rem;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

.dropoff-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.dropoff-stats .stat {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.dropoff-stats .stat-label {
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.dropoff-stats .stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #dc2626;
}

.dropoff-points-table {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.dropoff-points-table h4 {
  padding: 1rem;
  margin: 0;
  background: #f9fafb;
  border-bottom: 1px solid #e5e7eb;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

.high-dropoff {
  background-color: #fef2f2;
}

.high-dropoff .dropoff-rate {
  color: #dc2626;
  font-weight: 600;
}

/* Leaderboard Styles */
.leaderboard-section {
  padding: 1rem;
}

.course-leaderboard {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
}

.course-leaderboard h4 {
  padding: 1rem;
  margin: 0;
  background: #f9fafb;
  border-bottom: 1px solid #e5e7eb;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

.leaderboard-table {
  overflow-x: auto;
}

.rank-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: #e5e7eb;
  font-size: 0.75rem;
  font-weight: 600;
  color: #374151;
}

.rank-1 .rank-badge {
  background: linear-gradient(135deg, #ffd700, #ffed4e);
  color: #92400e;
}

.rank-2 .rank-badge {
  background: linear-gradient(135deg, #c0c0c0, #e5e7eb);
  color: #374151;
}

.rank-3 .rank-badge {
  background: linear-gradient(135deg, #cd7f32, #d97706);
  color: white;
}

.course-info {
  display: flex;
  flex-direction: column;
}

.course-name {
  font-weight: 500;
  color: #111827;
  margin-bottom: 0.125rem;
}

.course-category {
  font-size: 0.75rem;
  color: #6b7280;
}

.progress-indicator {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.progress-bar {
  flex: 1;
  height: 8px;
  background: #f3f4f6;
  border-radius: 4px;
  overflow: hidden;
  min-width: 60px;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #10b981, #059669);
  border-radius: 4px;
  transition: width 0.3s ease;
}

.progress-text {
  font-size: 0.75rem;
  font-weight: 500;
  color: #374151;
  min-width: 35px;
}

/* Learner Leaderboard */
.learner-leaderboard {
  background: white;
  border-radius: 8px;
  padding: 1rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.learner-leaderboard h4 {
  margin-bottom: 1rem;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

.learners-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.learner-card {
  background: #f9fafb;
  border-radius: 8px;
  padding: 1rem;
  text-align: center;
  position: relative;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.learner-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.learner-card.rank-1 {
  background: linear-gradient(135deg, #fef3c7, #fde68a);
  border: 2px solid #fbbf24;
}

.learner-card.rank-2 {
  background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
  border: 2px solid #9ca3af;
}

.learner-card.rank-3 {
  background: linear-gradient(135deg, #fed7aa, #fdba74);
  border: 2px solid #f97316;
}

.learner-rank {
  position: absolute;
  top: -8px;
  right: 1rem;
  background: #3b82f6;
  color: white;
  padding: 0.25rem 0.5rem;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 600;
}

.learner-card.rank-1 .learner-rank {
  background: #f59e0b;
}

.learner-card.rank-2 .learner-rank {
  background: #6b7280;
}

.learner-card.rank-3 .learner-rank {
  background: #ea580c;
}

.learner-avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  overflow: hidden;
  margin: 0 auto 0.5rem;
}

.learner-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.learner-info h5 {
  margin: 0 0 0.5rem 0;
  font-size: 1rem;
  font-weight: 600;
  color: #111827;
}

.learner-stats {
  display: flex;
  justify-content: space-around;
  gap: 1rem;
}

.learner-stats .stat {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.learner-stats .stat-value {
  font-size: 1.125rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.125rem;
}

.learner-stats .stat-label {
  font-size: 0.75rem;
  color: #6b7280;
}

/* Data Freshness Indicator */
.data-freshness-indicator {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 0.75rem;
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 6px;
  font-size: 0.875rem;
}

.realtime-indicator {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #22c55e;
}

.realtime-indicator.pulse {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.freshness-text {
  color: #166534;
  font-weight: 500;
}

/* KPI Number Styling */
.kpi-number {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
}

/* Enhanced Responsive Design for Courses */
@media (max-width: 768px) {
  .completion-stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .dropoff-stats {
    grid-template-columns: 1fr;
  }
  
  .learners-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .funnel-stage {
    min-width: 150px;
  }
  
  .progress-indicator {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.25rem;
  }
  
  .progress-bar {
    width: 100%;
  }
}

@media (max-width: 480px) {
  .completion-stats-grid {
    grid-template-columns: 1fr;
  }
  
  .learners-grid {
    grid-template-columns: 1fr;
  }
  
  .funnel-stage {
    min-width: 120px;
    padding: 0.75rem;
  }
  
  .stage-value {
    font-size: 1.25rem;
  }
}

/* Assessment Page Specific Styles */
.performance-metrics-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin: 16px 0;
}

.metric-card {
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
  color: white;
  padding: 16px;
  border-radius: 8px;
  text-align: center;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.metric-card h4 {
  font-size: 14px;
  margin-bottom: 8px;
  opacity: 0.9;
}

.metric-value {
  font-size: 18px;
  font-weight: 600;
}

/* Difficulty Analysis Styles */
.difficulty-breakdown {
  display: flex;
  flex-direction: column;
  gap: 12px;
  padding: 16px;
}

.difficulty-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 12px;
  background: #f8fafc;
  border-radius: 6px;
}

.difficulty-label {
  padding: 4px 8px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 12px;
  color: white;
}

.difficulty-label.easy {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.difficulty-label.medium {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.difficulty-label.hard {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.difficulty-count {
  font-weight: 600;
  color: #374151;
}

/* Activity List Styles */
.activity-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  max-height: 300px;
  overflow-y: auto;
  padding: 16px;
}

.activity-item {
  display: grid;
  grid-template-columns: 2fr 2fr 1fr 1fr;
  gap: 12px;
  padding: 12px;
  background: #f8fafc;
  border-radius: 6px;
  border-left: 4px solid #3b82f6;
  transition: all 0.3s ease;
}

.activity-item:hover {
  background: #f1f5f9;
  transform: translateX(4px);
}

.activity-user {
  font-weight: 600;
  color: #374151;
}

.activity-assessment {
  color: #6b7280;
  font-size: 14px;
}

.activity-score {
  font-weight: 600;
  padding: 2px 6px;
  border-radius: 4px;
  text-align: center;
  font-size: 12px;
}

.activity-score.passed {
  background: #d1fae5;
  color: #065f46;
}

.activity-score.failed {
  background: #fee2e2;
  color: #991b1b;
}

.activity-time {
  font-size: 12px;
  color: #9ca3af;
  text-align: right;
}

/* Performance Distribution Styles */
.performance-distribution {
  display: flex;
  flex-direction: column;
  gap: 16px;
  padding: 16px;
}

.score-range {
  display: flex;
  align-items: center;
  gap: 12px;
}

.range-label {
  min-width: 80px;
  font-weight: 600;
  font-size: 14px;
  color: #374151;
}

.range-bar {
  flex: 1;
  height: 20px;
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
  border-radius: 10px;
  transition: width 0.3s ease;
}

.range-count {
  min-width: 40px;
  text-align: right;
  font-weight: 600;
  color: #374151;
}

/* Difficulty Badge in Tables */
.difficulty-badge {
  padding: 4px 8px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 11px;
  color: white;
  text-transform: uppercase;
}

.difficulty-badge.easy {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.difficulty-badge.medium {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.difficulty-badge.hard {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

/* Dark mode adjustments for assessments */
.ler-app.dark .metric-card {
  background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
}

.ler-app.dark .difficulty-item,
.ler-app.dark .activity-item {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .difficulty-count,
.ler-app.dark .activity-user,
.ler-app.dark .range-label,
.ler-app.dark .range-count {
  color: white;
}

.ler-app.dark .activity-assessment {
  color: var(--ler-body-dark);
}

.ler-app.dark .activity-time {
  color: var(--ler-meta-1);
}

/* Mobile responsiveness for assessments */
@media (max-width: 768px) {
  .performance-metrics-grid {
    grid-template-columns: 1fr;
  }
  
  .activity-item {
    grid-template-columns: 1fr;
    gap: 8px;
  }
  
  .activity-time {
    text-align: left;
  }
  
  .score-range {
    flex-direction: column;
    align-items: stretch;
    gap: 8px;
  }
  
  .range-label {
    min-width: auto;
  }
  
  .range-count {
    text-align: left;
  }
}

/* Admin Dashboard Specific Styles */
.admin-section {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
}

.admin-section h3 {
  margin: 0 0 16px 0;
  font-size: 16px;
  font-weight: 600;
  color: #111827;
}

.admin-actions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 12px;
}

.admin-action-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 16px 12px;
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-align: center;
}

.admin-action-card:hover {
  background: #f3f4f6;
  border-color: #3b82f6;
  transform: translateY(-2px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.action-icon {
  font-size: 24px;
}

.action-title {
  font-weight: 600;
  color: #111827;
  font-size: 14px;
}

.action-desc {
  font-size: 12px;
  color: #6b7280;
}

/* System Health Styles */
.health-checks {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.health-check-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  border-radius: 6px;
  background: #f9fafb;
}

.health-check-item.healthy {
  background: #ecfdf5;
  border-left: 4px solid #10b981;
}

.health-check-item.warning {
  background: #fffbeb;
  border-left: 4px solid #f59e0b;
}

.health-check-item.error {
  background: #fef2f2;
  border-left: 4px solid #ef4444;
}

.health-icon {
  font-size: 18px;
}

.health-details {
  flex: 1;
}

.health-name {
  font-weight: 600;
  color: #111827;
  font-size: 14px;
}

.health-value {
  font-size: 13px;
  color: #6b7280;
}

/* Admin Activity Styles */
.admin-activity-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
  max-height: 300px;
  overflow-y: auto;
}

.admin-activity-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 8px 12px;
  border-radius: 6px;
  background: #f9fafb;
  transition: background 0.3s ease;
}

.admin-activity-item:hover {
  background: #f3f4f6;
}

.activity-icon {
  font-size: 16px;
  width: 24px;
  text-align: center;
}

.activity-content {
  flex: 1;
}

.activity-title {
  font-weight: 500;
  color: #111827;
  font-size: 14px;
}

.activity-time {
  font-size: 12px;
  color: #6b7280;
}

/* Data Management Styles */
.data-management-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
}

.data-management-card {
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 16px;
  text-align: center;
}

.data-management-card h4 {
  margin: 0 0 8px 0;
  font-size: 14px;
  font-weight: 600;
  color: #111827;
}

.data-stat {
  font-size: 24px;
  font-weight: 700;
  color: #3b82f6;
  margin-bottom: 4px;
}

.data-description {
  font-size: 12px;
  color: #6b7280;
}

/* System Logs Styles */
.logs-container {
  max-height: 400px;
  overflow-y: auto;
  background: #f9fafb;
  border-radius: 6px;
  padding: 16px;
}

.logs-list {
  font-family: 'Courier New', monospace;
  font-size: 13px;
}

.log-entry {
  display: grid;
  grid-template-columns: 150px 80px 1fr;
  gap: 12px;
  padding: 4px 0;
  border-bottom: 1px solid #e5e7eb;
}

.log-entry:last-child {
  border-bottom: none;
}

.log-time {
  color: #6b7280;
}

.log-level {
  font-weight: 600;
  padding: 2px 6px;
  border-radius: 3px;
  font-size: 11px;
  text-align: center;
}

.log-entry.info .log-level {
  background: #dbeafe;
  color: #1d4ed8;
}

.log-entry.warning .log-level {
  background: #fef3c7;
  color: #d97706;
}

.log-entry.error .log-level {
  background: #fee2e2;
  color: #dc2626;
}

.log-message {
  color: #111827;
}

/* Settings Form Styles */
.settings-form {
  padding: 20px 0;
}

.settings-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 24px;
}

.setting-item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.setting-item label {
  font-weight: 600;
  color: #111827;
  font-size: 14px;
}

.setting-item select,
.setting-item input[type="number"] {
  padding: 8px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  background: white;
}

.setting-item input[type="checkbox"] {
  width: 18px;
  height: 18px;
}

.settings-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  padding-top: 20px;
  border-top: 1px solid #e5e7eb;
}

/* Status-specific KPI styling */
.status-healthy {
  color: #10b981 !important;
}

.status-warning {
  color: #f59e0b !important;
}

.status-error {
  color: #ef4444 !important;
}

/* Chart actions styling */
.chart-actions {
  display: flex;
  gap: 8px;
}

.btn-sm {
  padding: 6px 12px;
  font-size: 12px;
}

/* Dark mode adjustments for admin dashboard */
.ler-app.dark .admin-section {
  background: var(--ler-boxdark);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .admin-section h3 {
  color: white;
}

.ler-app.dark .admin-action-card {
  background: var(--ler-boxdark-2);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .admin-action-card:hover {
  background: var(--ler-boxdark);
}

.ler-app.dark .action-title {
  color: white;
}

.ler-app.dark .action-desc {
  color: var(--ler-body-dark);
}

.ler-app.dark .health-check-item {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .health-name {
  color: white;
}

.ler-app.dark .health-value {
  color: var(--ler-body-dark);
}

.ler-app.dark .admin-activity-item {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .admin-activity-item:hover {
  background: var(--ler-boxdark);
}

/* ===== ASSESSMENT PAGE SPECIFIC STYLES ===== */

/* Performance Metrics Grid */
.performance-metrics-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.metric-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 1.25rem;
  text-align: center;
}

.metric-card h4 {
  margin: 0 0 0.5rem 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.metric-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--ler-primary);
}

/* Difficulty Analysis */
.difficulty-breakdown {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.difficulty-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem;
  background: #f8fafc;
  border-radius: 6px;
}

.difficulty-label {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.difficulty-label.easy {
  background: #dcfce7;
  color: #166534;
}

.difficulty-label.medium {
  background: #fef3c7;
  color: #92400e;
}

.difficulty-label.hard {
  background: #fee2e2;
  color: #991b1b;
}

.difficulty-count {
  font-weight: 700;
  color: #374151;
}

/* Recent Activity */
.activity-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.activity-item {
  display: grid;
  grid-template-columns: 1fr auto auto auto;
  gap: 1rem;
  padding: 0.75rem;
  background: #f8fafc;
  border-radius: 6px;
  align-items: center;
}

.activity-user {
  font-weight: 600;
  color: #374151;
}

.activity-assessment {
  color: #64748b;
  font-size: 0.875rem;
}

.activity-score {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  font-weight: 600;
  font-size: 0.875rem;
}

.activity-score.passed {
  background: #dcfce7;
  color: #166534;
}

.activity-score.failed {
  background: #fee2e2;
  color: #991b1b;
}

.activity-time {
  font-size: 0.75rem;
  color: #9ca3af;
}

/* Performance Distribution */
.performance-distribution {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.score-range {
  display: grid;
  grid-template-columns: 80px 1fr 60px;
  gap: 1rem;
  align-items: center;
}

.range-label {
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
}

.range-bar {
  height: 8px;
  background: linear-gradient(90deg, var(--ler-primary), var(--ler-secondary));
  border-radius: 4px;
  transition: width 0.3s ease;
}

.range-count {
  font-size: 0.875rem;
  font-weight: 600;
  color: #64748b;
  text-align: right;
}

/* Top Assessments Table Enhancements */
.rank-badge {
  background: linear-gradient(135deg, var(--ler-primary), var(--ler-secondary));
  color: white;
  padding: 0.25rem 0.5rem;
  border-radius: 20px;
  font-weight: 700;
  font-size: 0.75rem;
}

.completion-rate {
  color: var(--ler-success);
  font-weight: 600;
}

.performance-score {
  color: var(--ler-primary);
  font-weight: 600;
}

.difficulty-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.difficulty-badge.easy {
  background: #dcfce7;
  color: #166534;
}

.difficulty-badge.medium {
  background: #fef3c7;
  color: #92400e;
}

.difficulty-badge.hard {
  background: #fee2e2;
  color: #991b1b;
}

/* Responsive Adjustments for Assessments */
@media (max-width: 768px) {
  .activity-item {
    grid-template-columns: 1fr auto;
    gap: 0.5rem;
  }
  
  .activity-assessment,
  .activity-time {
    grid-column: 1 / -1;
    font-size: 0.75rem;
    margin-top: 0.25rem;
  }
  
  .score-range {
    grid-template-columns: 60px 1fr 50px;
  }
  
  .range-label {
    font-size: 0.75rem;
  }
}

/* ===== ENGAGEMENT PAGE SPECIFIC STYLES ===== */

/* Section Headers */
.engagement-section {
  margin-bottom: 3rem;
}

.section-header {
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #e5e7eb;
}

.section-header h2 {
  margin: 0 0 0.5rem 0;
  font-size: 1.75rem;
  font-weight: 700;
  color: #1f2937;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.section-description {
  margin: 0;
  font-size: 1rem;
  color: #6b7280;
  line-height: 1.5;
}

/* Enhanced KPI Cards with Explanations */
.kpi-header {
  margin-bottom: 1rem;
}

.kpi-header h3 {
  margin: 0 0 0.25rem 0;
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}

.kpi-explanation {
  margin: 0;
  font-size: 0.75rem;
  color: #9ca3af;
  line-height: 1.4;
  font-style: italic;
}

/* Retention Metrics Container */
.retention-metrics-container {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  padding: 1rem;
}

.retention-metric {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  background: #f8fafc;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  transition: all 0.3s ease;
}

.retention-metric:hover {
  background: #f1f5f9;
  border-color: var(--ler-primary);
  transform: translateY(-1px);
}

.metric-icon {
  font-size: 2rem;
  width: 3rem;
  height: 3rem;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--ler-primary), var(--ler-secondary));
  border-radius: 50%;
  flex-shrink: 0;
}

.metric-content {
  flex: 1;
  min-width: 0;
}

.metric-label {
  font-size: 1rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.25rem;
}

.metric-explanation {
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.5rem;
  line-height: 1.4;
}

.retention-metric .metric-value {
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--ler-primary);
  line-height: 1;
}

/* Session Analytics Container */
.session-analytics-container {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  padding: 1rem;
}

.session-metric {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  background: #f8fafc;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  transition: all 0.3s ease;
}

.session-metric:hover {
  background: #f1f5f9;
  border-color: var(--ler-secondary);
  transform: translateY(-1px);
}

.session-metric .metric-value {
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--ler-secondary);
  line-height: 1;
}

/* Stickiness Explanation */
.stickiness-explanation {
  margin-bottom: 1.5rem;
}

.explanation-box {
  background: linear-gradient(135deg, #fef3c7, #fed7aa);
  border: 1px solid #f59e0b;
  border-radius: 12px;
  padding: 1.5rem;
}

.explanation-box h4 {
  margin: 0 0 0.75rem 0;
  font-size: 1.125rem;
  font-weight: 700;
  color: #92400e;
}

.explanation-box p {
  margin: 0 0 1rem 0;
  font-size: 0.875rem;
  color: #92400e;
  line-height: 1.5;
}

.explanation-box ul {
  margin: 0;
  padding-left: 1.25rem;
  list-style-type: disc;
}

.explanation-box li {
  font-size: 0.875rem;
  color: #92400e;
  line-height: 1.4;
  margin-bottom: 0.25rem;
}

/* Cohort Table */
.cohort-table-container {
  overflow-x: auto;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
}

.cohort-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
}

.cohort-table th,
.cohort-table td {
  padding: 0.75rem 1rem;
  text-align: left;
  border-bottom: 1px solid #e5e7eb;
}

.cohort-table th {
  background: #f8fafc;
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.cohort-table td {
  font-size: 0.875rem;
  color: #4b5563;
}

.retention-cell {
  display: inline-block;
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  color: white;
  font-weight: 600;
  font-size: 0.75rem;
  min-width: 45px;
  text-align: center;
}

/* Heatmap Styles */
.heatmap-grid {
  display: flex;
  flex-direction: column;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  overflow: hidden;
  background: white;
}

.heatmap-header {
  background: #f8fafc;
  border-bottom: 1px solid #e5e7eb;
}

.hour-labels {
  display: grid;
  grid-template-columns: 80px repeat(24, 1fr);
  gap: 1px;
}

.corner-cell {
  padding: 0.5rem;
  background: #f8fafc;
  border-right: 1px solid #e5e7eb;
}

.hour-label {
  padding: 0.5rem 0.25rem;
  text-align: center;
  font-size: 0.75rem;
  font-weight: 600;
  color: #6b7280;
  background: #f8fafc;
}

.heatmap-body {
  display: flex;
  flex-direction: column;
}

.heatmap-row {
  display: grid;
  grid-template-columns: 80px repeat(24, 1fr);
  gap: 1px;
  border-bottom: 1px solid #e5e7eb;
}

.heatmap-row:last-child {
  border-bottom: none;
}

.day-label {
  padding: 0.75rem 1rem;
  background: #f8fafc;
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
  display: flex;
  align-items: center;
  border-right: 1px solid #e5e7eb;
}

.heatmap-cell {
  padding: 0.5rem 0.25rem;
  text-align: center;
  font-size: 0.75rem;
  font-weight: 600;
  color: white;
  cursor: pointer;
  transition: all 0.2s;
  min-height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.heatmap-cell:hover {
  transform: scale(1.1);
  z-index: 10;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.heatmap-legend {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 1rem;
  background: #f8fafc;
  border-top: 1px solid #e5e7eb;
  font-size: 0.875rem;
  color: #6b7280;
}

.legend-gradient {
  width: 100px;
  height: 20px;
  background: linear-gradient(to right, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 1));
  border-radius: 4px;
}

/* Chart Visualizations */
.simple-chart-container {
  padding: 2rem;
}

.chart-legend {
  display: flex;
  justify-content: center;
  gap: 2rem;
  margin-bottom: 2rem;
}

.legend-item {
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
}

.legend-item.dau { color: #3b82f6; }
.legend-item.wau { color: #10b981; }
.legend-item.mau { color: #f59e0b; }

.trend-visualization {
  min-height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.trend-bars {
  display: flex;
  align-items: end;
  gap: 2rem;
  height: 150px;
}

.trend-bar {
  min-width: 80px;
  border-radius: 8px 8px 0 0;
  display: flex;
  align-items: end;
  justify-content: center;
  position: relative;
  transition: all 0.3s ease;
}

.trend-bar:hover {
  transform: translateY(-5px);
}

.trend-bar.dau { background: linear-gradient(to top, #3b82f6, #60a5fa); }
.trend-bar.wau { background: linear-gradient(to top, #10b981, #34d399); }
.trend-bar.mau { background: linear-gradient(to top, #f59e0b, #fbbf24); }

.bar-value {
  position: absolute;
  bottom: 10px;
  left: 50%;
  transform: translateX(-50%);
  color: white;
  font-weight: 600;
  font-size: 0.75rem;
  text-align: center;
  writing-mode: vertical-rl;
  text-orientation: mixed;
}

/* Stickiness Visualization */
.stickiness-visualization {
  padding: 2rem;
  text-align: center;
}

.stickiness-gauge {
  margin-bottom: 2rem;
}

.gauge-container {
  display: inline-block;
  padding: 2rem;
  background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
  border-radius: 50%;
  border: 4px solid var(--ler-primary);
}

.gauge-value {
  font-size: 2.5rem;
  font-weight: 700;
  color: var(--ler-primary);
  line-height: 1;
}

.gauge-label {
  font-size: 0.875rem;
  color: #6b7280;
  margin-top: 0.5rem;
}

.stickiness-timeline {
  display: flex;
  justify-content: space-between;
  gap: 1rem;
}

.timeline-point {
  text-align: center;
  padding: 0.5rem;
  background: #f8fafc;
  border-radius: 8px;
  flex: 1;
}

.point-date {
  font-size: 0.75rem;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.point-value {
  font-size: 1rem;
  font-weight: 600;
  color: var(--ler-primary);
}

/* Responsive Adjustments for Engagement */
@media (max-width: 768px) {
  .retention-metric,
  .session-metric {
    flex-direction: column;
    text-align: center;
    gap: 0.75rem;
  }
  
  .metric-icon {
    width: 2.5rem;
    height: 2.5rem;
    font-size: 1.5rem;
  }
  
  .heatmap-row {
    grid-template-columns: 60px repeat(24, 1fr);
  }
  
  .day-label {
    padding: 0.5rem 0.75rem;
    font-size: 0.75rem;
  }
  
  .hour-label {
    padding: 0.25rem;
    font-size: 0.625rem;
  }
  
  .heatmap-cell {
    min-height: 30px;
    font-size: 0.625rem;
  }
  
  .chart-legend {
    flex-direction: column;
    gap: 1rem;
  }
  
  .trend-bars {
    gap: 1rem;
  }
  
  .trend-bar {
    min-width: 60px;
  }
  
  .stickiness-timeline {
    flex-direction: column;
  }
}

.ler-app.dark .activity-title {
  color: white;
}

.ler-app.dark .activity-time {
  color: var(--ler-body-dark);
}

.ler-app.dark .data-management-card {
  background: var(--ler-boxdark-2);
  border-color: var(--ler-strokedark);
}

.ler-app.dark .data-management-card h4 {
  color: white;
}

.ler-app.dark .data-description {
  color: var(--ler-body-dark);
}

.ler-app.dark .logs-container {
  background: var(--ler-boxdark-2);
}

.ler-app.dark .log-entry {
  border-color: var(--ler-strokedark);
}

.ler-app.dark .log-message {
  color: white;
}

.ler-app.dark .setting-item label {
  color: white;
}

.ler-app.dark .setting-item select,
.ler-app.dark .setting-item input[type="number"] {
  background: var(--ler-form-input);
  border-color: var(--ler-strokedark);
  color: white;
}

.ler-app.dark .settings-actions {
  border-color: var(--ler-strokedark);
}

/* Mobile responsiveness for admin dashboard */
@media (max-width: 768px) {
  .admin-actions-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .data-management-grid {
    grid-template-columns: 1fr;
  }
  
  .settings-grid {
    grid-template-columns: 1fr;
  }
  
  .settings-actions {
    flex-direction: column;
  }
  
  .log-entry {
    grid-template-columns: 1fr;
    gap: 4px;
  }
  
  .log-time,
  .log-level {
    font-size: 11px;
  }
}

/* Enhanced Community Analytics Styles */

/* Filter Section */
.filter-section {
    display: flex;
    gap: 1.5rem;
    align-items: center;
    flex-wrap: wrap;
    padding: 1.5rem;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.filter-label {
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
    font-size: 0.875rem;
}

.filter-select {
    padding: 0.5rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: white;
    min-width: 180px;
    font-size: 0.875rem;
    transition: border-color 0.2s;
}

.filter-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Enhanced KPI Cards */
.kpi-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.kpi-icon {
    font-size: 1.25rem;
}

.kpi-description {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.25rem;
    line-height: 1.3;
}

/* Chart Containers */
.chart-full-width {
    grid-column: 1 / -1;
}

.chart-bar .chart-container {
    height: 300px;
}

.chart-doughnut .chart-container {
    height: 250px;
}

.chart-header {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.chart-info {
    margin: 0;
}

.chart-info p {
    font-size: 0.875rem;
    color: #6b7280;
    margin: 0;
}

.chart-legend {
    margin-top: 1rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    justify-content: center;
}

/* Forum Items */
.top-forums-container {
    max-height: 400px;
    overflow-y: auto;
}

.top-forums-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.forum-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s;
}

.forum-item:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}

.forum-item.loading {
    opacity: 0.6;
    animation: pulse 2s infinite;
}

.forum-info {
    flex: 1;
    margin-right: 1rem;
}

.forum-info h4 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.forum-info p {
    margin: 0 0 0.5rem 0;
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.4;
}

.forum-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.75rem;
    color: #9ca3af;
}

.forum-meta span {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.forum-stats {
    text-align: right;
    min-width: 80px;
}

.post-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
}

.post-label {
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.reply-count {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 0.25rem;
}

/* Group Items */
.top-groups-container {
    max-height: 400px;
    overflow-y: auto;
}

.top-groups-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.group-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1rem;
    background: #fefefe;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s;
}

.group-item:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}

.group-item.loading {
    opacity: 0.6;
    animation: pulse 2s infinite;
}

.group-info {
    flex: 1;
    margin-right: 1rem;
}

.group-info h4 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.group-info p {
    margin: 0 0 0.5rem 0;
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.4;
}

.group-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.75rem;
    color: #9ca3af;
}

.group-meta span {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.group-stats {
    text-align: right;
    min-width: 80px;
}

.member-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1;
}

.member-label {
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.activity-score {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 0.25rem;
}

/* Engagement Metrics */
.engagement-metrics {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding: 0.5rem 0;
}

.metric-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s;
}

.metric-item:hover {
    background: #f1f5f9;
    transform: translateY(-1px);
}

.metric-icon {
    font-size: 1.5rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    color: white;
    flex-shrink: 0;
}

.metric-content {
    flex: 1;
}

.metric-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
}

.metric-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.25rem;
}

.metric-description {
    font-size: 0.75rem;
    color: #6b7280;
    line-height: 1.3;
}

/* Group Insights */
.insights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1rem;
}

.insight-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
}

.insight-item:hover {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.insight-icon {
    font-size: 1.75rem;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    border-radius: 12px;
    color: white;
    flex-shrink: 0;
}

.insight-content {
    flex: 1;
}

.insight-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.insight-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.25rem;
}

.insight-description {
    font-size: 0.75rem;
    color: #6b7280;
    line-height: 1.4;
}

/* Responsive Design for Community */
@media (max-width: 768px) {
    .filter-section {
        flex-direction: column;
        align-items: stretch;
        gap: 1rem;
    }
    
    .filter-group {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
    }
    
    .filter-select {
        min-width: auto;
        width: 100%;
    }
    
    .forum-item,
    .group-item {
        flex-direction: column;
        gap: 1rem;
    }
    
    .forum-info,
    .group-info {
        margin-right: 0;
    }
    
    .forum-stats,
    .group-stats {
        text-align: left;
        min-width: auto;
    }
    
    .forum-meta,
    .group-meta {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .insights-grid {
        grid-template-columns: 1fr;
    }
    
    .insight-item {
        padding: 1rem;
    }
    
    .insight-icon {
        width: 40px;
        height: 40px;
        font-size: 1.5rem;
    }
    
    .metric-item {
        padding: 0.75rem;
    }
    
    .metric-icon {
        width: 35px;
        height: 35px;
        font-size: 1.25rem;
    }
}

/* ============================================================================
   GAMIFICATION STYLES
   ========================================================================== */

/* Badge Grid Styling */
.badges-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.badge-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.badge-item:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.badge-item.loading {
    opacity: 0.6;
    animation: pulse 2s infinite;
}

.badge-icon {
    font-size: 2rem;
    margin-right: 1rem;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    color: white;
}

.badge-details {
    flex: 1;
}

.badge-details h4 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
    font-weight: 600;
    color: #2d3748;
}

.badge-details p {
    margin: 0;
    font-size: 0.875rem;
    color: #718096;
}

.badge-stats {
    text-align: center;
    min-width: 60px;
}

.earned-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2b6cb0;
    line-height: 1;
}

.earned-label {
    font-size: 0.75rem;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* Learners Table Styling */
.learners-table-container {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
}

.table-wrapper {
    overflow-x: auto;
}

.learners-table {
    width: 100%;
    border-collapse: collapse;
}

.learners-table th {
    background: #f7fafc;
    padding: 0.75rem;
    text-align: left;
    font-weight: 600;
    color: #2d3748;
    font-size: 0.875rem;
    border-bottom: 1px solid #e2e8f0;
}

.learners-table td {
    padding: 0.75rem;
    border-bottom: 1px solid #f1f5f9;
    color: #4a5568;
}

.learners-table tr:hover {
    background: #f8fafc;
}

.loading-row {
    text-align: center;
    padding: 2rem !important;
    color: #718096;
    font-style: italic;
}

/* Leaderboard Styling */
.leaderboard-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 8px;
}

.control-group {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    min-width: 150px;
}

.control-group label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #2d3748;
}

.filter-select,
.search-input {
    padding: 0.5rem;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 0.875rem;
    background: white;
    transition: border-color 0.2s ease;
}

.filter-select:focus,
.search-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.leaderboard-table-container {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.leaderboard-table {
    width: 100%;
    border-collapse: collapse;
}

.leaderboard-table th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem 0.75rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    position: relative;
}

.leaderboard-table th.sortable {
    cursor: pointer;
    user-select: none;
    transition: background-color 0.2s ease;
}

.leaderboard-table th.sortable:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.sort-icon {
    position: absolute;
    right: 0.5rem;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.7;
    font-style: normal;
}

.leaderboard-table td {
    padding: 1rem 0.75rem;
    border-bottom: 1px solid #f1f5f9;
    color: #4a5568;
    vertical-align: middle;
}

.leaderboard-table tr:hover {
    background: #f8fafc;
}

.rank-col {
    width: 80px;
    text-align: center;
    font-weight: 700;
    font-size: 1.1rem;
}

.learner-col {
    min-width: 200px;
}

.badges-col,
.points-col,
.score-col {
    width: 120px;
    text-align: center;
    font-weight: 600;
}

/* Trophy icons for top 3 */
.leaderboard-table tbody tr:nth-child(1) .rank-col::before {
    content: "🥇 ";
}

.leaderboard-table tbody tr:nth-child(2) .rank-col::before {
    content: "🥈 ";
}

.leaderboard-table tbody tr:nth-child(3) .rank-col::before {
    content: "🥉 ";
}

/* Engagement Levels Styling */
.engagement-levels-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.engagement-level {
    padding: 1.5rem;
    border-radius: 12px;
    text-align: center;
    transition: transform 0.2s ease;
}

.engagement-level:hover {
    transform: translateY(-2px);
}

.engagement-level.high {
    background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
    color: white;
}

.engagement-level.medium {
    background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
    color: white;
}

.engagement-level.low {
    background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
    color: white;
}

.level-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.level-info {
    text-align: center;
}

.level-label {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.level-description {
    font-size: 0.8rem;
    opacity: 0.9;
    margin-bottom: 0.5rem;
}

.level-count {
    font-size: 1.5rem;
    font-weight: 700;
}

/* Chart Container Variations */
.chart-container.chart-line,
.chart-container.chart-area {
    height: 300px;
    position: relative;
}

.chart-container.chart-doughnut {
    height: 250px;
    position: relative;
}

.chart-container.chart-bar {
    height: 280px;
    position: relative;
}

.chart-full-width {
    grid-column: 1 / -1;
}

/* Table Pagination */
.table-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.pagination-info {
    font-size: 0.875rem;
    color: #718096;
}

.pagination-controls {
    display: flex;
    gap: 0.5rem;
}

.pagination-btn {
    padding: 0.5rem 0.75rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.875rem;
    color: #374151;
    font-weight: 500;
    transition: all 0.2s ease;
}

.pagination-btn:hover:not(:disabled) {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.pagination-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    color: #9ca3af;
}

.pagination-btn.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

/* Enhanced KPI Cards for Gamification */
.ler-kpi-card .kpi-header {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.ler-kpi-card .kpi-icon {
    font-size: 1.5rem;
    margin-right: 0.75rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 8px;
    color: white;
}

.ler-kpi-card h3 {
    margin: 0;
    font-size: 0.875rem;
    font-weight: 600;
    color: #4a5568;
}

.kpi-description {
    font-size: 0.75rem;
    color: #718096;
    margin-top: 0.25rem;
    line-height: 1.3;
}

/* Gamification Mobile Responsive */
@media (max-width: 768px) {
    .badges-grid {
        grid-template-columns: 1fr;
    }
    
    .leaderboard-controls {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .control-group {
        min-width: auto;
    }
    
    .engagement-levels-grid {
        grid-template-columns: 1fr;
    }
    
    .leaderboard-table {
        font-size: 0.875rem;
    }
    
    .leaderboard-table th,
    .leaderboard-table td {
        padding: 0.5rem 0.25rem;
    }
}

@media (max-width: 480px) {
    .badge-item {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .badge-icon {
        margin-right: 0;
        margin-bottom: 0.5rem;
    }
    
    .table-pagination {
        flex-direction: column;
        gap: 0.75rem;
    }
}