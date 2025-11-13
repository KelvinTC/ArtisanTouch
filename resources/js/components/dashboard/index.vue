<template>
    <div class="dashboard-container">
        <!-- Floating Background Particles -->
        <div class="particles-background">
            <div class="particle" v-for="n in 15" :key="n"></div>
        </div>

        <!-- Admin Dashboard -->
        <div v-if="userRole === 'admin'" class="dashboard-section">
            <!-- Welcome Hero Section -->
            <div class="welcome-hero admin-gradient-hero">
                <div class="dashboard-nav">
                    <a href="/" class="nav-link">
                        <i class="fas fa-home"></i> Public Site
                    </a>
                </div>
                <div class="hero-content">
                    <div class="user-avatar-section">
                        <div class="user-avatar">
                            <img v-if="user?.avatar" :src="user.avatar" :alt="userName" />
                            <div v-else class="avatar-placeholder">
                                <span>{{ getUserInitials(userName) }}</span>
                            </div>
                            <div class="online-indicator"></div>
                        </div>
                        <div class="welcome-badge">
                            <i class="fas fa-crown"></i> Admin Access
                        </div>
                    </div>
                    
                    <h1 class="hero-title">
                        <span class="greeting">Good {{ timeOfDay }},</span>
                        <span class="main-title">{{ userName || 'Administrator' }}!</span>
                    </h1>
                    <p class="hero-subtitle">
                        🚀 Ready to manage your platform? You have <strong>{{ notifications.total || 0 }}</strong> items requiring attention today.
                        <br>✨ Your platform is thriving with amazing artisans and happy clients!
                    </p>
                    
                    <!-- Success Showcase -->
                    <div class="success-showcase">
                        <div class="showcase-item">
                            <div class="showcase-image">
                                <div class="generated-avatar showcase-avatar" style="background: linear-gradient(135deg, #ff9a9e, #fecfef)">
                                    <span>SC</span>
                                </div>
                            </div>
                            <div class="showcase-text">Sarah just completed<br><strong>3 orders</strong> this week!</div>
                        </div>
                        <div class="showcase-item">
                            <div class="showcase-image">
                                <div class="generated-avatar showcase-avatar" style="background: linear-gradient(135deg, #a8edea, #fed6e3)">
                                    <span>DA</span>
                                </div>
                            </div>
                            <div class="showcase-text">David earned<br><strong>$1,200</strong> this month!</div>
                        </div>
                    </div>
                    
                    <div class="hero-stats-preview">
                        <div class="preview-stat">
                            <div class="stat-icon-preview generated-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="stat-value">{{ stats.totalUsers || 0 }}</span>
                            <span class="stat-label">Total Users</span>
                        </div>
                        <div class="preview-stat">
                            <div class="stat-icon-preview generated-icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <span class="stat-value">${{ stats.revenue || 0 }}</span>
                            <span class="stat-label">Revenue</span>
                        </div>
                        <div class="preview-stat">
                            <div class="stat-icon-preview generated-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <span class="stat-value">{{ stats.completedOrders || 0 }}</span>
                            <span class="stat-label">Orders</span>
                        </div>
                    </div>
                </div>
                <div class="hero-decoration">
                    <div class="floating-icon" v-for="icon in heroIcons.admin" :key="icon">
                        <i :class="icon"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card glass-effect" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-visual-section">
                        <div class="stat-icon admin-bg">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-image-gallery">
                            <div class="mini-avatar generated-avatar" style="background: linear-gradient(135deg, #667eea, #764ba2)">
                                <span>JD</span>
                            </div>
                            <div class="mini-avatar generated-avatar" style="background: linear-gradient(135deg, #f093fb, #f5576c)">
                                <span>SM</span>
                            </div>
                            <div class="mini-avatar generated-avatar" style="background: linear-gradient(135deg, #4facfe, #00f2fe)">
                                <span>AL</span>
                            </div>
                            <div class="more-users">+{{ (stats.totalUsers || 0) > 3 ? (stats.totalUsers - 3) : 0 }}</div>
                        </div>
                    </div>
                    <div class="stat-info">
                        <h3>Total Users</h3>
                        <div class="stat-number-container">
                            <p class="stat-number animate-counter" :data-target="stats.totalUsers || 0">0</p>
                            <div class="progress-ring">
                                <svg class="progress-circle" width="80" height="80">
                                    <circle cx="40" cy="40" r="35" stroke-width="4" :stroke-dashoffset="getProgressOffset(85)"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> +12% this month
                        </span>
                    </div>
                </div>
                
                <div class="stat-card glass-effect" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-visual-section">
                        <div class="stat-icon admin-bg">
                            <i class="fas fa-hammer"></i>
                        </div>
                        <div class="stat-image-gallery">
                            <div class="mini-avatar generated-avatar artisan-avatar-1">
                                <i class="fas fa-hammer"></i>
                            </div>
                            <div class="mini-avatar generated-avatar artisan-avatar-2">
                                <i class="fas fa-palette"></i>
                            </div>
                            <div class="mini-avatar generated-avatar artisan-avatar-3">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div class="more-users">+{{ (stats.artisans || 0) > 3 ? (stats.artisans - 3) : 0 }}</div>
                        </div>
                    </div>
                    <div class="stat-info">
                        <h3>Active Artisans</h3>
                        <div class="stat-number-container">
                            <p class="stat-number animate-counter" :data-target="stats.artisans || 0">0</p>
                            <div class="progress-ring">
                                <svg class="progress-circle" width="80" height="80">
                                    <circle cx="40" cy="40" r="35" stroke-width="4" :stroke-dashoffset="getProgressOffset(65)"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> +8% this month
                        </span>
                    </div>
                </div>
                
                <div class="stat-card glass-effect" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-visual-section">
                        <div class="stat-icon admin-bg">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stat-image-gallery">
                            <div class="mini-avatar generated-avatar client-avatar-1">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="mini-avatar generated-avatar client-avatar-2">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="mini-avatar generated-avatar client-avatar-3">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="more-users">+{{ (stats.clients || 0) > 3 ? (stats.clients - 3) : 0 }}</div>
                        </div>
                    </div>
                    <div class="stat-info">
                        <h3>Active Clients</h3>
                        <div class="stat-number-container">
                            <p class="stat-number animate-counter" :data-target="stats.clients || 0">0</p>
                            <div class="progress-ring">
                                <svg class="progress-circle" width="80" height="80">
                                    <circle cx="40" cy="40" r="35" stroke-width="4" :stroke-dashoffset="getProgressOffset(78)"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> +15% this month
                        </span>
                    </div>
                </div>
                
                <div class="stat-card glass-effect" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-visual-section">
                        <div class="stat-icon admin-bg">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-image-gallery">
                            <div class="mini-avatar generated-avatar revenue-avatar-1">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="mini-avatar generated-avatar revenue-avatar-2">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="mini-avatar generated-avatar revenue-avatar-3">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div class="revenue-indicator">💰</div>
                        </div>
                    </div>
                    <div class="stat-info">
                        <h3>Platform Revenue</h3>
                        <div class="stat-number-container">
                            <p class="stat-number animate-counter" :data-target="stats.revenue || 0">${{ stats.revenue || 0 }}</p>
                            <div class="progress-ring">
                                <svg class="progress-circle" width="80" height="80">
                                    <circle cx="40" cy="40" r="35" stroke-width="4" :stroke-dashoffset="getProgressOffset(92)"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> +24% this month
                        </span>
                    </div>
                </div>
                
                <div class="stat-card glass-effect" data-aos="fade-up" data-aos-delay="500">
                    <div class="stat-visual-section">
                        <div class="stat-icon admin-bg">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="stat-image-gallery">
                            <div class="mini-avatar generated-avatar success-avatar-1">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="mini-avatar generated-avatar success-avatar-2">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div class="mini-avatar generated-avatar success-avatar-3">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <div class="success-indicator">✅</div>
                        </div>
                    </div>
                    <div class="stat-info">
                        <h3>Completed Orders</h3>
                        <div class="stat-number-container">
                            <p class="stat-number animate-counter" :data-target="stats.completedOrders || 0">0</p>
                            <div class="progress-ring">
                                <svg class="progress-circle" width="80" height="80">
                                    <circle cx="40" cy="40" r="35" stroke-width="4" :stroke-dashoffset="getProgressOffset(88)"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i> +18% success rate
                        </span>
                    </div>
                </div>
                
                <div class="stat-card glass-effect" data-aos="fade-up" data-aos-delay="600">
                    <div class="stat-visual-section">
                        <div class="stat-icon admin-bg">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-image-gallery">
                            <div class="mini-avatar generated-avatar pending-avatar-1">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="mini-avatar generated-avatar pending-avatar-2">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <div class="mini-avatar generated-avatar pending-avatar-3">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="pending-indicator">⏳</div>
                        </div>
                    </div>
                    <div class="stat-info">
                        <h3>Pending Approvals</h3>
                        <div class="stat-number-container">
                            <p class="stat-number animate-counter" :data-target="stats.pendingApprovals || 0">0</p>
                            <div class="progress-ring">
                                <svg class="progress-circle" width="80" height="80">
                                    <circle cx="40" cy="40" r="35" stroke-width="4" :stroke-dashoffset="getProgressOffset(45)"></circle>
                                </svg>
                            </div>
                        </div>
                        <span class="stat-trend neutral">
                            <i class="fas fa-exclamation-circle"></i> Requires attention
                        </span>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-section-wrapper">
                    <div class="section-header">
                        <h3><i class="fas fa-tools"></i> Quick Actions</h3>
                    </div>
                    <div class="dashboard-actions">
                        <router-link to="/users" class="action-btn admin-btn">
                            <i class="fas fa-users-cog"></i>
                            <div class="btn-content">
                                <span class="btn-title">Manage Users</span>
                                <span class="btn-desc">Add, edit, and manage user accounts</span>
                            </div>
                        </router-link>
                        <router-link to="/system" class="action-btn admin-btn">
                            <i class="fas fa-cogs"></i>
                            <div class="btn-content">
                                <span class="btn-title">System Settings</span>
                                <span class="btn-desc">Configure platform settings</span>
                            </div>
                        </router-link>
                        <router-link to="/reports" class="action-btn admin-btn">
                            <i class="fas fa-chart-bar"></i>
                            <div class="btn-content">
                                <span class="btn-title">Analytics & Reports</span>
                                <span class="btn-desc">View detailed platform analytics</span>
                            </div>
                        </router-link>
                        <a href="#" @click.prevent="manageVerifications" class="action-btn admin-btn">
                            <i class="fas fa-certificate"></i>
                            <div class="btn-content">
                                <span class="btn-title">Artisan Verification</span>
                                <span class="btn-desc">Review and approve artisan profiles</span>
                            </div>
                        </a>
                        <a href="#" @click.prevent="viewTransactions" class="action-btn admin-btn">
                            <i class="fas fa-money-bill-wave"></i>
                            <div class="btn-content">
                                <span class="btn-title">Transaction Monitor</span>
                                <span class="btn-desc">Monitor all platform transactions</span>
                            </div>
                        </a>
                        <a href="#" @click.prevent="moderateContent" class="action-btn admin-btn">
                            <i class="fas fa-flag"></i>
                            <div class="btn-content">
                                <span class="btn-title">Content Moderation</span>
                                <span class="btn-desc">Review flagged content and reports</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="dashboard-section-wrapper" v-if="stats.totalUsers > 0">
                    <div class="section-header">
                        <h3><i class="fas fa-info-circle"></i> Platform Statistics</h3>
                    </div>
                    <div class="platform-stats">
                        <div class="platform-stat-item">
                            <strong>{{ stats.artisans || 0 }}</strong> artisans offering their services
                        </div>
                        <div class="platform-stat-item">
                            <strong>{{ stats.clients || 0 }}</strong> clients seeking artisan work
                        </div>
                        <div class="platform-stat-item">
                            <strong>{{ stats.completedOrders || 0 }}</strong> successful project completions
                        </div>
                        <div class="platform-stat-item">
                            <strong>${{ stats.revenue || 0 }}</strong> total platform revenue
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Artisan Dashboard -->
        <div v-else-if="userRole === 'artisan'" class="dashboard-section">
            <div class="dashboard-header artisan-gradient-header">
                <div class="dashboard-nav">
                    <a href="/" class="nav-link">
                        <i class="fas fa-home"></i> Public Site
                    </a>
                </div>
                <h2 class="gradient-text"><i class="fas fa-hammer"></i> Artisan Dashboard</h2>
                <p class="header-subtitle">Welcome back, {{ userName }}! Manage your artisan business and showcase your work.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon artisan-bg">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Active Orders</h3>
                        <p class="stat-number">{{ stats.activeOrders || 0 }}</p>
                        <span class="stat-trend positive">2 new this week</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon artisan-bg">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <div class="stat-info">
                        <h3>New Messages</h3>
                        <p class="stat-number">{{ stats.messages || 0 }}</p>
                        <span class="stat-trend neutral">{{ stats.messages || 0 }} unread</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon artisan-bg">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Portfolio Views</h3>
                        <p class="stat-number">{{ stats.portfolioViews || 0 }}</p>
                        <span class="stat-trend positive">+24% this month</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon artisan-bg">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>This Month's Earnings</h3>
                        <p class="stat-number">${{ stats.earnings || 0 }}</p>
                        <span class="stat-trend positive">+$120 from last month</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon artisan-bg">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Average Rating</h3>
                        <p class="stat-number">{{ stats.rating || '4.8' }}</p>
                        <span class="stat-trend positive">Based on {{ stats.totalReviews || 15 }} reviews</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon artisan-bg">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Completed Orders</h3>
                        <p class="stat-number">{{ stats.completedOrders || 42 }}</p>
                        <span class="stat-trend positive">{{ stats.completedOrdersPercent || 98 }}% completion rate</span>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-section-wrapper">
                    <div class="section-header">
                        <h3><i class="fas fa-tools"></i> Quick Actions</h3>
                    </div>
                    <div class="dashboard-actions">
                        <a href="#" class="action-btn artisan-btn" @click.prevent="createPortfolioItem">
                            <i class="fas fa-images"></i>
                            <div class="btn-content">
                                <span class="btn-title">Add Portfolio Item</span>
                                <span class="btn-desc">Showcase your latest work</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn artisan-btn" @click.prevent="manageOrders">
                            <i class="fas fa-clipboard-list"></i>
                            <div class="btn-content">
                                <span class="btn-title">Manage Orders</span>
                                <span class="btn-desc">Track and update order status</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn artisan-btn" @click.prevent="viewMessages">
                            <i class="fas fa-comments"></i>
                            <div class="btn-content">
                                <span class="btn-title">Messages</span>
                                <span class="btn-desc">Chat with clients and prospects</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn artisan-btn" @click.prevent="createPromotion">
                            <i class="fas fa-megaphone"></i>
                            <div class="btn-content">
                                <span class="btn-title">Create Promotion</span>
                                <span class="btn-desc">Offer discounts to attract clients</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn artisan-btn" @click.prevent="viewAnalytics">
                            <i class="fas fa-chart-line"></i>
                            <div class="btn-content">
                                <span class="btn-title">View Analytics</span>
                                <span class="btn-desc">Track your business performance</span>
                            </div>
                        </a>
                        <router-link to="/profile" class="action-btn artisan-btn">
                            <i class="fas fa-user-edit"></i>
                            <div class="btn-content">
                                <span class="btn-title">Update Profile</span>
                                <span class="btn-desc">Manage your artisan profile</span>
                            </div>
                        </router-link>
                    </div>
                </div>

                <div class="dashboard-section-wrapper">
                    <div class="section-header">
                        <h3><i class="fas fa-clock"></i> Recent Orders</h3>
                        <a href="#" class="view-all-link">View All Orders</a>
                    </div>
                    <div class="orders-list">
                        <div class="order-item">
                            <div class="order-info">
                                <div class="order-client">Sarah Mitchell</div>
                                <div class="order-project">Custom Wooden Coffee Table</div>
                                <div class="order-details">
                                    <span class="order-date">Due: Aug 15, 2024</span>
                                    <span class="order-amount">$450</span>
                                </div>
                            </div>
                            <div class="order-status status-in-progress">In Progress</div>
                        </div>
                        <div class="order-item">
                            <div class="order-info">
                                <div class="order-client">Tech Startup Inc.</div>
                                <div class="order-project">Office Reception Sculpture</div>
                                <div class="order-details">
                                    <span class="order-date">Due: Sep 2, 2024</span>
                                    <span class="order-amount">$1,200</span>
                                </div>
                            </div>
                            <div class="order-status status-pending">Pending Approval</div>
                        </div>
                        <div class="order-item">
                            <div class="order-info">
                                <div class="order-client">Maria Gonzalez</div>
                                <div class="order-project">Handcrafted Jewelry Set</div>
                                <div class="order-details">
                                    <span class="order-date">Completed: Aug 5, 2024</span>
                                    <span class="order-amount">$280</span>
                                </div>
                            </div>
                            <div class="order-status status-completed">Completed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client Dashboard -->
        <div v-else-if="userRole === 'client'" class="dashboard-section">
            <div class="dashboard-header client-gradient-header">
                <div class="dashboard-nav">
                    <a href="/" class="nav-link">
                        <i class="fas fa-home"></i> Public Site
                    </a>
                </div>
                <h2 class="gradient-text"><i class="fas fa-user-tie"></i> Client Dashboard</h2>
                <p class="header-subtitle">Welcome, {{ userName }}! Discover talented artisans and bring your ideas to life.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon client-bg">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Active Projects</h3>
                        <p class="stat-number">{{ stats.activeProjects || 0 }}</p>
                        <span class="stat-trend positive">1 new this week</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon client-bg">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Favorite Artisans</h3>
                        <p class="stat-number">{{ stats.savedArtisans || 0 }}</p>
                        <span class="stat-trend neutral">In your favorites list</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon client-bg">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <div class="stat-info">
                        <h3>New Messages</h3>
                        <p class="stat-number">{{ stats.messages || 0 }}</p>
                        <span class="stat-trend neutral">{{ stats.messages || 0 }} unread</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon client-bg">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Invested</h3>
                        <p class="stat-number">${{ stats.totalSpent || 0 }}</p>
                        <span class="stat-trend positive">In amazing artisan work</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon client-bg">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Completed Projects</h3>
                        <p class="stat-number">{{ stats.completedProjects || 8 }}</p>
                        <span class="stat-trend positive">{{ stats.satisfactionRate || 95 }}% satisfaction rate</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon client-bg">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Pending Reviews</h3>
                        <p class="stat-number">{{ stats.pendingReviews || 2 }}</p>
                        <span class="stat-trend neutral">Awaiting your feedback</span>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-section-wrapper">
                    <div class="section-header">
                        <h3><i class="fas fa-rocket"></i> Quick Actions</h3>
                    </div>
                    <div class="dashboard-actions">
                        <router-link to="/discover" class="action-btn client-btn">
                            <i class="fas fa-search"></i>
                            <div class="btn-content">
                                <span class="btn-title">Discover Artisans</span>
                                <span class="btn-desc">Browse skilled craftspeople near you</span>
                            </div>
                        </router-link>
                        <a href="#" class="action-btn client-btn" @click.prevent="createProject">
                            <i class="fas fa-plus-circle"></i>
                            <div class="btn-content">
                                <span class="btn-title">Start New Project</span>
                                <span class="btn-desc">Post your project requirements</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn client-btn" @click.prevent="viewMessages">
                            <i class="fas fa-comments"></i>
                            <div class="btn-content">
                                <span class="btn-title">Messages</span>
                                <span class="btn-desc">Chat with artisans about projects</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn client-btn" @click.prevent="viewPortfolio">
                            <i class="fas fa-images"></i>
                            <div class="btn-content">
                                <span class="btn-title">Browse Portfolios</span>
                                <span class="btn-desc">Explore artisan galleries and work</span>
                            </div>
                        </a>
                        <a href="#" class="action-btn client-btn" @click.prevent="managePayments">
                            <i class="fas fa-credit-card"></i>
                            <div class="btn-content">
                                <span class="btn-title">Payment Methods</span>
                                <span class="btn-desc">Manage billing and payments</span>
                            </div>
                        </a>
                        <router-link to="/profile" class="action-btn client-btn">
                            <i class="fas fa-user-cog"></i>
                            <div class="btn-content">
                                <span class="btn-title">Account Settings</span>
                                <span class="btn-desc">Update your client profile</span>
                            </div>
                        </router-link>
                    </div>
                </div>

                <div class="dashboard-section-wrapper">
                    <div class="section-header">
                        <h3><i class="fas fa-star"></i> Recommended Artisans</h3>
                        <a href="#" class="view-all-link">Browse All</a>
                    </div>
                    <div class="artisan-recommendations">
                        <div class="artisan-card">
                            <div class="artisan-visual">
                                <div class="artisan-avatar">
                                    <div class="generated-avatar artisan-profile-avatar" style="background: linear-gradient(135deg, #667eea, #764ba2)">
                                        <span>MS</span>
                                    </div>
                                </div>
                                <div class="artisan-portfolio-preview">
                                    <div class="portfolio-thumb generated-portfolio" style="background: linear-gradient(135deg, #ffecd2, #fcb69f)">
                                        <i class="fas fa-palette"></i>
                                    </div>
                                    <div class="portfolio-thumb generated-portfolio" style="background: linear-gradient(135deg, #a8edea, #fed6e3)">
                                        <i class="fas fa-hammer"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="artisan-info">
                                <div class="artisan-name">Maria Santos</div>
                                <div class="artisan-specialty">🏺 Pottery & Ceramics</div>
                                <div class="artisan-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>4.9 (24 reviews)</span>
                                </div>
                                <div class="artisan-price">Starting at <strong>$85</strong></div>
                            </div>
                        </div>
                        <div class="artisan-card">
                            <div class="artisan-visual">
                                <div class="artisan-avatar">
                                    <div class="generated-avatar artisan-profile-avatar" style="background: linear-gradient(135deg, #fa709a, #fee140)">
                                        <span>DC</span>
                                    </div>
                                </div>
                                <div class="artisan-portfolio-preview">
                                    <div class="portfolio-thumb generated-portfolio" style="background: linear-gradient(135deg, #d299c2, #fef9d7)">
                                        <i class="fas fa-tree"></i>
                                    </div>
                                    <div class="portfolio-thumb generated-portfolio" style="background: linear-gradient(135deg, #89f7fe, #66a6ff)">
                                        <i class="fas fa-tools"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="artisan-info">
                                <div class="artisan-name">David Chen</div>
                                <div class="artisan-specialty">🪵 Custom Woodwork</div>
                                <div class="artisan-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>4.8 (31 reviews)</span>
                                </div>
                                <div class="artisan-price">Starting at <strong>$120</strong></div>
                            </div>
                        </div>
                        <div class="artisan-card">
                            <div class="artisan-visual">
                                <div class="artisan-avatar">
                                    <div class="generated-avatar artisan-profile-avatar" style="background: linear-gradient(135deg, #ff9a9e, #fecfef)">
                                        <span>SJ</span>
                                    </div>
                                </div>
                                <div class="artisan-portfolio-preview">
                                    <div class="portfolio-thumb generated-portfolio" style="background: linear-gradient(135deg, #ffecd2, #fcb69f)">
                                        <i class="fas fa-gem"></i>
                                    </div>
                                    <div class="portfolio-thumb generated-portfolio" style="background: linear-gradient(135deg, #a8edea, #fed6e3)">
                                        <i class="fas fa-ring"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="artisan-info">
                                <div class="artisan-name">Sarah Johnson</div>
                                <div class="artisan-specialty">💍 Handmade Jewelry</div>
                                <div class="artisan-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>5.0 (18 reviews)</span>
                                </div>
                                <div class="artisan-price">Starting at <strong>$45</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Default/Loading state -->
        <div v-else class="dashboard-section">
            <div class="loading">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading your dashboard...</p>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Dashboard",
    data() {
        return {
            user: null,
            stats: {},
            notifications: {
                total: 3,
                items: []
            },
            heroIcons: {
                admin: ['fas fa-shield-alt', 'fas fa-cogs', 'fas fa-chart-line', 'fas fa-users-cog'],
                artisan: ['fas fa-hammer', 'fas fa-palette', 'fas fa-star', 'fas fa-handshake'],
                client: ['fas fa-search', 'fas fa-heart', 'fas fa-shopping-bag', 'fas fa-comments']
            }
        }
    },
    computed: {
        userRole() {
            const role = this.user?.role || null;
            console.log('Computing userRole:', role);
            return role;
        },
        userName() {
            return this.user?.name || 'User';
        },
        timeOfDay() {
            const hour = new Date().getHours();
            if (hour < 12) return 'Morning';
            if (hour < 17) return 'Afternoon';
            return 'Evening';
        }
    },
    mounted() {
        console.log('Dashboard mounted, window.user:', window.user);
        this.loadUser();
        
        // Also try loading after a short delay in case window.user gets set after mount
        setTimeout(() => {
            if (!this.user || !this.user.role) {
                console.log('Retrying user load after delay...');
                this.loadUser();
            }
        }, 100);

        // Initialize animations
        this.$nextTick(() => {
            this.initializeParticles();
            setTimeout(() => {
                this.animateCounters();
            }, 500);
        });
    },
    methods: {
        async loadUser() {
            // Get user from window.user (set by ArtisanTouch)
            console.log('Loading user, window.user:', window.user);
            
            if (window.user && window.user.role) {
                this.user = window.user;
                console.log('User loaded from window.user:', this.user);
                console.log('User role:', this.user.role);
                // Load stats immediately after user is loaded
                this.loadStats();
            } else {
                console.log('No user found in window.user or missing role, fetching from API');
                try {
                    const response = await axios.get('/api/user');
                    console.log('User API response:', response.data);
                    if (response.data) {
                        this.user = response.data;
                        window.user = response.data; // Set it for other components
                        console.log('User loaded from API:', this.user);
                        console.log('User role:', this.user.role);
                        this.loadStats();
                    } else {
                        console.warn('No user data received from API, redirecting to login');
                        window.location.href = '/login';
                    }
                } catch (error) {
                    console.error('Failed to load user from API:', error);
                    console.warn('API call failed, redirecting to login');
                    window.location.href = '/login';
                }
            }
        },
        loadStats() {
            // Load role-specific statistics
            console.log('loadStats called, userRole:', this.userRole);
            if (this.userRole) {
                console.log('Fetching stats for role:', this.userRole);
                this.fetchStats();
            } else {
                console.log('No user role available, cannot load stats');
            }
        },
        async fetchStats() {
            try {
                console.log('Fetching stats for role:', this.userRole);
                const response = await axios.get(`/api/dashboard/stats?role=${this.userRole}`);
                console.log('Full API response:', response);
                console.log('Response data:', response.data);
                console.log('Response status:', response.status);
                
                // The ArtisanTouch Response class returns data in response.data.body.stats format
                let statsData = {};
                if (response.data && response.data.body && response.data.body.stats) {
                    statsData = response.data.body.stats;
                    console.log('Found stats in response.data.body.stats:', statsData);
                } else if (response.data && response.data.body) {
                    // The stats are directly in the body, not nested under 'stats'
                    statsData = response.data.body;
                    console.log('Found stats in response.data.body:', statsData);
                } else if (response.data && response.data.data) {
                    statsData = response.data.data;
                    console.log('Found stats in response.data.data:', statsData);
                } else if (response.data) {
                    statsData = response.data;
                    console.log('Found stats in response.data:', statsData);
                } else {
                    console.log('No valid stats data found in response');
                }
                
                console.log('Extracted stats data:', statsData);
                console.log('Stats data breakdown:', {
                    activeOrders: statsData.activeOrders,
                    messages: statsData.messages,
                    portfolioViews: statsData.portfolioViews,
                    earnings: statsData.earnings,
                    rating: statsData.rating,
                    totalReviews: statsData.totalReviews,
                    completedOrders: statsData.completedOrders,
                    completionRate: statsData.completedOrdersPercent
                });
                
                this.stats = statsData;
                console.log('Stats assigned to component:', this.stats);
                console.log('Component userRole after stats assignment:', this.userRole);
                console.log('Component user after stats assignment:', this.user);
                
            } catch (error) {
                console.error('Error loading stats:', error);
                console.error('Error response:', error.response?.data);
                console.error('Error status:', error.response?.status);
                // Set default stats to prevent errors
                this.stats = {
                    totalUsers: 0,
                    artisans: 0,
                    clients: 0,
                    revenue: 0,
                    completedOrders: 0,
                    pendingApprovals: 0,
                    activeOrders: 0,
                    messages: 0,
                    portfolioViews: 0,
                    earnings: 0,
                    activeProjects: 0,
                    savedArtisans: 0,
                    totalSpent: 0
                };
            }
        },
        createPortfolioItem() {
            // Navigate to portfolio management
            console.log('Navigating to portfolio...');
            this.$router.push('/portfolio').catch(err => {
                console.error('Navigation to portfolio failed:', err);
            });
        },
        manageOrders() {
            // Navigate to orders management  
            console.log('Navigating to orders...');
            this.$router.push('/orders').catch(err => {
                console.error('Navigation to orders failed:', err);
            });
        },
        viewMessages() {
            // Navigate to messages
            console.log('Navigating to messages...');
            this.$router.push('/messages').catch(err => {
                console.error('Navigation to messages failed:', err);
            });
        },
        findArtisans() {
            // Navigate to artisan search - placeholder for now
            console.log('Find artisans functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Artisan search feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Artisan search feature is under development');
            }
        },
        createProject() {
            // Navigate to project creation - placeholder for now
            console.log('Create project functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon', 
                    text: 'Project creation feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Project creation feature is under development');
            }
        },
        // Admin methods
        manageVerifications() {
            console.log('Admin verifications functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Verification management feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Verification management feature is under development');
            }
        },
        viewTransactions() {
            console.log('Transaction monitoring functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Transaction monitoring feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Transaction monitoring feature is under development');
            }
        },
        moderateContent() {
            console.log('Content moderation functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Content moderation feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Content moderation feature is under development');
            }
        },
        // Artisan methods
        createPromotion() {
            console.log('Promotion creation functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Promotion creation feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Promotion creation feature is under development');
            }
        },
        viewAnalytics() {
            // Navigate to analytics
            console.log('Navigating to analytics...');
            this.$router.push('/artisan/analytics').catch(err => {
                console.error('Navigation to analytics failed:', err);
            });
        },
        // Client methods
        viewPortfolio() {
            console.log('Portfolio browsing functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Portfolio browsing feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Portfolio browsing feature is under development');
            }
        },
        managePayments() {
            console.log('Payment management functionality not yet implemented');
            if (window.Swal) {
                window.Swal.fire({
                    title: 'Coming Soon',
                    text: 'Payment management feature is under development',
                    icon: 'info'
                });
            } else {
                alert('Payment management feature is under development');
            }
        },
        goToLanding() {
            this.$router.push('/').catch(() => {
                window.location.href = '/';
            });
        },
        getProgressOffset(percentage) {
            const circumference = 2 * Math.PI * 35; // radius = 35
            return circumference - (percentage / 100) * circumference;
        },
        animateCounters() {
            const counters = document.querySelectorAll('.animate-counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const increment = target / 60; // 60 frames for 1 second animation
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };
                updateCounter();
            });
        },
        initializeParticles() {
            const particles = document.querySelectorAll('.particle');
            particles.forEach((particle, index) => {
                particle.style.animationDelay = `${index * 0.5}s`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.animationDuration = `${10 + Math.random() * 20}s`;
            });
        },
        getUserInitials(name) {
            if (!name) return 'U';
            return name.split(' ').map(n => n.charAt(0).toUpperCase()).join('');
        }
    }
}
</script>

