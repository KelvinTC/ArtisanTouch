<template>
    <div class="start-project">
        <div class="project-header">
            <h2><i class="fas fa-rocket"></i> Start Your Dream Project</h2>
            <p>Connect with skilled artisans and bring your vision to life</p>
        </div>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div :class="{ active: currentStep >= 1, completed: currentStep > 1 }" class="step">
                <div class="step-number">1</div>
                <div class="step-label">Project Details</div>
            </div>
            <div :class="{ active: currentStep >= 2, completed: currentStep > 2 }" class="step">
                <div class="step-number">2</div>
                <div class="step-label">Budget & Timeline</div>
            </div>
            <div :class="{ active: currentStep >= 3, completed: currentStep > 3 }" class="step">
                <div class="step-number">3</div>
                <div class="step-label">Find Artisans</div>
            </div>
            <div :class="{ active: currentStep >= 4 }" class="step">
                <div class="step-number">4</div>
                <div class="step-label">Submit Request</div>
            </div>
        </div>

        <!-- Step 1: Project Details -->
        <div v-if="currentStep === 1" class="step-content">
            <div class="step-card">
                <h3><i class="fas fa-lightbulb"></i> Tell us about your project</h3>
                
                <!-- Project Type Selection -->
                <div class="form-group">
                    <label>What type of project are you looking for? *</label>
                    <div class="project-types">
                        <div 
                            v-for="type in projectTypes" 
                            :key="type.id"
                            @click="selectProjectType(type)"
                            :class="{ selected: form.project_type === type.id }"
                            class="project-type-card"
                        >
                            <div class="type-icon">{{ type.icon }}</div>
                            <div class="type-name">{{ type.name }}</div>
                            <div class="type-desc">{{ type.description }}</div>
                        </div>
                    </div>
                </div>

                <!-- Project Title -->
                <div class="form-group">
                    <label>Project Title *</label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        placeholder="e.g., Custom dining table for my home"
                        class="form-input"
                        required
                    />
                </div>

                <!-- Project Description -->
                <div class="form-group">
                    <label>Describe your project in detail *</label>
                    <textarea 
                        v-model="form.description" 
                        placeholder="Tell us about your vision, requirements, materials, dimensions, style preferences, etc."
                        class="form-textarea"
                        rows="5"
                        required
                    ></textarea>
                    <div class="char-count">{{ form.description.length }}/1000 characters</div>
                </div>

                <!-- Reference Images -->
                <div class="form-group">
                    <label>Reference Images or Inspiration</label>
                    <div class="image-upload-area">
                        <input 
                            type="file" 
                            ref="fileInput"
                            @change="handleFileUpload"
                            multiple 
                            accept="image/*"
                            class="file-input"
                        />
                        <div @click="$refs.fileInput.click()" class="upload-zone">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload reference images</p>
                            <small>Drag & drop or click to browse (Max 5 images, 5MB each)</small>
                        </div>
                        
                        <!-- Uploaded Images Preview -->
                        <div v-if="uploadedImages.length > 0" class="uploaded-images">
                            <div v-for="(image, index) in uploadedImages" :key="index" class="image-preview">
                                <img :src="image.preview" :alt="image.name" />
                                <button @click="removeImage(index)" class="remove-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="form-group">
                    <label>Project Location *</label>
                    <div class="location-inputs">
                        <input 
                            v-model="form.city" 
                            type="text" 
                            placeholder="City"
                            class="form-input"
                            required
                        />
                        <input 
                            v-model="form.state" 
                            type="text" 
                            placeholder="State/Province"
                            class="form-input"
                            required
                        />
                        <select v-model="form.country" class="form-select" required>
                            <option value="">Select Country</option>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="UK">United Kingdom</option>
                            <option value="AU">Australia</option>
                            <option value="DE">Germany</option>
                            <option value="FR">France</option>
                            <option value="IT">Italy</option>
                            <option value="ES">Spain</option>
                        </select>
                    </div>
                    <div class="form-note">
                        <i class="fas fa-info-circle"></i>
                        This helps us find artisans in your area or those willing to work remotely
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Budget & Timeline -->
        <div v-if="currentStep === 2" class="step-content">
            <div class="step-card">
                <h3><i class="fas fa-calculator"></i> Budget & Timeline</h3>
                
                <!-- Budget Range -->
                <div class="form-group">
                    <label>What's your budget range? *</label>
                    <div class="budget-options">
                        <div 
                            v-for="budget in budgetRanges" 
                            :key="budget.id"
                            @click="form.budget_range = budget.id"
                            :class="{ selected: form.budget_range === budget.id }"
                            class="budget-card"
                        >
                            <div class="budget-amount">{{ budget.range }}</div>
                            <div class="budget-desc">{{ budget.description }}</div>
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="form-group">
                    <label>When do you need this completed? *</label>
                    <div class="timeline-options">
                        <div 
                            v-for="timeline in timelineOptions" 
                            :key="timeline.id"
                            @click="form.timeline = timeline.id"
                            :class="{ selected: form.timeline === timeline.id }"
                            class="timeline-card"
                        >
                            <div class="timeline-icon">{{ timeline.icon }}</div>
                            <div class="timeline-label">{{ timeline.label }}</div>
                            <div class="timeline-desc">{{ timeline.description }}</div>
                        </div>
                    </div>
                </div>

                <!-- Specific Deadline -->
                <div v-if="form.timeline === 'specific'" class="form-group">
                    <label>Specific Deadline Date</label>
                    <input 
                        v-model="form.deadline_date" 
                        type="date" 
                        :min="minDate"
                        class="form-input"
                    />
                </div>

                <!-- Project Urgency -->
                <div class="form-group">
                    <label>Project Priority</label>
                    <div class="priority-options">
                        <div 
                            v-for="priority in priorityLevels" 
                            :key="priority.id"
                            @click="form.priority = priority.id"
                            :class="{ selected: form.priority === priority.id }"
                            class="priority-card"
                        >
                            <div class="priority-indicator" :style="{ background: priority.color }"></div>
                            <div class="priority-label">{{ priority.label }}</div>
                            <div class="priority-desc">{{ priority.description }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Find Artisans -->
        <div v-if="currentStep === 3" class="step-content">
            <div class="step-card">
                <h3><i class="fas fa-users"></i> Find the Perfect Artisan</h3>
                
                <!-- Artisan Preferences -->
                <div class="form-group">
                    <label>Do you have any artisan preferences?</label>
                    <div class="preference-options">
                        <label class="checkbox-option">
                            <input type="checkbox" v-model="form.local_preferred" />
                            <span class="checkmark"></span>
                            Prefer local artisans in my area
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" v-model="form.experienced_only" />
                            <span class="checkmark"></span>
                            Only highly experienced artisans (5+ years)
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" v-model="form.portfolio_required" />
                            <span class="checkmark"></span>
                            Must have portfolio with similar work
                        </label>
                        <label class="checkbox-option">
                            <input type="checkbox" v-model="form.reviews_required" />
                            <span class="checkmark"></span>
                            Must have positive client reviews
                        </label>
                    </div>
                </div>

                <!-- Specific Artisan -->
                <div class="form-group" v-if="suggestedArtisan">
                    <label>Recommended Artisan</label>
                    <div class="artisan-suggestion">
                        <div class="artisan-card">
                            <div class="artisan-avatar">
                                {{ getInitials(suggestedArtisan.name, suggestedArtisan.last_name) }}
                            </div>
                            <div class="artisan-details">
                                <h4>{{ suggestedArtisan.name }} {{ suggestedArtisan.last_name }}</h4>
                                <p>{{ suggestedArtisan.skills || 'Skilled Artisan' }}</p>
                                <div class="artisan-stats">
                                    <span><i class="fas fa-star"></i> {{ suggestedArtisan.rating || '5.0' }}</span>
                                    <span><i class="fas fa-project-diagram"></i> {{ suggestedArtisan.projects || '15' }} projects</span>
                                </div>
                            </div>
                            <div class="artisan-actions">
                                <button 
                                    @click="form.specific_artisan_id = suggestedArtisan.id"
                                    :class="{ active: form.specific_artisan_id === suggestedArtisan.id }"
                                    class="select-artisan-btn"
                                >
                                    {{ form.specific_artisan_id === suggestedArtisan.id ? 'Selected' : 'Select This Artisan' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Communication Preferences -->
                <div class="form-group">
                    <label>How would you like to communicate?</label>
                    <div class="communication-options">
                        <label class="radio-option">
                            <input type="radio" v-model="form.communication_method" value="platform" />
                            <span class="radio-mark"></span>
                            Through ArtisanTouch messaging platform
                        </label>
                        <label class="radio-option">
                            <input type="radio" v-model="form.communication_method" value="email" />
                            <span class="radio-mark"></span>
                            Direct email communication
                        </label>
                        <label class="radio-option">
                            <input type="radio" v-model="form.communication_method" value="phone" />
                            <span class="radio-mark"></span>
                            Phone calls preferred
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4: Review & Submit -->
        <div v-if="currentStep === 4" class="step-content">
            <div class="step-card">
                <h3><i class="fas fa-check-circle"></i> Review Your Project Request</h3>
                
                <div class="review-sections">
                    <!-- Project Overview -->
                    <div class="review-section">
                        <h4><i class="fas fa-project-diagram"></i> Project Overview</h4>
                        <div class="review-item">
                            <strong>Title:</strong> {{ form.title }}
                        </div>
                        <div class="review-item">
                            <strong>Type:</strong> {{ getProjectTypeName() }}
                        </div>
                        <div class="review-item">
                            <strong>Description:</strong> 
                            <p>{{ form.description }}</p>
                        </div>
                        <div class="review-item">
                            <strong>Location:</strong> {{ form.city }}, {{ form.state }}, {{ getCountryName() }}
                        </div>
                    </div>

                    <!-- Budget & Timeline -->
                    <div class="review-section">
                        <h4><i class="fas fa-calendar-alt"></i> Budget & Timeline</h4>
                        <div class="review-item">
                            <strong>Budget:</strong> {{ getBudgetRangeName() }}
                        </div>
                        <div class="review-item">
                            <strong>Timeline:</strong> {{ getTimelineName() }}
                        </div>
                        <div v-if="form.deadline_date" class="review-item">
                            <strong>Deadline:</strong> {{ formatDate(form.deadline_date) }}
                        </div>
                        <div class="review-item">
                            <strong>Priority:</strong> {{ getPriorityName() }}
                        </div>
                    </div>

                    <!-- Preferences -->
                    <div class="review-section">
                        <h4><i class="fas fa-user-check"></i> Artisan Preferences</h4>
                        <div class="preference-list">
                            <div v-if="form.local_preferred" class="preference-item">
                                <i class="fas fa-check text-success"></i> Prefer local artisans
                            </div>
                            <div v-if="form.experienced_only" class="preference-item">
                                <i class="fas fa-check text-success"></i> Experienced artisans only
                            </div>
                            <div v-if="form.portfolio_required" class="preference-item">
                                <i class="fas fa-check text-success"></i> Portfolio with similar work required
                            </div>
                            <div v-if="form.reviews_required" class="preference-item">
                                <i class="fas fa-check text-success"></i> Positive reviews required
                            </div>
                        </div>
                        <div class="review-item">
                            <strong>Communication:</strong> {{ getCommunicationMethodName() }}
                        </div>
                    </div>
                </div>

                <!-- Terms & Agreement -->
                <div class="terms-section">
                    <label class="checkbox-option large">
                        <input type="checkbox" v-model="form.terms_agreed" required />
                        <span class="checkmark"></span>
                        I agree to the <a href="/terms" target="_blank">Terms of Service</a> and understand that submitting this request will allow qualified artisans to contact me with proposals.
                    </label>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="navigation-buttons">
            <button 
                v-if="currentStep > 1" 
                @click="previousStep" 
                class="btn btn-secondary"
            >
                <i class="fas fa-chevron-left"></i> Previous
            </button>
            
            <button 
                v-if="currentStep < 4" 
                @click="nextStep" 
                :disabled="!canProceed"
                class="btn btn-primary"
            >
                Next <i class="fas fa-chevron-right"></i>
            </button>
            
            <button 
                v-if="currentStep === 4" 
                @click="submitProject" 
                :disabled="!form.terms_agreed || submitting"
                class="btn btn-success"
            >
                <i class="fas fa-rocket"></i> 
                {{ submitting ? 'Submitting...' : 'Submit Project Request' }}
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'StartProject',
    data() {
        return {
            currentStep: 1,
            submitting: false,
            uploadedImages: [],
            suggestedArtisan: null,
            
            form: {
                project_type: '',
                title: '',
                description: '',
                city: '',
                state: '',
                country: '',
                budget_range: '',
                timeline: '',
                deadline_date: '',
                priority: 'normal',
                local_preferred: false,
                experienced_only: false,
                portfolio_required: false,
                reviews_required: false,
                specific_artisan_id: null,
                communication_method: 'platform',
                terms_agreed: false
            },

            projectTypes: [
                { id: 'furniture', name: 'Furniture', icon: '🪑', description: 'Tables, chairs, cabinets, custom pieces' },
                { id: 'home_decor', name: 'Home Decor', icon: '🏠', description: 'Art, sculptures, decorative items' },
                { id: 'jewelry', name: 'Jewelry', icon: '💍', description: 'Custom rings, necklaces, accessories' },
                { id: 'clothing', name: 'Clothing', icon: '👕', description: 'Custom garments, alterations, repairs' },
                { id: 'pottery', name: 'Pottery', icon: '🏺', description: 'Vases, bowls, ceramic pieces' },
                { id: 'metalwork', name: 'Metalwork', icon: '🔨', description: 'Gates, tools, decorative metal items' },
                { id: 'woodwork', name: 'Woodworking', icon: '🪵', description: 'Carpentry, carving, restoration' },
                { id: 'leather', name: 'Leatherwork', icon: '👜', description: 'Bags, belts, wallets, custom items' },
                { id: 'other', name: 'Other', icon: '🎨', description: 'Tell us about your unique project' }
            ],

            budgetRanges: [
                { id: 'under_100', range: 'Under $100', description: 'Small repairs, simple items' },
                { id: '100_500', range: '$100 - $500', description: 'Custom pieces, medium projects' },
                { id: '500_1000', range: '$500 - $1,000', description: 'Quality furniture, detailed work' },
                { id: '1000_5000', range: '$1,000 - $5,000', description: 'Premium pieces, complex projects' },
                { id: '5000_plus', range: '$5,000+', description: 'Luxury items, large installations' }
            ],

            timelineOptions: [
                { id: 'asap', icon: '⚡', label: 'ASAP', description: 'Rush job, willing to pay premium' },
                { id: '1_week', icon: '📅', label: '1 Week', description: 'Very urgent timeline' },
                { id: '1_month', icon: '📆', label: '1 Month', description: 'Standard timeline' },
                { id: '3_months', icon: '🗓️', label: '3 Months', description: 'Flexible timeline' },
                { id: 'flexible', icon: '🕰️', label: 'Flexible', description: 'No rush, quality over speed' },
                { id: 'specific', icon: '📋', label: 'Specific Date', description: 'I have a specific deadline' }
            ],

            priorityLevels: [
                { id: 'low', label: 'Low Priority', description: 'Take your time', color: '#28a745' },
                { id: 'normal', label: 'Normal', description: 'Standard priority', color: '#ffc107' },
                { id: 'high', label: 'High Priority', description: 'Important project', color: '#fd7e14' },
                { id: 'urgent', label: 'Urgent', description: 'Time sensitive', color: '#dc3545' }
            ]
        }
    },
    computed: {
        canProceed() {
            switch (this.currentStep) {
                case 1:
                    return this.form.project_type && this.form.title && this.form.description && 
                           this.form.city && this.form.state && this.form.country;
                case 2:
                    return this.form.budget_range && this.form.timeline;
                case 3:
                    return this.form.communication_method;
                default:
                    return true;
            }
        },
        
        minDate() {
            const today = new Date();
            return today.toISOString().split('T')[0];
        }
    },
    mounted() {
        // Check if coming from portfolio item reference
        const query = this.$route.query;
        if (query.artisan_id) {
            this.loadSuggestedArtisan(query.artisan_id);
        }
        if (query.reference_title) {
            this.form.title = `Custom piece inspired by "${query.reference_title}"`;
        }
    },
    methods: {
        selectProjectType(type) {
            this.form.project_type = type.id;
        },

        nextStep() {
            if (this.canProceed && this.currentStep < 4) {
                this.currentStep++;
                this.scrollToTop();
            }
        },

        previousStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                this.scrollToTop();
            }
        },

        scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        handleFileUpload(event) {
            const files = Array.from(event.target.files);
            
            files.forEach(file => {
                if (this.uploadedImages.length >= 5) {
                    window.Swal.fire('Limit Reached', 'Maximum 5 images allowed', 'warning');
                    return;
                }
                
                if (file.size > 5 * 1024 * 1024) {
                    window.Swal.fire('File Too Large', `${file.name} is too large. Maximum 5MB per file.`, 'warning');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.uploadedImages.push({
                        file: file,
                        name: file.name,
                        preview: e.target.result
                    });
                };
                reader.readAsDataURL(file);
            });
        },

        removeImage(index) {
            this.uploadedImages.splice(index, 1);
        },

        async loadSuggestedArtisan(artisanId) {
            try {
                const response = await axios.get(`/api/public/artisans/${artisanId}`);
                this.suggestedArtisan = response.data.body.artisan;
            } catch (error) {
                console.error('Error loading suggested artisan:', error);
            }
        },

        async submitProject() {
            if (!this.form.terms_agreed) {
                window.Swal.fire('Terms Required', 'Please agree to the terms of service', 'warning');
                return;
            }

            this.submitting = true;
            try {
                // Prepare form data with images
                const formData = new FormData();
                Object.keys(this.form).forEach(key => {
                    formData.append(key, this.form[key]);
                });
                
                // Add uploaded images
                this.uploadedImages.forEach((img, index) => {
                    formData.append(`images[${index}]`, img.file);
                });

                const response = await axios.post('/api/projects/create', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                if (response.data.success) {
                    window.Swal.fire({
                        title: 'Project Submitted Successfully!',
                        html: `
                            <div style="text-align: left;">
                                <p>🎉 <strong>Great news!</strong> Your project request has been submitted.</p>
                                <hr>
                                <h4>What happens next?</h4>
                                <ol>
                                    <li>📧 You'll receive a confirmation email</li>
                                    <li>🔍 Qualified artisans will review your project</li>
                                    <li>📩 You'll start receiving proposals within 24-48 hours</li>
                                    <li>💬 Chat with artisans and compare offers</li>
                                    <li>🤝 Choose your favorite artisan and start your project!</li>
                                </ol>
                                <p><strong>Project ID:</strong> #${response.data.body.project.id}</p>
                            </div>
                        `,
                        width: '600px',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: 'View My Projects',
                        cancelButtonText: 'Start Another Project'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.$router.push('/projects');
                        } else {
                            this.resetForm();
                        }
                    });
                }
            } catch (error) {
                console.error('Error submitting project:', error);
                window.Swal.fire('Submission Failed', 'There was an error submitting your project. Please try again.', 'error');
            } finally {
                this.submitting = false;
            }
        },

        resetForm() {
            this.currentStep = 1;
            this.uploadedImages = [];
            this.form = {
                project_type: '',
                title: '',
                description: '',
                city: '',
                state: '',
                country: '',
                budget_range: '',
                timeline: '',
                deadline_date: '',
                priority: 'normal',
                local_preferred: false,
                experienced_only: false,
                portfolio_required: false,
                reviews_required: false,
                specific_artisan_id: null,
                communication_method: 'platform',
                terms_agreed: false
            };
        },

        // Helper methods for review step
        getProjectTypeName() {
            const type = this.projectTypes.find(t => t.id === this.form.project_type);
            return type ? type.name : '';
        },

        getBudgetRangeName() {
            const budget = this.budgetRanges.find(b => b.id === this.form.budget_range);
            return budget ? budget.range : '';
        },

        getTimelineName() {
            const timeline = this.timelineOptions.find(t => t.id === this.form.timeline);
            return timeline ? timeline.label : '';
        },

        getPriorityName() {
            const priority = this.priorityLevels.find(p => p.id === this.form.priority);
            return priority ? priority.label : '';
        },

        getCountryName() {
            const countries = {
                'US': 'United States', 'CA': 'Canada', 'UK': 'United Kingdom',
                'AU': 'Australia', 'DE': 'Germany', 'FR': 'France',
                'IT': 'Italy', 'ES': 'Spain'
            };
            return countries[this.form.country] || this.form.country;
        },

        getCommunicationMethodName() {
            const methods = {
                'platform': 'ArtisanTouch messaging platform',
                'email': 'Direct email communication',
                'phone': 'Phone calls preferred'
            };
            return methods[this.form.communication_method] || '';
        },

        getInitials(firstName, lastName) {
            return (firstName?.charAt(0) || '') + (lastName?.charAt(0) || '');
        },

        formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
    }
}
</script>

