<template>
    <div class="analytics-dashboard">
        <div class="analytics-header">
            <h2>Analytics Dashboard</h2>
            <div class="date-filter">
                <select v-model="selectedPeriod" @change="fetchAnalytics" class="period-select">
                    <option value="7">Last 7 days</option>
                    <option value="30">Last 30 days</option>
                    <option value="90">Last 90 days</option>
                </select>
            </div>
        </div>

        <div class="analytics-grid" v-if="!loading">
            <div class="analytics-card earnings">
                <div class="card-header">
                    <h3>Total Earnings</h3>
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="card-content">
                    <div class="main-value">${{ analytics.totalEarnings || 0 }}</div>
                    <div class="trend" :class="{ positive: analytics.earningsChange >= 0, negative: analytics.earningsChange < 0 }">
                        <i :class="analytics.earningsChange >= 0 ? 'fas fa-arrow-up' : 'fas fa-arrow-down'"></i>
                        {{ Math.abs(analytics.earningsChange || 0) }}% from last period
                    </div>
                </div>
            </div>

            <div class="analytics-card orders">
                <div class="card-header">
                    <h3>Orders</h3>
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-content">
                    <div class="main-value">{{ analytics.totalOrders || 0 }}</div>
                    <div class="sub-stats">
                        <span>{{ analytics.completedOrders || 0 }} completed</span>
                        <span>{{ analytics.pendingOrders || 0 }} pending</span>
                    </div>
                </div>
            </div>

            <div class="analytics-card portfolio">
                <div class="card-header">
                    <h3>Portfolio Views</h3>
                    <i class="fas fa-eye"></i>
                </div>
                <div class="card-content">
                    <div class="main-value">{{ analytics.portfolioViews || 0 }}</div>
                    <div class="trend" :class="{ positive: analytics.viewsChange >= 0, negative: analytics.viewsChange < 0 }">
                        <i :class="analytics.viewsChange >= 0 ? 'fas fa-arrow-up' : 'fas fa-arrow-down'"></i>
                        {{ Math.abs(analytics.viewsChange || 0) }}% from last period
                    </div>
                </div>
            </div>

            <div class="analytics-card rating">
                <div class="card-header">
                    <h3>Average Rating</h3>
                    <i class="fas fa-star"></i>
                </div>
                <div class="card-content">
                    <div class="main-value">{{ parseFloat(analytics.averageRating || 0).toFixed(1) }}/5.0</div>
                    <div class="stars">
                        <i v-for="n in 5" :key="n" 
                           :class="n <= Math.round(analytics.averageRating || 0) ? 'fas fa-star filled' : 'fas fa-star'">
                        </i>
                    </div>
                </div>
            </div>
        </div>

        <div class="charts-section" v-if="!loading">
            <div class="chart-container">
                <h3>Earnings Over Time</h3>
                <div class="chart-placeholder">
                    <canvas id="earningsChart" width="400" height="200"></canvas>
                </div>
            </div>

            <div class="recent-activity">
                <h3>Recent Activity</h3>
                <div class="activity-list">
                    <div v-for="activity in analytics.recentActivity" :key="activity.id" class="activity-item">
                        <div class="activity-icon" :class="activity.type">
                            <i :class="getActivityIcon(activity.type)"></i>
                        </div>
                        <div class="activity-details">
                            <p class="activity-text">{{ activity.description }}</p>
                            <span class="activity-time">{{ formatTime(activity.created_at) }}</span>
                        </div>
                    </div>
                    <div v-if="!analytics.recentActivity || analytics.recentActivity.length === 0" class="no-activity">
                        <p>No recent activity</p>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="loading" class="loading-state">
            <div class="spinner"></div>
            <p>Loading analytics...</p>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AnalyticsDashboard',
    data() {
        return {
            analytics: {},
            loading: false,
            selectedPeriod: 30,
            chart: null
        }
    },
    mounted() {
        this.fetchAnalytics();
    },
    methods: {
        async fetchAnalytics() {
            this.loading = true;
            try {
                const response = await axios.get(`/api/artisan/analytics?period=${this.selectedPeriod}`);
                console.log('Analytics API response:', response.data);
                
                // Extract analytics from the response structure (same as other components)
                if (response.data && response.data.body && response.data.body.analytics) {
                    this.analytics = response.data.body.analytics;
                } else if (response.data && response.data.body) {
                    this.analytics = response.data.body;
                } else {
                    this.analytics = response.data.data || response.data;
                }
                
                console.log('Processed analytics data:', this.analytics);
                
                this.$nextTick(() => {
                    this.renderChart();
                });
            } catch (error) {
                console.error('Error fetching analytics:', error);
                this.$notify({
                    type: 'error',
                    message: 'Failed to load analytics data'
                });
            } finally {
                this.loading = false;
            }
        },
        
        renderChart() {
            const canvas = document.getElementById('earningsChart');
            if (!canvas || !this.analytics.earningsData) return;
            
            const ctx = canvas.getContext('2d');
            const data = this.analytics.earningsData;
            
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.strokeStyle = '#3b82f6';
            ctx.lineWidth = 2;
            
            if (data.length > 1) {
                ctx.beginPath();
                data.forEach((point, index) => {
                    const x = (index / (data.length - 1)) * canvas.width;
                    const y = canvas.height - (point.value / Math.max(...data.map(d => d.value)) * canvas.height * 0.8) - 20;
                    
                    if (index === 0) {
                        ctx.moveTo(x, y);
                    } else {
                        ctx.lineTo(x, y);
                    }
                });
                ctx.stroke();
            }
        },
        
        getActivityIcon(type) {
            const icons = {
                'order': 'fas fa-shopping-cart',
                'message': 'fas fa-comment',
                'portfolio': 'fas fa-image',
                'review': 'fas fa-star'
            };
            return icons[type] || 'fas fa-circle';
        },
        
        formatTime(timestamp) {
            return new Date(timestamp).toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    }
}
</script>

