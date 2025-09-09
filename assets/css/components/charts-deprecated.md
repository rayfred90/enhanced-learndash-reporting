/**
 * Charts Component
 * Chart containers, controls, and chart-specific styling
 */

/* Modern Bar Chart Styling - Orange & Black Theme */
.ler-chart {
  width: 100%;
  height: 300px;
  position: relative;
  background: #ffffff;
  border-radius: 8px;
  padding: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
}

.ler-chart canvas {
  width: 100% !important;
  height: 100% !important;
  max-width: calc(100% - 2rem);
  max-height: calc(100% - 2rem);
  border-radius: 4px;
}

.ler-chart-small {
  height: 200px;
  padding: 1rem;
}

.ler-mini-chart {
  height: 100px;
  margin-top: 1rem;
  padding: 0.75rem;
}

/* Enhanced Chart Container with Better Centering */
.chart-container {
  width: 100%;
  height: 300px;
  position: relative;
  overflow: hidden;
  padding: 1rem;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  justify-content: center;
}

.chart-container canvas {
  width: calc(100% - 2rem) !important;
  height: calc(100% - 2rem) !important;
  max-width: 100%;
  max-height: 100%;
}

/* Chart Content Wrapper for Better Spacing */
.ler-chart-content {
  position: relative;
  width: 100%;
  height: 100%;
  padding: 1rem;
  box-sizing: border-box;
}

