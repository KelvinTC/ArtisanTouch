<template>
    <div class="browse-portfolio">
        <div class="browse-header">
            <h2><i class="fas fa-palette"></i> Browse Amazing Portfolios</h2>
            <p>Discover incredible craftsmanship from talented artisans worldwide</p>
        </div>

        <!-- Advanced Filters -->
        <div class="filter-panel">
            <div class="filter-section">
                <div class="filter-group">
                    <label><i class="fas fa-search"></i> Search Portfolios</label>
                    <input 
                        v-model="filters.search" 
                        @input="debouncedSearch"
                        type="text" 
                        placeholder="Search by title, description, or artisan name..."
                        class="search-input"
                    >
                </div>
                
                <div class="filter-group">
                    <label><i class="fas fa-tools"></i> Craft Category</label>
                    <select v-model="filters.category" @change="applyFilters" class="filter-select">
                        <option value="">All Categories</option>
                        <option value="woodworking">🪵 Woodworking</option>
                        <option value="metalwork">🔨 Metalwork</option>
                        <option value="pottery">🏺 Pottery</option>
                        <option value="textiles">🧵 Textiles</option>
                        <option value="jewelry">💍 Jewelry</option>
                        <option value="leather">👜 Leatherwork</option>
                        <option value="art">🎨 Art & Design</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label><i class="fas fa-dollar-sign"></i> Price Range</label>
                    <select v-model="filters.priceRange" @change="applyFilters" class="filter-select">
                        <option value="">Any Price</option>
                        <option value="0-50">$0 - $50</option>
                        <option value="50-100">$50 - $100</option>
                        <option value="100-250">$100 - $250</option>
                        <option value="250-500">$250 - $500</option>
                        <option value="500+">$500+</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label><i class="fas fa-sort"></i> Sort By</label>
                    <select v-model="filters.sortBy" @change="applyFilters" class="filter-select">
                        <option value="views_desc">Most Popular</option>
                        <option value="created_desc">Newest First</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="rating_desc">Highest Rated</option>
                    </select>
                </div>
            </div>

            <div class="view-toggle">
                <button 
                    @click="viewMode = 'grid'" 
                    :class="{ active: viewMode === 'grid' }"
                    class="view-btn"
                >
                    <i class="fas fa-th"></i> Grid
                </button>
                <button 
                    @click="viewMode = 'list'" 
                    :class="{ active: viewMode === 'list' }"
                    class="view-btn"
                >
                    <i class="fas fa-list"></i> List
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="loading-state">
            <div class="spinner-large"></div>
            <p>Discovering amazing portfolios...</p>
        </div>

        <!-- Portfolio Grid/List -->
        <div v-else class="portfolio-container">
            <!-- Stats Bar -->
            <div class="results-stats">
                <p>
                    <strong>{{ totalItems }}</strong> portfolio items found
                    <span v-if="filters.search || filters.category || filters.priceRange"> 
                        • <a href="#" @click="clearFilters" class="clear-filters">Clear all filters</a>
                    </span>
                </p>
            </div>

            <!-- Grid View -->
            <div v-if="viewMode === 'grid'" class="portfolio-grid">
                <div 
                    v-for="item in portfolioItems" 
                    :key="item.id" 
                    class="portfolio-card"
                    @click="viewPortfolioItem(item)"
                >
                    <div class="card-image">
                        <!-- Image -->
                        <img 
                            v-if="item.type === 'image'" 
                            :src="item.media_url" 
                            :alt="item.title"
                            @error="handleImageError"
                        />
                        
                        <!-- Video Thumbnail -->
                        <div v-else-if="item.type === 'video'" class="video-thumbnail">
                            <img :src="getVideoThumbnail(item.media_url)" :alt="item.title" />
                            <div class="play-overlay">
                                <i class="fas fa-play-circle"></i>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="card-overlay">
                            <button @click.stop="toggleFavorite(item)" class="overlay-btn favorite-btn">
                                <i :class="item.is_favorite ? 'fas fa-heart' : 'far fa-heart'"></i>
                            </button>
                            <button @click.stop="contactArtisan(item.artisan)" class="overlay-btn contact-btn">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>

                        <!-- Price Badge -->
                        <div v-if="item.price" class="price-badge">
                            ${{ parseFloat(item.price).toFixed(2) }}
                        </div>
                    </div>

                    <div class="card-content">
                        <div class="card-header">
                            <h3 class="item-title">{{ item.title }}</h3>
                            <div class="artisan-info">
                                <div class="artisan-avatar">
                                    {{ getInitials(item.artisan.name, item.artisan.last_name) }}
                                </div>
                                <div class="artisan-details">
                                    <span class="artisan-name">{{ item.artisan.name }} {{ item.artisan.last_name }}</span>
                                    <div class="artisan-rating">
                                        <div class="stars">
                                            <i v-for="star in 5" :key="star" 
                                               :class="star <= item.artisan.average_rating ? 'fas fa-star' : 'far fa-star'">
                                            </i>
                                        </div>
                                        <span class="rating-text">({{ item.artisan.total_reviews || 0 }})</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="item-description">{{ truncateText(item.description, 100) }}</p>

                        <div class="card-footer">
                            <div class="item-stats">
                                <span><i class="fas fa-eye"></i> {{ item.views }}</span>
                                <span><i class="fas fa-clock"></i> {{ formatTimeAgo(item.created_at) }}</span>
                            </div>
                            <button @click.stop="requestQuote(item)" class="btn-quote">
                                <i class="fas fa-paper-plane"></i> Request Quote
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List View -->
            <div v-if="viewMode === 'list'" class="portfolio-list">
                <div 
                    v-for="item in portfolioItems" 
                    :key="item.id" 
                    class="portfolio-list-item"
                    @click="viewPortfolioItem(item)"
                >
                    <div class="list-image">
                        <img 
                            v-if="item.type === 'image'" 
                            :src="item.media_url" 
                            :alt="item.title"
                        />
                        <div v-else class="video-thumbnail">
                            <img :src="getVideoThumbnail(item.media_url)" :alt="item.title" />
                            <div class="play-icon"><i class="fas fa-play"></i></div>
                        </div>
                    </div>

                    <div class="list-content">
                        <div class="list-header">
                            <h3>{{ item.title }}</h3>
                            <div class="list-actions">
                                <button @click.stop="toggleFavorite(item)" class="action-btn">
                                    <i :class="item.is_favorite ? 'fas fa-heart' : 'far fa-heart'"></i>
                                </button>
                                <button @click.stop="requestQuote(item)" class="btn-quote-small">
                                    Request Quote
                                </button>
                            </div>
                        </div>

                        <div class="list-meta">
                            <span class="artisan-name">
                                <i class="fas fa-user"></i> {{ item.artisan.name }} {{ item.artisan.last_name }}
                            </span>
                            <div class="rating">
                                <i v-for="star in 5" :key="star" 
                                   :class="star <= item.artisan.average_rating ? 'fas fa-star' : 'far fa-star'">
                                </i>
                                <span>({{ item.artisan.total_reviews || 0 }})</span>
                            </div>
                            <span v-if="item.price" class="price">
                                <i class="fas fa-dollar-sign"></i> ${{ parseFloat(item.price).toFixed(2) }}
                            </span>
                        </div>

                        <p class="list-description">{{ item.description }}</p>

                        <div class="list-stats">
                            <span><i class="fas fa-eye"></i> {{ item.views }} views</span>
                            <span><i class="fas fa-clock"></i> {{ formatTimeAgo(item.created_at) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="portfolioItems.length === 0" class="empty-state">
                <i class="fas fa-search"></i>
                <h3>No Portfolio Items Found</h3>
                <p>Try adjusting your search criteria or browse different categories.</p>
                <button @click="clearFilters" class="btn-primary">Clear All Filters</button>
            </div>

            <!-- Pagination -->
            <div v-if="pagination && pagination.last_page > 1" class="pagination">
                <button 
                    @click="changePage(pagination.current_page - 1)"
                    :disabled="pagination.current_page <= 1"
                    class="page-btn"
                >
                    <i class="fas fa-chevron-left"></i> Previous
                </button>
                
                <div class="page-numbers">
                    <button 
                        v-for="page in getPageNumbers()" 
                        :key="page"
                        @click="changePage(page)"
                        :class="{ active: page === pagination.current_page }"
                        class="page-number"
                    >
                        {{ page }}
                    </button>
                </div>
                
                <button 
                    @click="changePage(pagination.current_page + 1)"
                    :disabled="pagination.current_page >= pagination.last_page"
                    class="page-btn"
                >
                    Next <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'BrowsePortfolio',
    data() {
        return {
            portfolioItems: [],
            loading: false,
            viewMode: 'grid', // 'grid' or 'list'
            totalItems: 0,
            pagination: null,
            currentPage: 1,
            searchTimeout: null,
            
            filters: {
                search: '',
                category: '',
                priceRange: '',
                sortBy: 'views_desc'
            }
        }
    },
    mounted() {
        this.loadPortfolioItems();
    },
    methods: {
        async loadPortfolioItems(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    page: page,
                    per_page: this.viewMode === 'grid' ? 12 : 8,
                    ...this.filters
                });

                const response = await axios.get(`/api/public/portfolio/browse?${params}`);
                console.log('Portfolio browse response:', response.data);
                
                if (response.data && response.data.body) {
                    this.portfolioItems = response.data.body.items || [];
                    this.totalItems = response.data.body.total || 0;
                    this.pagination = response.data.body.pagination || null;
                }
                
                this.currentPage = page;
            } catch (error) {
                console.error('Error loading portfolio items:', error);
                window.Swal.fire('Error!', 'Failed to load portfolio items', 'error');
            } finally {
                this.loading = false;
            }
        },

        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.applyFilters();
            }, 500);
        },

        applyFilters() {
            this.loadPortfolioItems(1);
        },

        clearFilters() {
            this.filters = {
                search: '',
                category: '',
                priceRange: '',
                sortBy: 'views_desc'
            };
            this.loadPortfolioItems(1);
        },

        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.loadPortfolioItems(page);
            }
        },

        getPageNumbers() {
            const current = this.pagination.current_page;
            const last = this.pagination.last_page;
            const delta = 2;
            const range = [];

            for (let i = Math.max(2, current - delta); i <= Math.min(last - 1, current + delta); i++) {
                range.push(i);
            }

            if (current - delta > 2) {
                range.unshift('...');
            }
            if (current + delta < last - 1) {
                range.push('...');
            }

            range.unshift(1);
            if (last !== 1) {
                range.push(last);
            }

            return range.filter((v, i, a) => a.indexOf(v) === i);
        },

        async viewPortfolioItem(item) {
            // Session-based view tracking
            const sessionKey = `portfolio_viewed_${item.id}`;
            const alreadyViewed = sessionStorage.getItem(sessionKey);
            
            try {
                let response;
                if (alreadyViewed) {
                    response = await axios.get(`/api/public/portfolio/${item.id}?no_increment=1`);
                } else {
                    response = await axios.get(`/api/public/portfolio/${item.id}`);
                    sessionStorage.setItem(sessionKey, 'true');
                }
                
                const fullItem = response.data.body.item.portfolio_item;
                const artisan = response.data.body.item.artisan;
                
                this.showPortfolioModal(fullItem, artisan);
                
                // Update item in list with new view count
                const itemIndex = this.portfolioItems.findIndex(i => i.id === item.id);
                if (itemIndex !== -1) {
                    this.portfolioItems[itemIndex].views = fullItem.views;
                }
                
            } catch (error) {
                console.error('Error viewing portfolio item:', error);
                window.Swal.fire('Error!', 'Failed to view portfolio item', 'error');
            }
        },

        showPortfolioModal(item, artisan) {
            let mediaHtml = '';
            if (item.type === 'image') {
                mediaHtml = `<img src="${item.media_url}" style="width: 100%; max-width: 500px; height: auto; border-radius: 8px; margin: 15px 0;" alt="${item.title}">`;
            } else if (item.type === 'video') {
                let embedUrl = item.media_url;
                if (item.media_url.includes('youtube.com/watch?v=')) {
                    const videoId = item.media_url.split('watch?v=')[1].split('&')[0];
                    embedUrl = `https://www.youtube.com/embed/${videoId}`;
                } else if (item.media_url.includes('youtu.be/')) {
                    const videoId = item.media_url.split('youtu.be/')[1].split('?')[0];
                    embedUrl = `https://www.youtube.com/embed/${videoId}`;
                }
                mediaHtml = `<iframe src="${embedUrl}" style="width: 100%; max-width: 500px; height: 280px; border-radius: 8px; margin: 15px 0;" frameborder="0" allowfullscreen></iframe>`;
            }

            window.Swal.fire({
                title: item.title,
                html: `
                    <div style="text-align: left;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #ff9800, #f57c00); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 10px;">
                                ${this.getInitials(artisan.name, artisan.last_name)}
                            </div>
                            <div>
                                <strong>${artisan.name} ${artisan.last_name}</strong>
                                <div style="color: #666; font-size: 14px;">Professional Artisan</div>
                            </div>
                        </div>
                        ${mediaHtml}
                        <p><strong>Description:</strong> ${item.description}</p>
                        ${item.price ? `<p><strong>Price:</strong> <span style="color: #28a745; font-size: 18px; font-weight: bold;">$${parseFloat(item.price).toFixed(2)}</span></p>` : ''}
                        <p><strong>Views:</strong> <span style="color: #ff9800; font-weight: bold;">${item.views}</span></p>
                        <div style="margin-top: 20px; text-align: center;">
                            <button onclick="requestQuoteForItem(${item.id})" style="background: #ff9800; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 5px; cursor: pointer; font-weight: 600;">
                                <i class="fas fa-paper-plane"></i> Request Quote
                            </button>
                            <button onclick="contactArtisan(${artisan.id})" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin: 5px; cursor: pointer; font-weight: 600;">
                                <i class="fas fa-comment"></i> Message Artisan
                            </button>
                        </div>
                    </div>
                `,
                width: '700px',
                showCloseButton: true,
                showConfirmButton: false
            });
            
            // Make functions available globally
            window.requestQuoteForItem = this.requestQuote;
            window.contactArtisan = this.contactArtisan;
        },

        async toggleFavorite(item) {
            try {
                const response = await axios.post(`/api/portfolio/${item.id}/favorite`);
                if (response.data.success) {
                    item.is_favorite = !item.is_favorite;
                    const action = item.is_favorite ? 'added to' : 'removed from';
                    window.Swal.fire({
                        title: 'Success!',
                        text: `Portfolio item ${action} your favorites`,
                        icon: 'success',
                        timer: 2000
                    });
                }
            } catch (error) {
                console.error('Error toggling favorite:', error);
                window.Swal.fire('Error!', 'Failed to update favorites', 'error');
            }
        },

        requestQuote(item) {
            // Navigate to request quote with pre-filled data
            this.$router.push({
                path: '/projects/create',
                query: {
                    artisan_id: item.artisan.id,
                    portfolio_item_id: item.id,
                    reference_title: item.title
                }
            });
        },

        contactArtisan(artisan) {
            this.$router.push(`/messages?artisan_id=${artisan.id}`);
        },

        getVideoThumbnail(url) {
            if (url.includes('youtube.com/watch?v=')) {
                const videoId = url.split('watch?v=')[1].split('&')[0];
                return `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;
            } else if (url.includes('youtu.be/')) {
                const videoId = url.split('youtu.be/')[1].split('?')[0];
                return `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;
            }
            return '/images/video-placeholder.jpg';
        },

        getInitials(firstName, lastName) {
            return (firstName?.charAt(0) || '') + (lastName?.charAt(0) || '');
        },

        truncateText(text, maxLength) {
            if (text.length <= maxLength) return text;
            return text.substr(0, maxLength) + '...';
        },

        formatTimeAgo(date) {
            const now = new Date();
            const past = new Date(date);
            const diffTime = Math.abs(now - past);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 1) return '1 day ago';
            if (diffDays < 7) return `${diffDays} days ago`;
            if (diffDays < 30) return `${Math.ceil(diffDays / 7)} weeks ago`;
            if (diffDays < 365) return `${Math.ceil(diffDays / 30)} months ago`;
            return `${Math.ceil(diffDays / 365)} years ago`;
        },

        handleImageError(event) {
            event.target.src = '/images/placeholder.jpg';
        }
    }
}
</script>