<style scoped>
.analytics-dashboard {
    padding: 1.5rem;
}

.analytics-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.analytics-header h2 {
    margin: 0;
    color: #1f2937;
    font-size: 1.5rem;
    font-weight: 600;
}

.date-filter .period-select {
    padding: 0.5rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    background: white;
    font-size: 0.875rem;
}

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.analytics-card {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border-left: 4px solid #3b82f6;
}

.analytics-card.earnings {
    border-left-color: #10b981;
}

.analytics-card.orders {
    border-left-color: #f59e0b;
}

.analytics-card.portfolio {
    border-left-color: #8b5cf6;
}

.analytics-card.rating {
    border-left-color: #ef4444;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.card-header h3 {
    margin: 0;
    font-size: 0.875rem;
    font-weight: 500;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.card-header i {
    font-size: 1.5rem;
    color: #9ca3af;
}

.main-value {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.trend {
    font-size: 0.875rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.trend.positive {
    color: #10b981;
}

.trend.negative {
    color: #ef4444;
}

.sub-stats {
    display: flex;
    gap: 1rem;
    font-size: 0.875rem;
    color: #6b7280;
}

.stars {
    display: flex;
    gap: 0.25rem;
}

.stars i.filled {
    color: #fbbf24;
}

.stars i:not(.filled) {
    color: #d1d5db;
}

.charts-section {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
}

.chart-container {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.chart-container h3 {
    margin: 0 0 1rem 0;
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
}

.chart-placeholder {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.recent-activity {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.recent-activity h3 {
    margin: 0 0 1rem 0;
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
}

.activity-list {
    space-y: 1rem;
}

.activity-item {
    display: flex;
    align-items: start;
    gap: 0.75rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f3f4f6;
}

.activity-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.activity-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    color: white;
    background: #6b7280;
}

.activity-icon.order {
    background: #f59e0b;
}

.activity-icon.message {
    background: #3b82f6;
}

.activity-icon.portfolio {
    background: #8b5cf6;
}

.activity-icon.review {
    background: #ef4444;
}

.activity-details {
    flex: 1;
}

.activity-text {
    margin: 0 0 0.25rem 0;
    font-size: 0.875rem;
    color: #1f2937;
}

.activity-time {
    font-size: 0.75rem;
    color: #6b7280;
}

.no-activity {
    text-align: center;
    padding: 2rem;
    color: #6b7280;
}

.loading-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem;
    color: #6b7280;
}

.spinner {
    width: 2rem;
    height: 2rem;
    border: 3px solid #f3f4f6;
    border-top: 3px solid #3b82f6;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 1rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@media (max-width: 768px) {
    .analytics-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .charts-section {
        grid-template-columns: 1fr;
    }
}
</style>