<style scoped>
.dashboard-container {
    padding: 20px;
    min-height: 100vh;
    background: var(--bg-primary);
    position: relative;
    overflow-x: hidden;
}

/* ===== FLOATING PARTICLES BACKGROUND ===== */
.particles-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
}

.particle {
    position: absolute;
    background: linear-gradient(45deg, rgba(99, 102, 241, 0.3), rgba(139, 92, 246, 0.3), rgba(168, 85, 247, 0.3));
    border-radius: 50%;
    animation: floatUp linear infinite;
}

.particle:nth-child(odd) {
    width: 8px;
    height: 8px;
}

.particle:nth-child(even) {
    width: 12px;
    height: 12px;
    background: linear-gradient(45deg, rgba(139, 92, 246, 0.2), rgba(168, 85, 247, 0.2));
}

@keyframes floatUp {
    from {
        transform: translateY(100vh) rotate(0deg);
        opacity: 0.8;
    }
    to {
        transform: translateY(-100px) rotate(360deg);
        opacity: 0;
    }
}

/* ===== WELCOME HERO SECTION ===== */
.welcome-hero {
    position: relative;
    margin-bottom: 50px;
    padding: 60px 40px;
    border-radius: 30px;
    background: var(--admin-gradient);
    color: white;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(20px);
}

