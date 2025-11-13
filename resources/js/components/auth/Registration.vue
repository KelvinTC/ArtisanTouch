<template>
    <div class="authentication-form card slide-in">
        <div class="card-header text-center">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="/" class="text-decoration-none text-muted">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
                <div></div>
            </div>
            <h4 class="gradient-text fw-bold mb-3">🚀 Join ArtisanTouch</h4>
            <p class="mb-0 opacity-90">Connect with skilled artisans or showcase your craft</p>
        </div>
        
        <div class="card-body">
            <div v-if="message" class="alert alert-success text-center mb-4 slide-in">
                {{ message }}
            </div>

            <form @submit.prevent="submit" class="auth-form">
                <div class="form-group mb-4">
                    <label for="name" class="form-label">Full Name</label>
                <input 
                    id="name"
                    type="text" 
                    v-model="form.name" 
                    :class="['form-control', form.errors.get('name') ? 'is-invalid' : '']" 
                    placeholder="Enter your full name" 
                    autocomplete="name"
                >
                <div v-if="form.errors.get('name')" class="invalid-feedback">
                    {{ form.errors.get('name') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        id="email"
                        type="email" 
                        v-model="form.email" 
                        :class="['form-control', form.errors.get('email') ? 'is-invalid' : '']" 
                        placeholder="Enter your email address" 
                        autocomplete="email"
                    >
                    <div v-if="form.errors.get('email')" class="invalid-feedback">
                        {{ form.errors.get('email') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input 
                        id="password"
                        type="password" 
                        v-model="form.password" 
                        :class="['form-control', form.errors.get('password') ? 'is-invalid' : '']" 
                        placeholder="Enter a strong password" 
                        autocomplete="new-password"
                    >
                    <div v-if="form.errors.get('password')" class="invalid-feedback">
                        {{ form.errors.get('password') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input 
                        id="password_confirmation"
                        type="password" 
                        v-model="form.password_confirmation" 
                        :class="['form-control', form.errors.get('password_confirmation') ? 'is-invalid' : '']" 
                        placeholder="Confirm your password" 
                        autocomplete="new-password"
                    >
                    <div v-if="form.errors.get('password_confirmation')" class="invalid-feedback">
                        {{ form.errors.get('password_confirmation') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="role" class="form-label">Account Type</label>
                    <select 
                        id="role"
                        v-model="form.role" 
                        :class="['form-control', form.errors.get('role') ? 'is-invalid' : '']"
                    >
                        <option disabled value="">-- Choose your account type --</option>
                        <option value="artisan">🔨 Artisan (I provide services)</option>
                        <option value="client">👤 Client (I need services)</option>
                    </select>
                    <div v-if="form.errors.get('role')" class="invalid-feedback">
                        {{ form.errors.get('role') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <button 
                        :class="['btn btn-primary w-100', form.loading ? 'btn-loading' : '']" 
                        type="submit"
                        :disabled="form.loading"
                    >
                        <span v-if="!form.loading">
                            <i class="fas fa-user-plus me-2"></i>Create Your Account
                        </span>
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-muted mb-3">Already have an account?</p>
                    <a href="/login" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </a>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import Form from '../../core/form'

export default {
    name: "Register",
    data() {
        return {
            message: '',
            form: new Form({
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
                role: '',
            })
        }
    },
    methods: {
        submit() {
            this.message = '';
            this.form.submit('/register').then((response) => {
                this.message = response.data.message || 'Registered successfully!';
                setTimeout(() => {
                    window.location = `${window.location.origin}/login`;
                }, 2000);
            }).catch((error) => {
                console.error('Registration error:', error);
            });
        }
    }
}
</script>

<style scoped>
.authentication-form {
    max-width: 450px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    .authentication-form {
        max-width: 100%;
        margin: 0;
    }
    
    .card-header h4 {
        font-size: 1.3rem;
    }
    
    .card-header p {
        font-size: 0.9rem;
    }
    
    .form-control {
        font-size: 16px; /* Prevents zoom on iOS */
    }
    
    .btn {
        padding: 12px 20px;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .authentication-form {
        padding: 0 10px;
    }
    
    .card-header {
        padding: 15px;
    }
    
    .card-body {
        padding: 20px 15px;
    }
    
    .form-group {
        margin-bottom: 1rem !important;
    }
}

.alert-success {
    background: var(--accent-green);
    color: var(--text-white);
    border: none;
    border-radius: var(--radius-md);
}
</style>
