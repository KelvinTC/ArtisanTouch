<template>
    <div class="artisan-landing">
        <!-- Top Navigation Bar -->
        <nav class="top-nav">
            <div class="container">
                <div class="nav-content">
                    <div class="logo">
                        <i class="fas fa-hands"></i>
                        <span>ArtisanTouch</span>
                    </div>
                    <div class="nav-links">
                        <a href="/login" class="nav-link">Sign In</a>
                        <a href="/register" class="nav-link nav-cta">Sign Up</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Optimized Hero Section -->
        <div class="hero-section">
            <div class="animated-particles">
                <div class="particle" v-for="n in 12" :key="n"></div>
            </div>
            <div class="container">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-sparkles"></i>
                        <span>✨ Connect with Master Craftspeople</span>
                    </div>
                    <h1 class="hero-title">Turn Your Vision Into <span class="gradient-text">Reality</span></h1>
                    <p class="hero-subtitle">Find skilled artisans for custom furniture, jewelry, pottery, metalwork, and more</p>
                    
                    <!-- Quick Search -->
                    <div class="hero-search">
                        <div class="search-box">
                            <input 
                                type="text" 
                                v-model="searchQuery"
                                placeholder="What do you need crafted? (e.g., custom table, jewelry)" 
                                class="search-input"
                                @keyup.enter="performSearch"
                            >
                            <button @click="performSearch" class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        <div class="quick-categories">
                            <span @click="browseCategory('woodworking')" class="category-tag">🪵 Woodwork</span>
                            <span @click="browseCategory('jewelry')" class="category-tag">💎 Jewelry</span>
                            <span @click="browseCategory('pottery')" class="category-tag">🏺 Pottery</span>
                            <span @click="browseCategory('metalwork')" class="category-tag">🔨 Metal</span>
                        </div>
                    </div>

                    <!-- Key Stats -->
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Artisans</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">98%</div>
                            <div class="stat-label">Satisfied</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">24h</div>
                            <div class="stat-label">Response</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Artisan Works Gallery -->
        <div class="featured-section">
            <div class="container">
                <div class="section-header">
                    <h2>🎨 Amazing Artisan Creations</h2>
                    <p>Discover stunning handcrafted works from our talented community</p>
                </div>
                
                <div class="works-gallery">
                    <div class="gallery-track" ref="worksTrack">
                        <!-- API Artisan Works -->
                        <div class="work-card" v-for="(work, index) in displayedWorks" :key="`api-${index}`">
                            <div class="work-image">
                                <img v-if="work.image_url" :src="work.image_url" :alt="work.title" @error="handleImageError">
                                <div v-else class="work-placeholder" :style="work.placeholderStyle">
                                    <i :class="work.icon"></i>
                                </div>
                                <div class="work-overlay">
                                    <div class="work-info">
                                        <h4>{{ work.title }}</h4>
                                        <p class="work-category">{{ work.category }}</p>
                                        <div class="artisan-credit">
                                            <span>by {{ work.artisan_name }}</span>
                                            <div class="rating">
                                                <i class="fas fa-star"></i>
                                                <span>{{ work.rating || '4.8' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fallback Showcase Works -->
                        <div class="work-card" v-if="displayedWorks.length === 0" v-for="work in showcaseWorks" :key="`showcase-${work.id}`">
                            <div class="work-image">
                                <img v-if="work.imageUrl" :src="work.imageUrl" :alt="work.title" @error="handleImageError">
                                <div v-else class="work-placeholder" :style="work.imageStyle">
                                    <i :class="work.icon"></i>
                                </div>
                                <div class="work-overlay">
                                    <div class="work-info">
                                        <h4>{{ work.title }}</h4>
                                        <p class="work-category">{{ work.category }}</p>
                                        <div class="artisan-credit">
                                            <span>by {{ work.artisan }}</span>
                                            <div class="rating">
                                                <i class="fas fa-star"></i>
                                                <span>{{ work.rating }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Controls -->
                    <button @click="slideWorks('left')" class="gallery-btn gallery-prev">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button @click="slideWorks('right')" class="gallery-btn gallery-next">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Browse All Works Button -->
                <div class="browse-all-section">
                    <button @click="browseAllWorks()" class="browse-all-btn">
                        <i class="fas fa-images"></i>
                        Browse All Artisan Works
                    </button>
                </div>
            </div>
        </div>

        <!-- How It Works - Simplified -->
        <div class="how-it-works">
            <div class="container">
                <div class="section-header">
                    <h2>🚀 How ArtisanTouch Works</h2>
                    <p>Three simple steps to bring your vision to life</p>
                </div>
                
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>1. Search & Browse</h3>
                        <p>Find artisans by craft, location, or browse portfolios to discover the perfect match</p>
                    </div>
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>2. Connect & Discuss</h3>
                        <p>Chat directly, share your ideas, get quotes, and plan your custom project together</p>
                    </div>
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>3. Create & Enjoy</h3>
                        <p>Watch your vision come to life with progress updates and secure payment protection</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Demo Video -->
        <div class="demo-section">
            <div class="container">
                <div class="demo-content">
                    <div class="demo-text">
                        <h2>🎬 See It In Action</h2>
                        <p>Watch how easy it is to find and work with amazing artisans</p>
                        <button @click="playDemoVideo" class="demo-play-btn">
                            <i class="fas fa-play"></i>
                            Watch Demo (2 min)
                        </button>
                    </div>
                    <div class="demo-visual">
                        <div class="demo-placeholder" @click="playDemoVideo">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                            <div class="demo-overlay">
                                <span>🚀 Platform Demo</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Proof - Compact -->
        <div class="testimonials-section">
            <div class="container">
                <div class="section-header">
                    <h2>💬 What People Say</h2>
                </div>
                
                <div class="testimonials-grid">
                    <div class="testimonial-card" v-for="testimonial in compactTestimonials" :key="testimonial.id">
                        <div class="testimonial-content">
                            <div class="stars">
                                <i class="fas fa-star" v-for="n in 5" :key="n"></i>
                            </div>
                            <p>"{{ testimonial.text }}"</p>
                            <div class="testimonial-author">
                                <strong>{{ testimonial.name }}</strong>
                                <span>{{ testimonial.role }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Final CTA -->
        <div class="final-cta">
            <div class="container">
                <div class="cta-content">
                    <h2>Ready to Start Your Project? 🎨</h2>
                    <p>Join thousands who've brought their visions to life with skilled artisans</p>
                    <div class="cta-buttons">
                        <a href="/register" class="btn btn-primary">Get Started Free</a>
                        <a href="/discover#/discover" class="btn btn-outline">Browse Artisans</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simple Footer -->
        <footer class="simple-footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-brand">
                        <i class="fas fa-hands"></i>
                        <span>ArtisanTouch</span>
                    </div>
                    <div class="footer-links">
                        <a href="/register">Sign Up</a>
                        <a href="/login">Sign In</a>
                        <a href="/discover#/discover">Browse Artisans</a>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; 2025 ArtisanTouch. Connecting you with amazing craftspeople.</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script>
import Form from '../../core/form'

export default {
    name: "ArtisanLanding",
    data() {
        return {
            searchQuery: '',
            featuredArtisans: [],
            displayedWorks: [],
            currentSlide: 0,
            loading: true,
            showcaseWorks: [
                {
                    id: 1,
                    title: 'Handcrafted Oak Dining Table',
                    category: 'Woodworking',
                    artisan: 'Marcus Chen',
                    rating: '5.0',
                    icon: 'fas fa-tree',
                    imageUrl: 'https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #8B4513, #D2691E)' }
                },
                {
                    id: 2,
                    title: 'Sterling Silver Rings Set',
                    category: 'Jewelry',
                    artisan: 'Elena Rodriguez',
                    rating: '4.9',
                    icon: 'fas fa-ring',
                    imageUrl: 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #C0C0C0, #FFD700)' }
                },
                {
                    id: 3,
                    title: 'Ceramic Vase Collection',
                    category: 'Pottery',
                    artisan: 'Sarah Williams',
                    rating: '4.8',
                    icon: 'fas fa-vihara',
                    imageUrl: 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #8B4513, #CD853F)' }
                },
                {
                    id: 4,
                    title: 'Custom Leather Wallet',
                    category: 'Leatherwork',
                    artisan: 'David Thompson',
                    rating: '4.9',
                    icon: 'fas fa-wallet',
                    imageUrl: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #654321, #8B4513)' }
                },
                {
                    id: 5,
                    title: 'Stained Glass Window Panel',
                    category: 'Glasswork',
                    artisan: 'Maria Santos',
                    rating: '5.0',
                    icon: 'fas fa-palette',
                    imageUrl: 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #4169E1, #FF69B4)' }
                },
                {
                    id: 6,
                    title: 'Wrought Iron Garden Gate',
                    category: 'Metalwork',
                    artisan: 'James Wilson',
                    rating: '4.8',
                    icon: 'fas fa-hammer',
                    imageUrl: 'https://images.unsplash.com/photo-1504987367531-5c5a71eea7b0?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #2F4F4F, #696969)' }
                },
                {
                    id: 7,
                    title: 'Handwoven Textile Throw',
                    category: 'Textiles',
                    artisan: 'Anna Kim',
                    rating: '4.9',
                    icon: 'fas fa-cut',
                    imageUrl: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #FF6347, #FFD700)' }
                },
                {
                    id: 8,
                    title: 'Custom Oil Portrait',
                    category: 'Painting',
                    artisan: 'Robert Martinez',
                    rating: '5.0',
                    icon: 'fas fa-paint-brush',
                    imageUrl: 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=400&h=300&fit=crop&crop=center',
                    imageStyle: { background: 'linear-gradient(135deg, #FF4500, #FF8C00)' }
                }
            ],
            compactTestimonials: [
                {
                    id: 1,
                    text: "Found the perfect artisan for my custom dining table. Beautiful craftsmanship!",
                    name: "Jennifer M.",
                    role: "Homeowner"
                },
                {
                    id: 2,
                    text: "Amazing platform! Connected with a talented jewelry maker for my wedding rings.",
                    name: "Michael K.",
                    role: "Customer"
                },
                {
                    id: 3,
                    text: "As an artisan, ArtisanTouch helps me reach clients who truly value handmade work.",
                    name: "Sofia R.",
                    role: "Woodworker"
                }
            ]
        }
    },
    
    async mounted() {
        await this.loadFeaturedWorks();
        this.initializeAnimations();
        this.startWorksSlideshow();
    },

    methods: {
        async loadFeaturedWorks() {
            try {
                // Try to load portfolio items from API
                const response = await axios.get('/api/public/portfolio-items?featured=true&limit=8');
                if (response.data.portfolio_items && response.data.portfolio_items.length > 0) {
                    this.displayedWorks = response.data.portfolio_items.map(item => ({
                        id: item.id,
                        title: item.title || 'Artisan Creation',
                        category: item.category || 'Handcraft',
                        artisan_name: item.artisan?.name || 'Master Artisan',
                        rating: '4.8',
                        image_url: item.image_url,
                        icon: this.getCategoryIcon(item.category),
                        placeholderStyle: this.getCategoryStyle(item.category)
                    }));
                }
            } catch (error) {
                console.error('Error loading featured works:', error);
                // Will use fallback showcase works instead
            } finally {
                this.loading = false;
            }
        },

        getCategoryIcon(category) {
            const iconMap = {
                'woodworking': 'fas fa-tree',
                'jewelry': 'fas fa-ring',
                'pottery': 'fas fa-vihara',
                'metalwork': 'fas fa-hammer',
                'textiles': 'fas fa-cut',
                'glasswork': 'fas fa-palette',
                'leatherwork': 'fas fa-wallet',
                'painting': 'fas fa-paint-brush'
            };
            return iconMap[category?.toLowerCase()] || 'fas fa-hands';
        },

        getCategoryStyle(category) {
            const styleMap = {
                'woodworking': { background: 'linear-gradient(135deg, #8B4513, #D2691E)' },
                'jewelry': { background: 'linear-gradient(135deg, #C0C0C0, #FFD700)' },
                'pottery': { background: 'linear-gradient(135deg, #8B4513, #CD853F)' },
                'metalwork': { background: 'linear-gradient(135deg, #2F4F4F, #696969)' },
                'textiles': { background: 'linear-gradient(135deg, #FF6347, #FFD700)' },
                'glasswork': { background: 'linear-gradient(135deg, #4169E1, #FF69B4)' },
                'leatherwork': { background: 'linear-gradient(135deg, #654321, #8B4513)' },
                'painting': { background: 'linear-gradient(135deg, #FF4500, #FF8C00)' }
            };
            return styleMap[category?.toLowerCase()] || { background: 'linear-gradient(135deg, #667eea, #764ba2)' };
        },

        handleImageError(event) {
            // Hide broken image and show placeholder
            event.target.style.display = 'none';
            const placeholder = event.target.nextElementSibling;
            if (placeholder) {
                placeholder.style.display = 'flex';
            }
        },

        getArtisanSkills(artisan) {
            if (artisan.portfolio_items && artisan.portfolio_items.length > 0) {
                const keywords = ['woodworking', 'jewelry', 'pottery', 'textile', 'metal', 'glass', 'painting', 'leather'];
                const foundSkills = [];

                artisan.portfolio_items.forEach(item => {
                    const title = item.title.toLowerCase();
                    keywords.forEach(keyword => {
                        if (title.includes(keyword) && !foundSkills.includes(keyword)) {
                            foundSkills.push(keyword.charAt(0).toUpperCase() + keyword.slice(1));
                        }
                    });
                });

                return foundSkills.length > 0 ? foundSkills.slice(0, 2).join(' & ') : 'Custom Crafts';
            }
            return 'Various Skills';
        },

        getArtisanInitials(artisan) {
            if (artisan.name) {
                return artisan.name.split(' ').map(n => n[0]).join('').toUpperCase();
            }
            return 'MA';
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
            return { background: colors[Math.floor(Math.random() * colors.length)] };
        },

        performSearch() {
            window.location.href = '/discover#/discover';
        },

        browseCategory(category) {
            window.location.href = '/discover#/discover';
        },

        viewArtisan(artisanId) {
            window.location.href = '/discover#/discover';
        },

        playDemoVideo() {
            // Use window.Swal if available, otherwise create a simple modal
            if (window.Swal) {
                window.Swal.fire({
                    title: '🎬 Platform Demo',
                    html: `
                        <div class="demo-modal" style="text-align: center; padding: 20px;">
                            <i class="fas fa-video" style="font-size: 3rem; color: #667eea; margin-bottom: 1rem; display: block;"></i>
                            <h3 style="color: #333; margin-bottom: 15px;">Demo Coming Soon!</h3>
                            <p style="color: #666; margin-bottom: 20px;">We're creating an amazing demo video to showcase ArtisanTouch.</p>
                            <div class="demo-features" style="text-align: left; max-width: 300px; margin: 0 auto;">
                                <div style="margin: 10px 0; color: #555;">✨ Browse artisan portfolios</div>
                                <div style="margin: 10px 0; color: #555;">💬 Direct messaging system</div>
                                <div style="margin: 10px 0; color: #555;">🛡️ Secure project management</div>
                                <div style="margin: 10px 0; color: #555;">⭐ Review and rating system</div>
                            </div>
                            <p style="color: #666; margin-top: 20px; font-size: 0.9rem;">In the meantime, explore our platform to discover amazing artisans!</p>
                        </div>
                    `,
                    showCloseButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Explore Platform',
                    confirmButtonColor: '#667eea',
                    width: '500px',
                    customClass: {
                        popup: 'demo-video-modal'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.performSearch();
                    }
                });
            } else {
                // Fallback: simple alert and redirect
                alert('🎬 Demo Coming Soon!\n\nWe\'re creating an amazing demo video to showcase ArtisanTouch.\n\nExplore our platform to discover amazing artisans!');
                this.performSearch();
            }
        },

        slideWorks(direction) {
            const track = this.$refs.worksTrack;
            if (!track) return;
            
            const cardWidth = 320; // Width of each work card + gap
            const visibleCards = 3;
            const totalCards = Math.max(this.displayedWorks.length, this.showcaseWorks.length);
            const maxSlide = Math.max(0, totalCards - visibleCards);
            
            if (direction === 'left' && this.currentSlide > 0) {
                this.currentSlide--;
            } else if (direction === 'right' && this.currentSlide < maxSlide) {
                this.currentSlide++;
            }
            
            track.style.transform = `translateX(-${this.currentSlide * cardWidth}px)`;
        },

        startWorksSlideshow() {
            setInterval(() => {
                const totalCards = Math.max(this.displayedWorks.length, this.showcaseWorks.length);
                const maxSlide = Math.max(0, totalCards - 3);
                
                if (this.currentSlide >= maxSlide) {
                    this.currentSlide = 0;
                } else {
                    this.currentSlide++;
                }
                
                const track = this.$refs.worksTrack;
                if (track) {
                    track.style.transform = `translateX(-${this.currentSlide * 320}px)`;
                }
            }, 5000); // Slightly slower for better viewing
        },

        browseAllWorks() {
            window.location.href = '/discover#/discover';
        },

        initializeAnimations() {
            this.$nextTick(() => {
                const particles = document.querySelectorAll('.particle');
                particles.forEach((particle, index) => {
                    particle.style.left = `${Math.random() * 100}%`;
                    particle.style.animationDelay = `${Math.random() * 10}s`;
                    particle.style.animationDuration = `${10 + Math.random() * 20}s`;
                });
            });
        }
    }
}
</script>

<style scoped>
/* Global Styles */
.artisan-landing {
    min-height: 100vh;
    overflow-x: hidden;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Top Navigation */
.top-nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    z-index: 1000;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
}

.nav-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
    font-size: 1.3rem;
    color: #667eea;
}

.nav-links {
    display: flex;
    gap: 20px;
}

.nav-link {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.nav-cta {
    background: #667eea;
    color: white;
}

.nav-cta:hover {
    background: #5a6fd8;
    transform: translateY(-2px);
}

/* Hero Section */
.hero-section {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding-top: 80px;
}

.animated-particles {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
}

.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    animation: float 15s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
}

.hero-content {
    text-align: center;
    color: white;
    z-index: 2;
    position: relative;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 12px 24px;
    border-radius: 50px;
    margin-bottom: 30px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.hero-title {
    font-size: 3.5rem;
    font-weight: bold;
    margin-bottom: 20px;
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

.hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 40px;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

/* Hero Search */
.hero-search {
    max-width: 600px;
    margin: 40px auto;
}

.search-box {
    display: flex;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 50px;
    padding: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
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

.quick-categories {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.category-tag {
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.category-tag:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

/* Hero Stats */
.hero-stats {
    display: flex;
    justify-content: center;
    gap: 60px;
    margin-top: 60px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.stat-label {
    opacity: 0.8;
    font-size: 0.9rem;
}

/* Featured Section */
.featured-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-header h2 {
    font-size: 2.5rem;
    margin-bottom: 15px;
    color: #333;
}

.section-header p {
    font-size: 1.1rem;
    color: #666;
}

/* Works Gallery */
.works-gallery {
    position: relative;
    overflow: hidden;
}

.gallery-track {
    display: flex;
    gap: 30px;
    transition: transform 0.5s ease;
    padding: 20px;
}

.work-card {
    min-width: 290px;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.work-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.work-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.work-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.work-image:hover img {
    transform: scale(1.05);
}

.work-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.work-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.work-card:hover .work-overlay {
    transform: translateY(0);
}

.work-info h4 {
    font-size: 1.1rem;
    margin-bottom: 8px;
    font-weight: 600;
}

.work-category {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.artisan-credit {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.artisan-credit span {
    font-size: 0.85rem;
    opacity: 0.8;
}

.rating {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
}

.rating i {
    color: gold;
}

/* Browse All Section */
.browse-all-section {
    text-align: center;
    margin-top: 40px;
}

.browse-all-btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 50px;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.browse-all-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

/* Gallery Controls */
.gallery-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    background: white;
    border: none;
    border-radius: 50%;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 2;
}

.gallery-prev {
    left: -25px;
}

.gallery-next {
    right: -25px;
}

.gallery-btn:hover {
    background: #667eea;
    color: white;
    transform: translateY(-50%) scale(1.1);
}

/* How It Works */
.how-it-works {
    padding: 80px 0;
    background: white;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 40px;
    margin-top: 60px;
}

.step-card {
    text-align: center;
    padding: 40px 20px;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.step-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.step-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 2rem;
}

.step-card h3 {
    margin-bottom: 15px;
    color: #333;
}

/* Demo Section */
.demo-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: white;
}

.demo-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.demo-text h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.demo-text p {
    font-size: 1.1rem;
    margin-bottom: 30px;
    opacity: 0.9;
}

.demo-play-btn {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid white;
    color: white;
    padding: 15px 30px;
    border-radius: 50px;
    cursor: pointer;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.demo-play-btn:hover {
    background: white;
    color: #f5576c;
    transform: translateY(-3px);
}

.demo-visual {
    position: relative;
}

.demo-placeholder {
    aspect-ratio: 16/9;
    background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0.3));
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.demo-placeholder:hover {
    transform: scale(1.02);
}

.play-button {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #f5576c;
}

.demo-overlay {
    position: absolute;
    bottom: 20px;
    left: 20px;
    font-weight: 600;
}

/* Testimonials */
.testimonials-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 60px;
}

.testimonial-card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.testimonial-content .stars {
    color: gold;
    margin-bottom: 15px;
}

.testimonial-content p {
    font-style: italic;
    line-height: 1.6;
    margin-bottom: 20px;
    color: #333;
}

.testimonial-author strong {
    color: #333;
    display: block;
    margin-bottom: 5px;
}

.testimonial-author span {
    color: #666;
    font-size: 0.9rem;
}

/* Final CTA */
.final-cta {
    padding: 80px 0;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    text-align: center;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 40px;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 15px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-block;
    font-size: 1.1rem;
}

.btn-primary {
    background: white;
    color: #667eea;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
}

.btn-outline {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.btn-outline:hover {
    background: white;
    color: #667eea;
    transform: translateY(-3px);
}

/* Simple Footer */
.simple-footer {
    background: #2c3e50;
    color: white;
    padding: 40px 0 20px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
    font-size: 1.2rem;
}

.footer-links {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.footer-links a {
    color: #bdc3c7;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: white;
}

.footer-bottom {
    border-top: 1px solid #34495e;
    padding-top: 20px;
    text-align: center;
    color: #bdc3c7;
}

/* Demo Video Modal Styling */
:global(.demo-video-modal) {
    border-radius: 20px !important;
    font-family: inherit !important;
}

:global(.demo-video-modal .swal2-title) {
    font-size: 1.5rem !important;
    color: #333 !important;
}

:global(.demo-video-modal .swal2-html-container) {
    margin: 0 !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .hero-stats {
        gap: 30px;
    }
    
    .demo-content {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 40px;
    }
    
    .carousel-btn {
        display: none;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .footer-content {
        text-align: center;
        flex-direction: column;
    }
}
</style>