.admin-gradient-hero {
    background: linear-gradient(135deg, 
        rgba(100, 116, 139, 0.95) 0%, 
        rgba(71, 85, 105, 0.95) 30%, 
        rgba(51, 65, 85, 0.95) 70%, 
        rgba(99, 102, 241, 0.95) 100%);
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 10px 20px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 25px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    animation: bounceIn 1s ease-out;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.1;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.greeting {
    display: block;
    font-size: 1.8rem;
    font-weight: 500;
    opacity: 0.9;
    margin-bottom: 10px;
}

.main-title {
    display: block;
    background: linear-gradient(45deg, #ffffff, #e2e8f0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.3rem;
    opacity: 0.95;
    margin-bottom: 35px;
    line-height: 1.6;
}

.hero-stats-preview {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.preview-stat {
    text-align: center;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    padding: 20px 30px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.preview-stat:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.25);
}

.stat-value {
    display: block;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Hero Decorations */
.hero-decoration {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    z-index: 1;
}

.floating-icon {
    position: absolute;
    color: rgba(255, 255, 255, 0.1);
    font-size: 3rem;
    animation: heroFloat 8s ease-in-out infinite;
}

.floating-icon:nth-child(1) {
    top: 15%;
    left: 10%;
    animation-delay: 0s;
}

.floating-icon:nth-child(2) {
    top: 25%;
    right: 15%;
    animation-delay: 2s;
}

.floating-icon:nth-child(3) {
    bottom: 30%;
    left: 8%;
    animation-delay: 4s;
}

.floating-icon:nth-child(4) {
    bottom: 15%;
    right: 12%;
    animation-delay: 6s;
}

@keyframes heroFloat {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    25% { transform: translateY(-20px) rotate(5deg); }
    50% { transform: translateY(-15px) rotate(-5deg); }
    75% { transform: translateY(-25px) rotate(3deg); }
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3) translateY(-50px);
    }
    50% {
        opacity: 1;
        transform: scale(1.05) translateY(-10px);
    }
    70% {
        transform: scale(0.95) translateY(5px);
    }
    100% {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.dashboard-section {
    max-width: 1200px;
    margin: 0 auto;
    animation: fadeIn 0.6s ease-out;
}

.dashboard-header {
    margin-bottom: 40px;
    text-align: center;
    padding: 40px 30px;
    border-radius: var(--radius-xl);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(15px);
    box-shadow: var(--shadow-medium);
}

.admin-gradient-header {
    background: var(--admin-gradient);
    color: var(--text-white);
}

.artisan-gradient-header {
    background: var(--artisan-gradient);
    color: var(--text-white);
}

.client-gradient-header {
    background: var(--client-gradient);
    color: var(--text-white);
}

.dashboard-header h2 {
    font-size: 2.8rem;
    margin-bottom: 15px;
    font-weight: 700;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.dashboard-header h2 i {
    margin-right: 15px;
}

.header-subtitle {
    font-size: 1.2rem;
    opacity: 0.95;
    font-weight: 500;
    text-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dashboard-nav {
    position: absolute;
    top: 20px;
    left: 20px;
}

.nav-link {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    font-size: 14px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    transform: translateY(-1px);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 50px;
}

/* ===== ENHANCED STAT CARDS ===== */
.stat-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 35px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    gap: 25px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    cursor: pointer;
    z-index: 1;
    flex-direction: column;
}

.stat-visual-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    margin-bottom: 20px;
}

.stat-image-gallery {
    display: flex;
    align-items: center;
    gap: -8px;
    position: relative;
}

.mini-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 0.8);
    object-fit: cover;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
    margin-left: -8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.mini-avatar:first-child {
    margin-left: 0;
}

.mini-avatar:hover {
    transform: scale(1.2) translateY(-5px);
    z-index: 10;
    border-color: rgba(99, 102, 241, 0.8);
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
}

.more-users, .revenue-indicator, .success-indicator, .pending-indicator {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.9), rgba(139, 92, 246, 0.9));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
    margin-left: -8px;
    border: 3px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.more-users:hover, .revenue-indicator:hover, .success-indicator:hover, .pending-indicator:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
}