.ler-chart-content .ler-chart {
  padding: 0.75rem;
  height: calc(100% - 1.5rem);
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

.no-data small {
  font-size: 0.75rem;
  color: #9ca3af;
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

/* LER-prefixed completion classes for new component system */
.ler-completion-list {
  min-height: 300px;
  max-height: 400px;
  overflow-y: auto;
}

.ler-completion-item {
  display: flex;
  align-items: center;
  padding: 0.75rem 1rem;
  border-bottom: 1px solid #f3f4f6;
  transition: background-color 0.2s ease;
}

.ler-completion-item:hover {
  background-color: #f9fafb;
}

.ler-completion-item:last-child {
  border-bottom: none;
}

.ler-completion-rank {
  font-weight: 600;
  color: #6b7280;
  min-width: 30px;
  font-size: 0.875rem;
}

.ler-completion-course {
  flex: 1;
  margin-left: 0.75rem;
  font-size: 0.875rem;
  color: #111827;
  line-height: 1.4;
}

.ler-completion-course .ler-course-title {
  font-weight: 500;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.ler-course-title {
  font-weight: 500;
  margin-bottom: 0.25rem;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.ler-completion-course:hover {
  color: var(--ler-primary);
  cursor: pointer;
}

.ler-completion-rate {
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

.ler-completion-rate.ler-rate-high {
  background-color: #22c55e; /* Green for high completion rates */
  color: #ffffff;
}

.ler-completion-rate.ler-rate-medium {
  background-color: #f97316; /* Orange for medium completion rates */
  color: #ffffff;
}

.ler-completion-rate.ler-rate-low {
  background-color: #ef4444; /* Red for low completion rates */
  color: #ffffff;
}

.ler-completion-pagination {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  border-top: 1px solid #f3f4f6;
  background: #fafbfc;
}

.ler-completion-item.ler-completion-loading {
  color: #9ca3af;
  font-style: italic;
}

.ler-completion-item.ler-completion-error {
  color: var(--ler-danger);
  font-style: italic;
}

.ler-completion-item.ler-completion-error .ler-completion-rank {
  color: var(--ler-danger);
}

/* Activity Feed Styles */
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

/* Custom Date Range Styles */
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

/* Mini Chart Container */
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

/* Chart Responsive Styles */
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

    .chart-container {
        height: 250px;
    }
    
    .chart-container-small {
        height: 180px;
    }
}

/* Doughnut Chart Center Text */
.ler-doughnut-center {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  pointer-events: none;
}

.ler-doughnut-value {
  font-size: var(--ler-font-size-2xl);
  font-weight: 700;
  color: #1f2937;
  margin: 0;
  line-height: 1;
}

.ler-doughnut-label {
  font-size: var(--ler-font-size-sm);
  color: var(--ler-body);
  margin: var(--ler-space-1) 0 0 0;
}

/* Chart Legends */
.ler-chart-legend {
  display: flex;
  flex-wrap: wrap;
  gap: var(--ler-space-4);
  justify-content: center;
  margin-top: var(--ler-space-4);
  padding-top: var(--ler-space-4);
  border-top: 1px solid #e5e7eb;
}

.ler-legend-item {
  display: flex;
  align-items: center;
  gap: var(--ler-space-2);
  font-size: var(--ler-font-size-sm);
}

.ler-legend-color {
  width: 12px;
  height: 12px;
  border-radius: var(--ler-radius-sm);
  flex-shrink: 0;
}

.ler-legend-label {
  color: #374151;
  font-weight: 500;
}

.ler-legend-value {
  color: var(--ler-body);
  font-weight: 400;
}

/* Heatmap Specific */
.ler-heatmap {
  padding: var(--ler-space-4);
}

.ler-heatmap-container {
  position: relative;
  overflow-x: auto;
  border-radius: var(--ler-radius);
}

.ler-heatmap-grid {
  display: grid;
  gap: 2px;
  background: #f3f4f6;
  padding: var(--ler-space-3);
  border-radius: var(--ler-radius);
  min-width: 600px;
}

.ler-heatmap-day {
  display: grid;
  grid-template-columns: 80px repeat(24, 1fr);
  gap: 2px;
  align-items: center;
}

.ler-heatmap-day-label {
  font-size: var(--ler-font-size-xs);
  font-weight: 500;
  color: #374151;
  padding: var(--ler-space-1);
}

.ler-heatmap-hour {
  aspect-ratio: 1;
  border-radius: var(--ler-radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: var(--ler-font-size-xs);
  font-weight: 500;
  color: white;
  cursor: pointer;
  transition: var(--ler-transition);
}

.ler-heatmap-hour:hover {
  transform: scale(1.1);
  z-index: 10;
  box-shadow: var(--ler-shadow-md);
}

.ler-heatmap-hour.intensity-0 { background: #f3f4f6; color: #9ca3af; }
.ler-heatmap-hour.intensity-1 { background: #dcfce7; color: #166534; }
.ler-heatmap-hour.intensity-2 { background: #bbf7d0; color: #15803d; }
.ler-heatmap-hour.intensity-3 { background: #86efac; color: #166534; }
.ler-heatmap-hour.intensity-4 { background: #4ade80; color: white; }
.ler-heatmap-hour.intensity-5 { background: #22c55e; color: white; }

.ler-heatmap-legend {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: var(--ler-space-2);
  margin-top: var(--ler-space-4);
  font-size: var(--ler-font-size-xs);
  color: var(--ler-body);
}

.ler-heatmap-legend-scale {
  display: flex;
  gap: 2px;
}

.ler-heatmap-legend-item {
  width: 12px;
  height: 12px;
  border-radius: var(--ler-radius-sm);
}

/* Chart Statistics */
.ler-chart-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: var(--ler-space-4);
  margin-top: var(--ler-space-6);
  padding-top: var(--ler-space-6);
  border-top: 1px solid #e5e7eb;
}

.ler-chart-stat {
  text-align: center;
}

.ler-chart-stat-value {
  font-size: var(--ler-font-size-xl);
  font-weight: 700;
  color: #1f2937;
  margin: 0;
}

.ler-chart-stat-label {
  font-size: var(--ler-font-size-xs);
  color: var(--ler-body);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin: var(--ler-space-1) 0 0 0;
}

/* World Map Chart */
.ler-world-map {
  position: relative;
  min-height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.ler-map-container {
  width: 100%;
  height: 400px;
  position: relative;
  overflow: hidden;
  border-radius: var(--ler-radius);
  background: #f8fafc;
}

.ler-map-loading {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100%;
  color: var(--ler-body);
  font-size: var(--ler-font-size-sm);
}

.ler-map-stats {
  display: flex;
  justify-content: space-around;
  margin-top: var(--ler-space-4);
  padding-top: var(--ler-space-4);
  border-top: 1px solid #e5e7eb;
}

.ler-map-stat {
  text-align: center;
}

.ler-map-stat-value {
  font-size: var(--ler-font-size-2xl);
  font-weight: 700;
  color: #1f2937;
  margin: 0;
}

.ler-map-stat-label {
  font-size: var(--ler-font-size-sm);
  color: var(--ler-body);
  margin: var(--ler-space-1) 0 0 0;
}

/* Responsive Charts */
@media (max-width: 1024px) {
  .ler-chart {
    min-height: 250px;
  }
  
  .ler-chart-legend {
    gap: var(--ler-space-2);
  }
  
  .ler-chart-stats {
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: var(--ler-space-3);
  }
}

@media (max-width: 768px) {
  .ler-chart {
    min-height: 200px;
  }
  
  .ler-chart-legend {
    flex-direction: column;
    align-items: flex-start;
    gap: var(--ler-space-2);
  }
  
  .ler-period-selector {
    width: 100%;
  }
  
  .ler-period-btn {
    flex: 1;
    padding: var(--ler-space-2);
    font-size: var(--ler-font-size-xs);
  }
  
  .ler-heatmap-grid {
    min-width: 500px;
  }
  
  .ler-heatmap-day {
    grid-template-columns: 60px repeat(24, 1fr);
  }
  
  .ler-map-container {
    height: 300px;
  }
  
  .ler-map-stats {
    flex-direction: column;
    gap: var(--ler-space-3);
  }
}

@media (max-width: 480px) {
  .ler-chart-stats {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .ler-chart-stat-value {
    font-size: var(--ler-font-size-lg);
  }
  
  .ler-heatmap-grid {
    min-width: 400px;
    padding: var(--ler-space-2);
  }
  
  .ler-heatmap-day {
    grid-template-columns: 40px repeat(24, 1fr);
  }
  
  .ler-heatmap-hour {
    font-size: 8px;
  }
}
