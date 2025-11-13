<template>
    <div class="portfolio-manager">
        <div class="portfolio-header">
            <h2><i class="fas fa-images"></i> Portfolio Manager</h2>
            <div class="header-actions">
                <button @click="resetViews" class="btn-warning" title="Reset all views to 0 for testing">
                    <i class="fas fa-refresh"></i> Reset Views (Testing)
                </button>
                <button @click="showCreateModal = true" class="btn-primary">
                    <i class="fas fa-plus"></i> Add New Item
                </button>
            </div>
        </div>

        <!-- Portfolio Grid -->
        <div class="portfolio-grid" v-if="portfolioItems.length > 0">
            <div v-for="item in portfolioItems" :key="item.id" class="portfolio-item">
                <div class="portfolio-image">
                    <img v-if="item.type === 'image'" :src="item.media_url" :alt="item.title" />
                    <video v-else-if="item.type === 'video'" :src="item.media_url" controls></video>
                    <div class="portfolio-overlay">
                        <button @click="editItem(item)" class="overlay-btn">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button @click="deleteItem(item.id)" class="overlay-btn delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="portfolio-info">
                    <h3>{{ item.title }}</h3>
                    <p>{{ item.description }}</p>
                    <div class="portfolio-price" v-if="item.price">
                        <span class="price-tag">
                            <i class="fas fa-dollar-sign"></i> ${{ parseFloat(item.price).toFixed(2) }}
                        </span>
                    </div>
                    <div class="portfolio-stats">
                        <span><i class="fas fa-eye"></i> {{ item.views }} views</span>
                        <span><i class="fas fa-calendar"></i> {{ formatDate(item.created_at) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="empty-state">
            <i class="fas fa-images"></i>
            <h3>No Portfolio Items Yet</h3>
            <p>Start showcasing your work by adding your first portfolio item.</p>
            <button @click="showCreateModal = true" class="btn-primary">
                <i class="fas fa-plus"></i> Add First Item
            </button>
        </div>

        <!-- Create/Edit Modal -->
        <div v-if="showCreateModal" class="modal-overlay" @click="closeModal">
            <div class="modal-content" @click.stop>
                <div class="modal-header">
                    <h3>{{ editingItem ? 'Edit' : 'Add New' }} Portfolio Item</h3>
                    <button @click="closeModal" class="close-btn">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form @submit.prevent="submitForm" class="portfolio-form">
                    <div class="form-group">
                        <label>Title *</label>
                        <input v-model="form.title" type="text" required />
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea v-model="form.description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Media URL *</label>
                        <input v-model="form.media_url" type="url" required />
                    </div>
                    <div class="form-group">
                        <label>Type *</label>
                        <select v-model="form.type" required>
                            <option value="image">Image</option>
                            <option value="video">Video</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input v-model="form.price" type="number" step="0.01" min="0" placeholder="0.00" />
                        <small>Optional - Leave empty if not for sale</small>
                    </div>
                    <div class="form-actions">
                        <button type="button" @click="closeModal" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">
                            {{ editingItem ? 'Update' : 'Create' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "PortfolioManager",
    data() {
        return {
            portfolioItems: [],
            showCreateModal: false,
            editingItem: null,
            form: {
                title: '',
                description: '',
                media_url: '',
                type: 'image',
                price: ''
            }
        }
    },
    mounted() {
        this.loadPortfolioItems();
    },
    methods: {
        async loadPortfolioItems() {
            try {
                const response = await axios.get('/api/artisan/portfolio');
                console.log('Portfolio API response:', response.data);
                
                // Extract portfolio items from the response structure
                if (response.data && response.data.body && response.data.body.portfolio) {
                    this.portfolioItems = response.data.body.portfolio;
                } else if (response.data && response.data.body) {
                    this.portfolioItems = response.data.body;
                } else {
                    this.portfolioItems = [];
                }
                
                console.log('Loaded portfolio items:', this.portfolioItems);
            } catch (error) {
                console.error('Error loading portfolio items:', error);
                this.portfolioItems = [];
            }
        },
        async submitForm() {
            console.log('submitForm called');
            console.log('Form data:', this.form);
            try {
                // Clean up form data - convert empty price to null
                const formData = { ...this.form };
                if (formData.price === '' || formData.price === null) {
                    formData.price = null;
                } else {
                    formData.price = parseFloat(formData.price);
                }
                
                const url = this.editingItem 
                    ? `/api/artisan/portfolio/${this.editingItem.id}` 
                    : '/api/artisan/portfolio';
                const method = this.editingItem ? 'put' : 'post';
                
                console.log('Making request:', method, url);
                console.log('Cleaned form data:', formData);
                const response = await axios[method](url, formData);
                console.log('Response:', response.data);
                
                if (response.data.success) {
                    window.Swal.fire('Success!', response.data.message, 'success');
                    this.loadPortfolioItems();
                    this.closeModal();
                }
            } catch (error) {
                console.error('Error saving portfolio item:', error);
                window.Swal.fire('Error!', 'Failed to save portfolio item', 'error');
            }
        },
        editItem(item) {
            this.editingItem = item;
            this.form = { ...item };
            this.showCreateModal = true;
        },
        async deleteItem(id) {
            const result = await window.Swal.fire({
                title: 'Are you sure?',
                text: 'This portfolio item will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            });

            if (result.isConfirmed) {
                try {
                    await axios.delete(`/api/artisan/portfolio/${id}`);
                    window.Swal.fire('Deleted!', 'Portfolio item has been deleted.', 'success');
                    this.loadPortfolioItems();
                } catch (error) {
                    window.Swal.fire('Error!', 'Failed to delete portfolio item', 'error');
                }
            }
        },
        closeModal() {
            console.log('closeModal called');
            this.showCreateModal = false;
            this.editingItem = null;
            this.form = {
                title: '',
                description: '',
                media_url: '',
                type: 'image',
                price: ''
            };
        },
        async resetViews() {
            const result = await window.Swal.fire({
                title: 'Reset Portfolio Views?',
                text: 'This will set all your portfolio views to 0 for testing the new tracking system. Are you sure?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reset Views',
                cancelButtonText: 'Cancel'
            });

            if (result.isConfirmed) {
                try {
                    const response = await axios.post('/api/artisan/portfolio/reset-views');
                    console.log('Views reset response:', response.data);
                    
                    if (response.data.success) {
                        window.Swal.fire({
                            title: 'Views Reset!',
                            html: `
                                <div style="text-align: left;">
                                    <p><strong>Success!</strong> ${response.data.body.reset.message}</p>
                                    <hr style="margin: 15px 0;">
                                    <h4>🧪 How to Test Real Tracking:</h4>
                                    <ol style="text-align: left;">
                                        <li>Go to the <strong>Discovery Page</strong> (/discover)</li>
                                        <li>Click on your artisan profile</li>
                                        <li>Click "View Details" on portfolio items</li>
                                        <li>Watch the view counts increase in real-time!</li>
                                        <li>Check your dashboard to see updated totals</li>
                                    </ol>
                                    <p style="color: #ff9800; font-weight: bold;">Every click will now increment views by +1</p>
                                </div>
                            `,
                            width: '600px',
                            icon: 'success'
                        });
                        
                        // Reload portfolio items to show 0 views
                        this.loadPortfolioItems();
                    }
                } catch (error) {
                    console.error('Error resetting views:', error);
                    window.Swal.fire('Error!', 'Failed to reset views', 'error');
                }
            }
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString();
        }
    }
}
</script>

<style scoped>
.portfolio-manager {
    padding: 20px;
}

.portfolio-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.portfolio-header h2 {
    color: #333;
    margin: 0;
}

.portfolio-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.portfolio-item {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.portfolio-item:hover {
    transform: translateY(-5px);
}

.portfolio-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.portfolio-image img,
.portfolio-image video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.portfolio-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.portfolio-item:hover .portfolio-overlay {
    opacity: 1;
}

.overlay-btn {
    padding: 10px;
    border: none;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    cursor: pointer;
    transition: background 0.3s ease;
}

.overlay-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

.overlay-btn.delete:hover {
    background: rgba(244, 67, 54, 0.8);
}

.portfolio-info {
    padding: 15px;
}

.portfolio-info h3 {
    margin: 0 0 10px 0;
    color: #333;
}

.portfolio-info p {
    margin: 0 0 10px 0;
    color: #666;
    font-size: 14px;
}

.portfolio-price {
    margin: 0 0 15px 0;
}

.price-tag {
    display: inline-block;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

.price-tag i {
    margin-right: 4px;
}

.portfolio-stats {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #999;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #ddd;
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.close-btn {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    color: #666;
}

.portfolio-form {
    padding: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.form-group textarea {
    height: 80px;
    resize: vertical;
}

.form-group small {
    display: block;
    margin-top: 5px;
    color: #999;
    font-size: 12px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.btn-primary,
.btn-secondary {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #ff9800;
    color: white;
}

.btn-primary:hover {
    background: #f57c00;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
}

@media (max-width: 768px) {
    .portfolio-grid {
        grid-template-columns: 1fr;
    }
    
    .portfolio-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
}
</style>