.revenue-indicator, .success-indicator, .pending-indicator {
    font-size: 16px;
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.9), rgba(16, 185, 129, 0.9));
}

.pending-indicator {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.9), rgba(251, 191, 36, 0.9));
}

.glass-effect {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(25px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    box-shadow: 
        0 8px 32px rgba(0, 0, 0, 0.12),
        inset 0 1px 1px rgba(255, 255, 255, 0.2);
}

.stat-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.15),
        0 0 30px rgba(99, 102, 241, 0.3);
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.3);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-gradient);
    border-radius: 25px 25px 0 0;
}

.stat-card::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
    transition: all 0.4s ease;
    opacity: 0;
    z-index: -1;
}

.stat-card:hover::after {
    opacity: 1;
    animation: pulse 2s ease-in-out infinite;
}

.stat-number-container {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
}

.progress-ring {
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
}

.progress-circle {
    transform: rotate(-90deg);
}

.progress-circle circle {
    fill: none;
    stroke: rgba(99, 102, 241, 0.3);
    stroke-linecap: round;
    stroke-dasharray: 220;
    transition: stroke-dashoffset 2s ease;
    animation: progressAnimation 3s ease-in-out;
}

@keyframes progressAnimation {
    from {
        stroke-dashoffset: 220;
    }
    to {
        stroke-dashoffset: var(--progress-offset, 55);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.1);
        opacity: 0.4;
    }
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--primary-gradient);
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: white;
    box-shadow: var(--shadow-soft);
    position: relative;
    overflow: hidden;
}