<style scoped>
.browse-portfolio {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.browse-header {
    text-align: center;
    margin-bottom: 40px;
}

.browse-header h2 {
    color: #333;
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.browse-header p {
    color: #666;
    font-size: 1.1rem;
}

/* Filter Panel */
.filter-panel {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
}

.filter-section {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.filter-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.search-input, .filter-select {
    width: 100%;
    padding: 12px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.search-input:focus, .filter-select:focus {
    outline: none;
    border-color: #ff9800;
}

.view-toggle {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.view-btn {
    padding: 10px 20px;
    border: 2px solid #e0e0e0;
    background: white;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.view-btn.active {
    background: #ff9800;
    color: white;
    border-color: #ff9800;
}

/* Loading */
.loading-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.spinner-large {
    width: 50px;
    height: 50px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #ff9800;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 20px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Results */
.results-stats {
    margin-bottom: 20px;
    color: #666;
}

.clear-filters {
    color: #ff9800;
    text-decoration: none;
}

/* Grid View */
.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.portfolio-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.portfolio-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(255, 152, 0, 0.15);
}

.card-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.video-thumbnail {
    position: relative;
    height: 100%;
}

.play-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 3rem;
    color: rgba(255, 255, 255, 0.9);
}

.card-overlay {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    gap: 10px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.portfolio-card:hover .card-overlay {
    opacity: 1;
}

.overlay-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.9);
    cursor: pointer;
    transition: all 0.3s ease;
}

.overlay-btn:hover {
    background: white;
    transform: scale(1.1);
}

.price-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 8px 12px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 14px;
}

.card-content {
    padding: 20px;
}

.card-header {
    margin-bottom: 15px;
}

.item-title {
    font-size: 1.3rem;
    color: #333;
    margin: 0 0 10px 0;
}

.artisan-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.artisan-avatar {
    width: 35px;
    height: 35px;
    background: linear-gradient(135deg, #ff9800, #f57c00);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 14px;
}

.artisan-name {
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.artisan-rating {
    display: flex;
    align-items: center;
    gap: 5px;
}

.stars i {
    color: #ffc107;
    font-size: 12px;
}

.rating-text {
    font-size: 12px;
    color: #666;
}

.item-description {
    color: #666;
    line-height: 1.5;
    margin-bottom: 15px;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.item-stats {
    display: flex;
    gap: 15px;
    font-size: 12px;
    color: #999;
}

.btn-quote {
    background: #ff9800;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    transition: background 0.3s ease;
}

.btn-quote:hover {
    background: #f57c00;
}

/* List View */
.portfolio-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 40px;
}

.portfolio-list-item {
    background: white;
    border-radius: 15px;
    display: flex;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    cursor: pointer;
}

.portfolio-list-item:hover {
    transform: translateX(5px);
}

.list-image {
    width: 200px;
    height: 150px;
    flex-shrink: 0;
}

.list-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.list-content {
    padding: 20px;
    flex: 1;
}

.list-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.list-header h3 {
    color: #333;
    margin: 0;
}

.list-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.action-btn {
    background: none;
    border: 1px solid #e0e0e0;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn:hover {
    background: #ff9800;
    color: white;
    border-color: #ff9800;
}

.btn-quote-small {
    background: #ff9800;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
}

.list-meta {
    display: flex;
    gap: 20px;
    align-items: center;
    margin-bottom: 10px;
    font-size: 14px;
}

.list-meta .artisan-name {
    color: #333;
    font-weight: 600;
}

.list-meta .rating {
    color: #ffc107;
}

.list-meta .price {
    color: #28a745;
    font-weight: 600;
}

.list-description {
    color: #666;
    margin-bottom: 10px;
}

.list-stats {
    display: flex;
    gap: 20px;
    font-size: 12px;
    color: #999;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #ddd;
}

.btn-primary {
    background: #ff9800;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    margin-top: 20px;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin-top: 40px;
}

.page-btn {
    padding: 10px 15px;
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.page-btn:hover:not(:disabled) {
    background: #ff9800;
    color: white;
    border-color: #ff9800;
}

.page-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.page-numbers {
    display: flex;
    gap: 5px;
}

.page-number {
    width: 40px;
    height: 40px;
    border: 2px solid #e0e0e0;
    background: white;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.page-number.active {
    background: #ff9800;
    color: white;
    border-color: #ff9800;
}

/* Responsive */
@media (max-width: 768px) {
    .filter-section {
        grid-template-columns: 1fr;
    }
    
    .portfolio-grid {
        grid-template-columns: 1fr;
    }
    
    .portfolio-list-item {
        flex-direction: column;
    }
    
    .list-image {
        width: 100%;
        height: 200px;
    }
}
</style>