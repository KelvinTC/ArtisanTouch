<template>
    <div class="artisan-discovery">
        <!-- Header Section with Landing Page Styling -->
        <div class="discovery-header">
            <div class="header-badge">
                <i class="fas fa-sparkles"></i>
                <span>✨ Discover Amazing Artisans</span>
            </div>
            <h1 class="discovery-title">Explore Stunning <span class="gradient-text">Handcrafted Works</span></h1>
            <p class="discovery-subtitle">Connect with skilled craftspeople and view their amazing creations</p>
        </div>

        <!-- Enhanced Search and Filters -->
        <div class="search-section">
            <div class="search-container">
                <div class="main-search">
                    <input 
                        v-model="searchQuery" 
                        @input="searchArtisans"
                        type="text" 
                        placeholder="Search by artisan name, skills, or project type..."
                        class="search-input"
                    >
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="filter-pills">
                    <button 
                        :class="['filter-pill', selectedSkill === '' ? 'active' : '']"
                        @click="filterBySkill('')"
                    >All Crafts</button>
                    <button 
                        :class="['filter-pill', selectedSkill === 'woodworking' ? 'active' : '']"
                        @click="filterBySkill('woodworking')"
                    >🪵 Woodwork</button>
                    <button 
                        :class="['filter-pill', selectedSkill === 'jewelry' ? 'active' : '']"
                        @click="filterBySkill('jewelry')"
                    >💎 Jewelry</button>
                    <button 
                        :class="['filter-pill', selectedSkill === 'pottery' ? 'active' : '']"
                        @click="filterBySkill('pottery')"
                    >🏺 Pottery</button>
                    <button 
                        :class="['filter-pill', selectedSkill === 'metalwork' ? 'active' : '']"
                        @click="filterBySkill('metalwork')"
                    >🔨 Metalwork</button>
                    <button 
                        :class="['filter-pill', selectedSkill === 'textiles' ? 'active' : '']"
                        @click="filterBySkill('textiles')"
                    >🧵 Textiles</button>
                    <button 
                        :class="['filter-pill', selectedSkill === 'painting' ? 'active' : '']"
                        @click="filterBySkill('painting')"
                    >🎨 Painting</button>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="loading-state">
            <div class="spinner"></div>
            <p>Discovering amazing artisans...</p>
        </div>

        <!-- Enhanced Artisans Grid with Portfolio Focus -->
        <div v-else class="artisans-showcase">
            <div 
                v-for="artisan in artisans" 
                :key="artisan.id" 
                class="artisan-showcase-card"
                @click="viewArtisan(artisan.id)"
            >
                <!-- Portfolio Preview Gallery -->
                <div class="portfolio-preview">
                    <div v-if="getPortfolioPreview(artisan).length > 0" class="preview-gallery">
                        <div 
                            v-for="(item, index) in getPortfolioPreview(artisan).slice(0, 3)" 
                            :key="index"
                            class="preview-item"
                            :class="{ 'main-preview': index === 0 }"
                        >
                            <img 
                                v-if="getCategoryImage(item.title)" 
                                :src="getCategoryImage(item.title)" 
                                :alt="item.title"
                                @error="handleImageError"
                            >
                            <img 
                                v-else-if="item.type === 'image' && item.media_url" 
                                :src="item.media_url" 
                                :alt="item.title"
                                @error="handleImageError"
                            >
                            <div v-else class="placeholder-work">
                                <div :style="getCategoryStyle(item.title)">
                                    <i :class="getCategoryIcon(item.title)"></i>
                                </div>
                            </div>
                            <div class="work-badge" v-if="item.price">
                                ${{ parseFloat(item.price).toFixed(0) }}
                            </div>
                            <div class="video-badge" v-if="item.type === 'video'">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div v-if="artisan.portfolio_items_count > 3" class="more-items">
                            +{{ artisan.portfolio_items_count - 3 }}
                        </div>
                    </div>
                    <div v-else class="no-portfolio-preview">
                        <div class="artisan-avatar" :style="getArtisanAvatar(artisan)">
                            {{ getInitials(artisan.name, artisan.last_name) }}
                        </div>
                    </div>
                </div>
                
                <!-- Artisan Info Overlay -->
                <div class="artisan-info-overlay">
                    <div class="artisan-details">
                        <h3>{{ artisan.name }} {{ artisan.last_name }}</h3>
                        <p class="artisan-specialty">{{ getArtisanDescription(artisan) }}</p>
                        
                        <div class="artisan-metrics">
                            <div class="metric">
                                <i class="fas fa-images"></i>
                                <span>{{ artisan.portfolio_items_count }} works</span>
                            </div>
                            <div class="metric">
                                <i class="fas fa-eye"></i>
                                <span>{{ artisan.total_portfolio_views || 0 }} views</span>
                            </div>
                            <div class="metric">
                                <i class="fas fa-star"></i>
                                <span>{{ artisan.average_rating ? parseFloat(artisan.average_rating).toFixed(1) : '5.0' }}</span>
                            </div>
                        </div>
                        
                        <div class="view-portfolio-action">
                            <i class="fas fa-folder-open"></i>
                            <span>View Full Portfolio</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="!loading && artisans.length === 0" class="empty-state">
            <i class="fas fa-palette"></i>
            <h3>No Artisans Found</h3>
            <p>Try adjusting your search criteria or browse different craft categories</p>
            <button @click="clearFilters" class="clear-filters-btn">
                <i class="fas fa-redo"></i>
                Clear All Filters
            </button>
        </div>

        <!-- Enhanced Pagination -->
        <div v-if="pagination && pagination.last_page > 1" class="pagination-section">
            <button 
                @click="changePage(pagination.current_page - 1)"
                :disabled="pagination.current_page <= 1"
                class="page-btn prev-btn"
            >
                <i class="fas fa-chevron-left"></i>
                Previous
            </button>
            
            <div class="page-indicators">
                <span class="page-info">
                    Page {{ pagination.current_page }} of {{ pagination.last_page }}
                </span>
                <span class="results-count">
                    ({{ pagination.total }} artisans found)
                </span>
            </div>
            
            <button 
                @click="changePage(pagination.current_page + 1)"
                :disabled="pagination.current_page >= pagination.last_page"
                class="page-btn next-btn"
            >
                Next
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ArtisanDiscovery',
    data() {
        return {
            artisans: [],
            loading: false,
            searchQuery: '',
            selectedSkill: '',
            pagination: null,
            currentPage: 1,
            searchTimeout: null
        }
    },
    mounted() {
        console.log('ArtisanDiscovery mounted');
        this.testAPI();
    },
    methods: {
        async testAPI() {
            console.log('Testing API connectivity...');
            try {
                const response = await axios.get('/api/public/artisans');
                console.log('API test successful:', response.data);
                this.loadArtisans();
            } catch (error) {
                console.error('API test failed:', error);
                if (window.Swal) {
                    window.Swal.fire('Connection Issue', 'Unable to load artisans. Please refresh the page.', 'warning');
                }
                this.loading = false;
            }
        },

        async loadArtisans(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    page: page,
                    per_page: 12,
                    include_portfolio: true // Request portfolio items
                });
                
                if (this.searchQuery) {
                    params.append('search', this.searchQuery);
                }
                
                if (this.selectedSkill) {
                    params.append('skills', this.selectedSkill);
                }

                const response = await axios.get(`/api/public/artisans?${params}`);
                
                if (response.data && response.data.body && response.data.body.artisans) {
                    const artisansData = response.data.body.artisans.data || response.data.body.artisans;
                    this.artisans = Array.isArray(artisansData) ? artisansData : [];
                    this.pagination = response.data.body.artisans;
                } else {
                    this.artisans = [];
                }
                
                this.currentPage = page;
            } catch (error) {
                console.error('Error loading artisans:', error);
                if (window.Swal) {
                    window.Swal.fire('Error!', 'Failed to load artisans', 'error');
                }
            } finally {
                this.loading = false;
            }
        },

        getPortfolioPreview(artisan) {
            return artisan.portfolio_items || [];
        },

        getArtisanAvatar(artisan) {
            const colors = [
                'linear-gradient(135deg, #667eea, #764ba2)',
                'linear-gradient(135deg, #f093fb, #f5576c)',
                'linear-gradient(135deg, #4facfe, #00f2fe)',
                'linear-gradient(135deg, #43e97b, #38f9d7)',
                'linear-gradient(135deg, #fa709a, #fee140)',
                'linear-gradient(135deg, #a8edea, #fed6e3)'
            ];
            const index = (artisan.id || 0) % colors.length;
            return { background: colors[index] };
        },

        getCategoryIcon(title) {
            const iconMap = {
                'wood': 'fas fa-tree',
                'jewelry': 'fas fa-ring',
                'pottery': 'fas fa-vihara',
                'metal': 'fas fa-hammer',
                'textile': 'fas fa-cut',
                'glass': 'fas fa-palette',
                'leather': 'fas fa-wallet',
                'painting': 'fas fa-paint-brush'
            };
            
            const titleLower = title.toLowerCase();
            for (const [key, icon] of Object.entries(iconMap)) {
                if (titleLower.includes(key)) {
                    return icon;
                }
            }
            return 'fas fa-hands';
        },

        getCategoryStyle(title) {
            const styleMap = {
                'wood': { background: 'linear-gradient(135deg, #8B4513, #D2691E)' },
                'jewelry': { background: 'linear-gradient(135deg, #C0C0C0, #FFD700)' },
                'pottery': { background: 'linear-gradient(135deg, #8B4513, #CD853F)' },
                'metal': { background: 'linear-gradient(135deg, #2F4F4F, #696969)' },
                'textile': { background: 'linear-gradient(135deg, #FF6347, #FFD700)' },
                'glass': { background: 'linear-gradient(135deg, #4169E1, #FF69B4)' },
                'leather': { background: 'linear-gradient(135deg, #654321, #8B4513)' },
                'painting': { background: 'linear-gradient(135deg, #FF4500, #FF8C00)' }
            };
            
            const titleLower = title.toLowerCase();
            for (const [key, style] of Object.entries(styleMap)) {
                if (titleLower.includes(key)) {
                    return style;
                }
            }
            return { background: 'linear-gradient(135deg, #667eea, #764ba2)' };
        },

        getCategoryImage(title) {
            const imageMap = {
                // Most specific terms first - order matters!
                
                // Specific woodworking items
                'dining table': 'https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=300&fit=crop&crop=center',
                'kitchen cabinet': 'https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=300&fit=crop&crop=center',
                'guitar body': 'https://images.unsplash.com/photo-1516924962500-2b4b3b99ea02?w=400&h=300&fit=crop&crop=center',
                'acoustic guitar': 'https://images.unsplash.com/photo-1516924962500-2b4b3b99ea02?w=400&h=300&fit=crop&crop=center',
                'rocking chair': 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=300&fit=crop&crop=center',
                
                // Specific jewelry items  
                'diamond ring': 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=300&fit=crop&crop=center',
                'engagement ring': 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=300&fit=crop&crop=center',
                'wedding band': 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=300&fit=crop&crop=center',
                'silver necklace': 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=400&h=300&fit=crop&crop=center',
                'gold earrings': 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&h=300&fit=crop&crop=center',
                'geometric earrings': 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&h=300&fit=crop&crop=center',
                'rose gold': 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&h=300&fit=crop&crop=center',
                
                // Specific pottery items
                'dinnerware set': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'southwestern vase': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'ceramic bowl': 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&h=300&fit=crop&crop=center',
                'garden planter': 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=300&fit=crop&crop=center',
                
                // Specific metalwork items
                'wrought iron': 'https://images.unsplash.com/photo-1504987367531-5c5a71eea7b0?w=400&h=300&fit=crop&crop=center',
                'iron gate': 'https://images.unsplash.com/photo-1504987367531-5c5a71eea7b0?w=400&h=300&fit=crop&crop=center',
                'wind chimes': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'copper chimes': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'brass hardware': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'metal sculpture': 'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?w=400&h=300&fit=crop&crop=center',
                
                // Specific textile items
                'handwoven blanket': 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                'throw pillow': 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                'embroidery hoop': 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                
                // Specific glass items
                'stained glass': 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop&crop=center',
                'glass panel': 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop&crop=center',
                'blown glass': 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop&crop=center',
                
                // Specific leather items
                'leather wallet': 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center',
                'leather handbag': 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center',
                'leather belt': 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center',
                
                // General terms - less specific  
                'table': 'https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=300&fit=crop&crop=center',
                'cabinet': 'https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=300&fit=crop&crop=center',
                'chair': 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=300&fit=crop&crop=center',
                'guitar': 'https://images.unsplash.com/photo-1516924962500-2b4b3b99ea02?w=400&h=300&fit=crop&crop=center',
                'ring': 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=300&fit=crop&crop=center',
                'necklace': 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=400&h=300&fit=crop&crop=center',
                'earrings': 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&h=300&fit=crop&crop=center',
                'vase': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'bowl': 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&h=300&fit=crop&crop=center',
                'planter': 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=300&fit=crop&crop=center',
                'sculpture': 'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?w=400&h=300&fit=crop&crop=center',
                'blanket': 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                'pillow': 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                'wallet': 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center',
                'bag': 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center',
                
                // Broad category terms - least specific
                'wood': 'https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=300&fit=crop&crop=center',
                'furniture': 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=300&fit=crop&crop=center',
                'jewelry': 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=300&fit=crop&crop=center',
                'pottery': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'ceramic': 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                'metal': 'https://images.unsplash.com/photo-1504987367531-5c5a71eea7b0?w=400&h=300&fit=crop&crop=center',
                'textile': 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                'glass': 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop&crop=center',
                'leather': 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center'
            };
            
            const titleLower = title.toLowerCase();
            for (const [key, image] of Object.entries(imageMap)) {
                if (titleLower.includes(key)) {
                    return image;
                }
            }
            return null; // Return null if no match found, will use placeholder
        },

        handleImageError(event) {
            event.target.style.display = 'none';
            const placeholder = event.target.nextElementSibling;
            if (placeholder) {
                placeholder.style.display = 'flex';
            }
        },

        filterBySkill(skill) {
            this.selectedSkill = skill;
            this.searchArtisans();
        },

        clearFilters() {
            this.searchQuery = '';
            this.selectedSkill = '';
            this.loadArtisans(1);
        },

        searchArtisans() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.loadArtisans(1);
            }, 500);
        },

        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.loadArtisans(page);
                // Scroll to top of results
                document.querySelector('.artisan-discovery').scrollIntoView({ behavior: 'smooth' });
            }
        },

        async viewArtisan(artisanId) {
            try {
                const response = await axios.get(`/api/public/artisans/${artisanId}`);
                this.showArtisanPortfolio(artisanId);
            } catch (error) {
                console.error('Error viewing artisan:', error);
                if (window.Swal) {
                    window.Swal.fire('Error!', 'Failed to load artisan profile', 'error');
                }
            }
        },

        async showArtisanPortfolio(artisanId) {
            try {
                const response = await axios.get(`/api/public/artisans/${artisanId}/portfolio`);
                const portfolioItems = response.data.body.portfolio || [];
                
                if (portfolioItems.length > 0) {
                    const portfolioHtml = portfolioItems.map(item => {
                        let mediaHtml = '';
                        const stockImage = this.getCategoryImage(item.title);
                        if (stockImage) {
                            mediaHtml = `<div class="portfolio-image-container">
                                <img src="${stockImage}" alt="${item.title}" onclick="viewFullImage('${stockImage}', '${item.title}')">
                            </div>`;
                        } else if (item.type === 'image' && item.media_url) {
                            mediaHtml = `<div class="portfolio-image-container">
                                <img src="${item.media_url}" alt="${item.title}" onclick="viewFullImage('${item.media_url}', '${item.title}')">
                            </div>`;
                        } else if (item.type === 'video') {
                            let thumbnailUrl = '';
                            if (item.media_url.includes('youtube.com/watch?v=')) {
                                const videoId = item.media_url.split('watch?v=')[1].split('&')[0];
                                thumbnailUrl = `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;
                            } else if (item.media_url.includes('youtu.be/')) {
                                const videoId = item.media_url.split('youtu.be/')[1].split('?')[0];
                                thumbnailUrl = `https://img.youtube.com/vi/${videoId}/hqdefault.jpg`;
                            }
                            
                            if (thumbnailUrl) {
                                mediaHtml = `<div class="portfolio-video-container">
                                    <img src="${thumbnailUrl}" alt="${item.title}">
                                    <div class="video-play-overlay" onclick="playVideo('${item.media_url}', '${item.title}')">
                                        <i class="fas fa-play"></i>
                                        <span>Play Video</span>
                                    </div>
                                </div>`;
                            }
                        } else {
                            // Fallback to placeholder if no stock image found
                            mediaHtml = `<div class="portfolio-placeholder" style="${this.getCategoryStyle(item.title).background}">
                                <i class="${this.getCategoryIcon(item.title)}"></i>
                            </div>`;
                        }
                        
                        return `<div class="portfolio-item-card">
                            <div class="portfolio-item-header">
                                <h4>${item.title}</h4>
                                ${item.price ? `<div class="price-tag">$${parseFloat(item.price).toFixed(2)}</div>` : ''}
                            </div>
                            ${mediaHtml}
                            <div class="portfolio-item-content">
                                <p class="item-description">${item.description}</p>
                                <div class="item-stats">
                                    <span class="views-count"><i class="fas fa-eye"></i> ${item.views} views</span>
                                    <button onclick="viewPortfolioItem(${item.id})" class="view-details-btn">
                                        <i class="fas fa-expand-alt"></i> View Details
                                    </button>
                                </div>
                            </div>
                        </div>`;
                    }).join('');
                    
                    if (window.Swal) {
                        window.Swal.fire({
                            title: '🎨 Portfolio Collection',
                            html: `
                                <style>
                                    .portfolio-grid {
                                        display: grid;
                                        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                                        gap: 20px;
                                        max-height: 600px;
                                        overflow-y: auto;
                                        padding: 20px 10px;
                                    }
                                    .portfolio-item-card {
                                        background: white;
                                        border-radius: 15px;
                                        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                                        overflow: hidden;
                                        transition: transform 0.2s ease;
                                    }
                                    .portfolio-item-card:hover {
                                        transform: translateY(-3px);
                                    }
                                    .portfolio-item-header {
                                        display: flex;
                                        justify-content: space-between;
                                        align-items: center;
                                        padding: 15px 20px;
                                        background: linear-gradient(135deg, #667eea, #764ba2);
                                        color: white;
                                    }
                                    .portfolio-item-header h4 {
                                        margin: 0;
                                        font-size: 1.1rem;
                                        font-weight: 600;
                                    }
                                    .price-tag {
                                        background: rgba(255,255,255,0.2);
                                        padding: 5px 12px;
                                        border-radius: 20px;
                                        font-weight: 600;
                                        font-size: 0.9rem;
                                    }
                                    .portfolio-image-container, .portfolio-video-container {
                                        position: relative;
                                        height: 200px;
                                        overflow: hidden;
                                        cursor: pointer;
                                    }
                                    .portfolio-image-container img, .portfolio-video-container img {
                                        width: 100%;
                                        height: 100%;
                                        object-fit: cover;
                                        transition: transform 0.3s ease;
                                    }
                                    .portfolio-image-container:hover img, .portfolio-video-container:hover img {
                                        transform: scale(1.05);
                                    }
                                    .video-play-overlay {
                                        position: absolute;
                                        top: 0;
                                        left: 0;
                                        right: 0;
                                        bottom: 0;
                                        background: rgba(0,0,0,0.6);
                                        display: flex;
                                        flex-direction: column;
                                        align-items: center;
                                        justify-content: center;
                                        color: white;
                                        cursor: pointer;
                                        transition: background 0.3s ease;
                                    }
                                    .video-play-overlay:hover {
                                        background: rgba(0,0,0,0.8);
                                    }
                                    .video-play-overlay i {
                                        font-size: 3rem;
                                        margin-bottom: 8px;
                                    }
                                    .video-play-overlay span {
                                        font-weight: 600;
                                        font-size: 1rem;
                                    }
                                    .portfolio-placeholder {
                                        height: 200px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        color: white;
                                        font-size: 3rem;
                                    }
                                    .portfolio-item-content {
                                        padding: 15px 20px;
                                    }
                                    .item-description {
                                        color: #666;
                                        line-height: 1.5;
                                        margin: 0 0 15px 0;
                                        font-size: 0.95rem;
                                    }
                                    .item-stats {
                                        display: flex;
                                        justify-content: space-between;
                                        align-items: center;
                                    }
                                    .views-count {
                                        color: #999;
                                        font-size: 0.9rem;
                                    }
                                    .view-details-btn {
                                        background: linear-gradient(135deg, #667eea, #764ba2);
                                        color: white;
                                        border: none;
                                        padding: 8px 16px;
                                        border-radius: 20px;
                                        cursor: pointer;
                                        font-weight: 600;
                                        font-size: 0.85rem;
                                        transition: transform 0.2s ease;
                                    }
                                    .view-details-btn:hover {
                                        transform: translateY(-1px);
                                    }
                                </style>
                                <div class="portfolio-grid">${portfolioHtml}</div>
                            `,
                            width: '1000px',
                            showCloseButton: true,
                            customClass: {
                                popup: 'portfolio-modal'
                            }
                        });
                    }
                    
                    // Add global functions for image and video viewing
                    window.viewFullImage = function(imageUrl, title) {
                        window.Swal.fire({
                            title: title,
                            html: `<img src="${imageUrl}" style="width: 100%; max-width: 600px; height: auto; border-radius: 10px;" alt="${title}">`,
                            width: '700px',
                            showCloseButton: true,
                            showConfirmButton: false
                        });
                    };
                    
                    window.playVideo = function(videoUrl, title) {
                        let embedUrl = videoUrl;
                        if (videoUrl.includes('youtube.com/watch?v=')) {
                            const videoId = videoUrl.split('watch?v=')[1].split('&')[0];
                            embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                        } else if (videoUrl.includes('youtu.be/')) {
                            const videoId = videoUrl.split('youtu.be/')[1].split('?')[0];
                            embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                        }
                        
                        window.Swal.fire({
                            title: title,
                            html: `<iframe src="${embedUrl}" style="width: 100%; height: 400px; border-radius: 10px;" frameborder="0" allowfullscreen></iframe>`,
                            width: '800px',
                            showCloseButton: true,
                            showConfirmButton: false
                        });
                    };
                    
                    window.viewPortfolioItem = this.viewPortfolioItem;
                } else {
                    if (window.Swal) {
                        window.Swal.fire('Empty Portfolio', 'This artisan is still building their portfolio. Check back soon!', 'info');
                    }
                }
                
            } catch (error) {
                console.error('Error loading portfolio:', error);
                if (window.Swal) {
                    window.Swal.fire('Error!', 'Failed to load portfolio', 'error');
                }
            }
        },

        async viewPortfolioItem(itemId) {
            try {
                const sessionKey = `portfolio_viewed_${itemId}`;
                const alreadyViewed = sessionStorage.getItem(sessionKey);
                
                let response;
                if (alreadyViewed) {
                    response = await axios.get(`/api/public/portfolio/${itemId}?no_increment=1`);
                } else {
                    response = await axios.get(`/api/public/portfolio/${itemId}`);
                    sessionStorage.setItem(sessionKey, 'true');
                }
                
                const item = response.data.body.item.portfolio_item;
                const artisan = response.data.body.item.artisan;
                
                let mediaHtml = '';
                if (item.type === 'image') {
                    mediaHtml = `<img src="${item.media_url}" style="width: 100%; max-width: 500px; height: auto; border-radius: 10px; margin: 15px 0;" alt="${item.title}">`;
                } else if (item.type === 'video') {
                    let embedUrl = item.media_url;
                    if (item.media_url.includes('youtube.com/watch?v=')) {
                        const videoId = item.media_url.split('watch?v=')[1].split('&')[0];
                        embedUrl = `https://www.youtube.com/embed/${videoId}`;
                    } else if (item.media_url.includes('youtu.be/')) {
                        const videoId = item.media_url.split('youtu.be/')[1].split('?')[0];
                        embedUrl = `https://www.youtube.com/embed/${videoId}`;
                    }
                    
                    mediaHtml = `<iframe src="${embedUrl}" style="width: 100%; max-width: 500px; height: 280px; border-radius: 10px; margin: 15px 0;" frameborder="0" allowfullscreen></iframe>`;
                }

                if (window.Swal) {
                    window.Swal.fire({
                        title: item.title,
                        html: `
                            <div style="text-align: left;">
                                <p style="margin-bottom: 10px;"><strong>Artisan:</strong> ${artisan.name} ${artisan.last_name}</p>
                                <div style="text-align: center;">${mediaHtml}</div>
                                <p style="line-height: 1.6; margin: 15px 0;"><strong>Description:</strong> ${item.description}</p>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                                    ${item.price ? `<div><strong>Price:</strong> <span style="color: #28a745; font-size: 20px; font-weight: bold;">$${parseFloat(item.price).toFixed(2)}</span></div>` : ''}
                                    <div><strong>Views:</strong> <span style="color: #667eea; font-weight: bold;">${item.views}</span></div>
                                </div>
                            </div>
                        `,
                        width: '700px',
                        showCloseButton: true,
                        customClass: {
                            popup: 'portfolio-detail-modal'
                        }
                    });
                }
                
                this.loadArtisans(this.currentPage);
                
            } catch (error) {
                console.error('Error viewing portfolio item:', error);
                if (window.Swal) {
                    window.Swal.fire('Error!', 'Failed to view portfolio item', 'error');
                }
            }
        },

        getArtisanDescription(artisan) {
            if (artisan.artisan_profile?.skills) {
                return artisan.artisan_profile.skills;
            }
            
            if (artisan.portfolio_items && artisan.portfolio_items.length > 0) {
                const titles = artisan.portfolio_items.map(item => item.title.toLowerCase()).join(' ');
                
                if (titles.includes('wood') || titles.includes('table') || titles.includes('cabinet')) {
                    return 'Woodworking & Carpentry Specialist';
                } else if (titles.includes('metal') || titles.includes('iron') || titles.includes('steel')) {
                    return 'Metalworking & Forging Expert';
                } else if (titles.includes('pottery') || titles.includes('ceramic') || titles.includes('clay')) {
                    return 'Pottery & Ceramics Artist';
                } else if (titles.includes('fabric') || titles.includes('textile') || titles.includes('sewing')) {
                    return 'Textiles & Fiber Arts Creator';
                } else if (titles.includes('jewelry') || titles.includes('ring') || titles.includes('necklace')) {
                    return 'Jewelry & Accessories Designer';
                } else if (titles.includes('leather') || titles.includes('bag') || titles.includes('belt')) {
                    return 'Leatherwork & Accessories Maker';
                } else {
                    return 'Custom Handmade Crafts Artisan';
                }
            }
            
            return artisan.portfolio_items_count > 3 ? 'Experienced Master Craftsperson' : 'Skilled Artisan & Maker';
        },

        getInitials(firstName, lastName) {
            return (firstName?.charAt(0) || '') + (lastName?.charAt(0) || '');
        }
    }
}
</script>