.stat-icon::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.1);
    border-radius: inherit;
}

.stat-info {
    width: 100%;
    text-align: center;
}

.stat-info h3 {
    font-size: 1.1rem;
    color: var(--text-secondary);
    margin-bottom: 10px;
    font-weight: 600;
}

.stat-number {
    font-size: 2.4rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 8px 0;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.dashboard-content {
    margin-top: 40px;
}

.dashboard-section-wrapper {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    border-radius: var(--radius-lg);
    padding: 35px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(255, 255, 255, 0.2);
    margin-bottom: 40px;
    transition: var(--transition-smooth);
}

.dashboard-section-wrapper:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-medium);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
}

.section-header h3 {
    font-size: 1.6rem;
    color: var(--text-primary);
    margin: 0;
    font-weight: 700;
}

.section-header h3 i {
    margin-right: 12px;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.view-all-link {
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: var(--transition-smooth);
    position: relative;
}

.view-all-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -2px;
    left: 0;
    background: var(--primary-gradient);
    transition: width 0.3s ease;
}

.view-all-link:hover::after {
    width: 100%;
}

.dashboard-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 25px;
    border-radius: var(--radius-lg);
    text-decoration: none;
    color: white;
    font-weight: 600;
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.action-btn:hover::before {
    left: 100%;
}