<style scoped>
.start-project {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.project-header {
    text-align: center;
    margin-bottom: 40px;
}

.project-header h2 {
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 10px;
}

.project-header p {
    color: #666;
    font-size: 1.1rem;
}

/* Progress Steps */
.progress-steps {
    display: flex;
    justify-content: center;
    margin-bottom: 40px;
    position: relative;
}

.progress-steps::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 25%;
    right: 25%;
    height: 2px;
    background: #e0e0e0;
    z-index: 1;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
}

.step-number {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #999;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.step.active .step-number {
    background: #ff9800;
    color: white;
}

.step.completed .step-number {
    background: #28a745;
    color: white;
}

.step-label {
    font-weight: 600;
    color: #666;
    text-align: center;
    font-size: 14px;
}

.step.active .step-label {
    color: #333;
}

/* Step Content */
.step-content {
    margin-bottom: 30px;
}

.step-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.step-card h3 {
    color: #333;
    font-size: 1.5rem;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Form Elements */
.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    font-size: 16px;
}

.form-input, .form-textarea, .form-select {
    width: 100%;
    padding: 12px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.form-input:focus, .form-textarea:focus, .form-select:focus {
    outline: none;
    border-color: #ff9800;
}

.form-textarea {
    resize: vertical;
}

.char-count {
    text-align: right;
    font-size: 12px;
    color: #999;
    margin-top: 5px;
}

/* Project Types */
.project-types {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.project-type-card {
    padding: 20px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.project-type-card:hover {
    border-color: #ff9800;
}

.project-type-card.selected {
    border-color: #ff9800;
    background: #fff8f0;
}

.type-icon {
    font-size: 2rem;
    margin-bottom: 10px;
}

.type-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.type-desc {
    font-size: 12px;
    color: #666;
}

/* Location Inputs */
.location-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 15px;
}

.form-note {
    margin-top: 10px;
    font-size: 13px;
    color: #666;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Budget Options */
.budget-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.budget-card {
    padding: 20px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.budget-card:hover {
    border-color: #28a745;
}

.budget-card.selected {
    border-color: #28a745;
    background: #f8fff8;
}

.budget-amount {
    font-weight: 600;
    color: #28a745;
    font-size: 18px;
    margin-bottom: 5px;
}

.budget-desc {
    font-size: 13px;
    color: #666;
}

/* Timeline Options */
.timeline-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.timeline-card {
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.timeline-card:hover {
    border-color: #007bff;
}

.timeline-card.selected {
    border-color: #007bff;
    background: #f8fdff;
}

.timeline-icon {
    font-size: 1.5rem;
    margin-bottom: 8px;
}

.timeline-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.timeline-desc {
    font-size: 11px;
    color: #666;
}

/* Priority Options */
.priority-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.priority-card {
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}

.priority-card:hover {
    border-color: #ff9800;
}

.priority-card.selected {
    border-color: #ff9800;
    background: #fff8f0;
}

.priority-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.priority-label {
    font-weight: 600;
    color: #333;
    flex: 1;
}

.priority-desc {
    font-size: 12px;
    color: #666;
}

/* Image Upload */
.image-upload-area {
    margin-top: 15px;
}

.file-input {
    display: none;
}

.upload-zone {
    border: 2px dashed #e0e0e0;
    border-radius: 12px;
    padding: 40px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.upload-zone:hover {
    border-color: #ff9800;
    background: #fff8f0;
}

.upload-zone i {
    font-size: 2rem;
    color: #ff9800;
    margin-bottom: 10px;
}

.uploaded-images {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 15px;
}

.image-preview {
    position: relative;
    width: 100px;
    height: 100px;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

.remove-btn {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    cursor: pointer;
    font-size: 10px;
}

/* Checkboxes and Radios */
.preference-options, .communication-options {
    margin-top: 15px;
}

.checkbox-option, .radio-option {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    cursor: pointer;
}

.checkbox-option.large {
    font-size: 16px;
    font-weight: 600;
}

.checkbox-option input, .radio-option input {
    margin-right: 10px;
}

/* Artisan Suggestion */
.artisan-suggestion {
    margin-top: 15px;
}

.artisan-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    background: white;
}

.artisan-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #ff9800, #f57c00);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 18px;
}

.artisan-details {
    flex: 1;
}

.artisan-details h4 {
    margin: 0 0 5px 0;
    color: #333;
}

.artisan-details p {
    margin: 0 0 10px 0;
    color: #666;
    font-size: 14px;
}

.artisan-stats {
    display: flex;
    gap: 15px;
    font-size: 12px;
    color: #999;
}

.artisan-stats i {
    color: #ff9800;
}

.select-artisan-btn {
    padding: 10px 20px;
    border: 2px solid #ff9800;
    background: white;
    color: #ff9800;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.select-artisan-btn.active {
    background: #ff9800;
    color: white;
}

/* Review Sections */
.review-sections {
    margin-bottom: 30px;
}

.review-section {
    margin-bottom: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
}

.review-section h4 {
    color: #333;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.review-item {
    margin-bottom: 10px;
}

.review-item strong {
    color: #333;
    display: inline-block;
    min-width: 120px;
}

.preference-list {
    margin-top: 10px;
}

.preference-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.text-success {
    color: #28a745;
}

/* Terms Section */
.terms-section {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
    margin-bottom: 30px;
}

/* Navigation Buttons */
.navigation-buttons {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: #ff9800;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #f57c00;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover:not(:disabled) {
    background: #218838;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Responsive */
@media (max-width: 768px) {
    .progress-steps {
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .project-types {
        grid-template-columns: 1fr;
    }
    
    .location-inputs {
        grid-template-columns: 1fr;
    }
    
    .budget-options, .timeline-options, .priority-options {
        grid-template-columns: 1fr;
    }
    
    .navigation-buttons {
        flex-direction: column;
    }
    
    .artisan-card {
        flex-direction: column;
        text-align: center;
    }
}
</style>