<style scoped>
.artisan-discovery {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 40px 20px;
}

/* Header Section */
.discovery-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 40px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 30px;
    color: white;
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
}

.header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 12px 24px;
    border-radius: 50px;
    margin-bottom: 20px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.discovery-title {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 15px;
    line-height: 1.2;
}

.gradient-text {
    background: linear-gradient(45deg, #fff, #f0f8ff, #fff);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientShift 3s ease-in-out infinite;
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.discovery-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

/* Search Section */
.search-section {
    margin-bottom: 40px;
}

.search-container {
    max-width: 800px;
    margin: 0 auto;
}

.main-search {
    display: flex;
    background: white;
    border-radius: 50px;
    padding: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 15px 20px;
    font-size: 1rem;
    background: transparent;
    color: #333;
}

.search-input::placeholder {
    color: #666;
}

.search-btn {
    background: #667eea;
    border: none;
    border-radius: 50px;
    padding: 15px 20px;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: #5a6fd8;
    transform: scale(1.05);
}

.filter-pills {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
}

.filter-pill {
    background: rgba(255, 255, 255, 0.8);
    border: 2px solid transparent;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    font-weight: 500;
}

.filter-pill:hover {
    background: white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.filter-pill.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

/* Loading State */
.loading-state {
    text-align: center;
    padding: 80px 20px;
    color: #666;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 20px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Artisans Showcase */
.artisans-showcase {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

.artisan-showcase-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
}

.artisan-showcase-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
}

/* Portfolio Preview */
.portfolio-preview {
    height: 250px;
    overflow: hidden;
    position: relative;
}

.preview-gallery {
    display: flex;
    height: 100%;
    gap: 2px;
}

.preview-item {
    flex: 1;
    position: relative;
    overflow: hidden;
}

.preview-item.main-preview {
    flex: 2;
}

.preview-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.preview-item:hover img {
    transform: scale(1.1);
}

.placeholder-work {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.placeholder-work img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: inherit;
}

.placeholder-work > div {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.work-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.video-badge {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 10px;
    border-radius: 50%;
    font-size: 1.2rem;
}

.more-items {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(102, 126, 234, 0.9);
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.no-portfolio-preview {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.artisan-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
}

/* Info Overlay */
.artisan-info-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.7) 70%, transparent 100%);
    color: white;
    padding: 20px;
    transform: translateY(50%);
    transition: transform 0.3s ease;
}

.artisan-showcase-card:hover .artisan-info-overlay {
    transform: translateY(0);
}

.artisan-details h3 {
    margin: 0 0 8px 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.artisan-specialty {
    margin: 0 0 15px 0;
    opacity: 0.9;
    font-size: 1rem;
}

.artisan-metrics {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.metric {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.9rem;
}

.metric i {
    color: #667eea;
}

.view-portfolio-action {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    font-size: 1rem;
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

.clear-filters-btn {
    background: #667eea;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    margin-top: 20px;
    transition: all 0.3s ease;
}

.clear-filters-btn:hover {
    background: #5a6fd8;
    transform: translateY(-2px);
}

/* Pagination */
.pagination-section {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    margin-top: 50px;
    flex-wrap: wrap;
}

.page-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.page-btn:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.page-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.page-indicators {
    text-align: center;
}

.page-info {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.results-count {
    font-size: 1rem;
    color: #666;
}

/* SweetAlert Custom Styles */
:global(.portfolio-modal) {
    border-radius: 20px !important;
}

:global(.portfolio-detail-modal) {
    border-radius: 20px !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .discovery-title {
        font-size: 2rem;
    }
    
    .discovery-subtitle {
        font-size: 1rem;
    }
    
    .filter-pills {
        justify-content: center;
    }
    
    .artisans-showcase {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .pagination-section {
        flex-direction: column;
        gap: 15px;
    }
}
</style>