.action-btn i {
    font-size: 28px;
    flex-shrink: 0;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
}

.btn-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    text-align: left;
}

.btn-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
}

.btn-desc {
    font-size: 14px;
    opacity: 0.95;
    font-weight: 400;
    line-height: 1.4;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.admin-btn {
    background: var(--admin-gradient);
}

.artisan-btn {
    background: var(--artisan-gradient);
}

.client-btn {
    background: var(--client-gradient);
}

.action-btn:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: var(--shadow-strong);
    color: white;
}

.loading {
    text-align: center;
    padding: 50px;
    color: #666;
}

.loading i {
    font-size: 3rem;
    margin-bottom: 20px;
    color: #7e57c2;
}

.loading p {
    font-size: 1.2rem;
}

/* Stat trends */
.stat-trend {
    font-size: 12px;
    font-weight: 500;
    margin-top: 5px;
    display: block;
}

.stat-trend.positive {
    color: #4caf50;
}

.stat-trend.neutral {
    color: #666;
}

/* Activity Feed */
.activity-feed {
    space-y: 15px;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}

.activity-content p {
    margin: 0 0 5px 0;
    color: #333;
}

.activity-time {
    font-size: 12px;
    color: #666;
}

/* Orders List */
.orders-list {
    space-y: 15px;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.order-item:last-child {
    border-bottom: none;
}

.order-info {
    flex: 1;
}

.order-client {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.order-project {
    color: #666;
    font-size: 14px;
    margin-bottom: 8px;
}

.order-details {
    display: flex;
    gap: 15px;
    font-size: 13px;
}

.order-date {
    color: #666;
}

.order-amount {
    font-weight: 600;
    color: #7e57c2;
}

.order-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.status-in-progress {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
}

.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.status-completed {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
}

/* Platform Stats */
.platform-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.platform-stat-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    text-align: center;
    color: #666;
}

.platform-stat-item strong {
    color: #7e57c2;
    font-size: 1.2em;
}

/* Artisan Recommendations */
.artisan-recommendations {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.artisan-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-radius: 12px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    cursor: pointer;
}

.artisan-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    background: white;
}

.artisan-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #7e57c2;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
}

.artisan-info {
    flex: 1;
}

.artisan-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.artisan-specialty {
    color: #666;
    font-size: 13px;
    margin-bottom: 6px;
}

.artisan-rating {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 4px;
}

.artisan-rating i {
    color: #ffc107;
    font-size: 12px;
}

.artisan-rating span {
    font-size: 12px;
    color: #666;
    margin-left: 5px;
}

.artisan-price {
    font-size: 13px;
    font-weight: 600;
    color: #7e57c2;
}

/* Artisan Visual Enhancements */
.artisan-visual {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
}

.artisan-avatar {
    position: relative;
    flex-shrink: 0;
}

.artisan-avatar img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.artisan-avatar:hover img {
    transform: scale(1.05);
    border-color: rgba(126, 87, 194, 0.8);
    box-shadow: 0 8px 25px rgba(126, 87, 194, 0.3);
}

.artisan-portfolio-preview {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.portfolio-thumb {
    width: 45px;
    height: 45px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.6);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    cursor: pointer;
}

.portfolio-thumb:hover {
    transform: scale(1.15) rotate(5deg);
    border-color: rgba(126, 87, 194, 0.8);
    box-shadow: 0 8px 20px rgba(126, 87, 194, 0.3);
    z-index: 10;
    position: relative;
}

.user-avatar-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 30px;
}

.user-avatar {
    position: relative;
    width: 120px;
    height: 120px;
    margin-bottom: 15px;
}

.user-avatar img, .avatar-placeholder {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.avatar-placeholder {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.8), rgba(139, 92, 246, 0.8));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    font-weight: 700;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.online-indicator {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, #10b981, #34d399);
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 0.9);
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
    animation: onlinePulse 2s ease-in-out infinite;
}

@keyframes onlinePulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    50% {
        box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
    }
}

.success-showcase {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin: 30px 0;
    flex-wrap: wrap;
}

.showcase-item {
    display: flex;
    align-items: center;
    gap: 15px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 15px 25px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    min-width: 200px;
}

.showcase-item:hover {
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.showcase-image {
    flex-shrink: 0;
}

.showcase-image img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.6);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.showcase-text {
    font-size: 14px;
    line-height: 1.4;
    color: rgba(255, 255, 255, 0.9);
}

.showcase-text strong {
    color: white;
    font-weight: 700;
}

/* Generated Avatar Styles */
.generated-avatar {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

.generated-avatar span {
    font-size: inherit;
}

.generated-avatar i {
    font-size: 14px;
}

.artisan-avatar-1 { background: linear-gradient(135deg, #f093fb, #f5576c); }
.artisan-avatar-2 { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.artisan-avatar-3 { background: linear-gradient(135deg, #43e97b, #38f9d7); }

.client-avatar-1 { background: linear-gradient(135deg, #fa709a, #fee140); }
.client-avatar-2 { background: linear-gradient(135deg, #a8edea, #fed6e3); }
.client-avatar-3 { background: linear-gradient(135deg, #d299c2, #fef9d7); }

.revenue-avatar-1 { background: linear-gradient(135deg, #ffecd2, #fcb69f); }
.revenue-avatar-2 { background: linear-gradient(135deg, #ff9a9e, #fecfef); }
.revenue-avatar-3 { background: linear-gradient(135deg, #a8edea, #fed6e3); }

.success-avatar-1 { background: linear-gradient(135deg, #89f7fe, #66a6ff); }
.success-avatar-2 { background: linear-gradient(135deg, #fdbb2d, #22c1c3); }
.success-avatar-3 { background: linear-gradient(135deg, #667eea, #764ba2); }

.pending-avatar-1 { background: linear-gradient(135deg, #f093fb, #f5576c); }
.pending-avatar-2 { background: linear-gradient(135deg, #ffecd2, #fcb69f); }
.pending-avatar-3 { background: linear-gradient(135deg, #a8edea, #fed6e3); }

.generated-icon {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.1));
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.9);
    font-size: 18px;
}

.showcase-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.6);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    font-size: 18px;
    font-weight: 700;
}

.artisan-profile-avatar {
    width: 60px;
    height: 60px;
    border: 3px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    font-size: 20px;
    font-weight: 700;
    border-radius: 50%;
}

.generated-portfolio {
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .dashboard-actions {
        grid-template-columns: 1fr;
    }

    .artisan-recommendations {
        grid-template-columns: 1fr;
    }

    .order-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .success-showcase {
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .showcase-item {
        min-width: unset;
        width: 100%;
        max-width: 280px;
    }

    .user-avatar {
        width: 100px;
        height: 100px;
    }

    .avatar-placeholder {
        font-size: 40px;
    }
}
</style>
