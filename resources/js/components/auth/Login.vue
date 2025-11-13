<template>
    <div class="authentication-form card slide-in">
        <div class="card-header text-center">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="/" class="text-decoration-none text-muted">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
                <div></div>
            </div>
            <h4 class="gradient-text fw-bold mb-3">✨ Welcome Back</h4>
            <p class="mb-0 opacity-90">Enter your credentials to access your dashboard</p>
        </div>
        
        <div class="card-body">
            <div v-if="message" class="alert alert-primary text-center mb-4 slide-in">
                {{ message }}
            </div>

            <form @submit.prevent="submit" class="auth-form">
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
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="password" class="form-label mb-0">Password</label>
                        <a v-if="!otpSent" href="/password/reset" class="gradient-text text-decoration-none fw-semibold">
                            Forgot password?
                        </a>
                    </div>
                    <input 
                        id="password"
                        type="password" 
                        v-model="form.password" 
                        :class="['form-control', form.errors.get('password') ? 'is-invalid' : '']"
                        placeholder="Enter your password" 
                        autocomplete="current-password"
                    >
                    <div v-if="form.errors.get('password')" class="invalid-feedback">
                        {{ form.errors.get('password') }}
                    </div>
                </div>

                <div v-if="otpSent" class="form-group mb-4">
                    <label for="otp" class="form-label">One-Time Password (OTP)</label>
                    <input 
                        id="otp"
                        type="text" 
                        v-model="form.otp" 
                        :class="['form-control', form.errors.get('otp') ? 'is-invalid' : '']" 
                        placeholder="Enter 6-digit OTP" 
                        autocomplete="one-time-code"
                        maxlength="6"
                    >
                    <div v-if="form.errors.get('otp')" class="invalid-feedback">
                        {{ form.errors.get('otp') }}
                    </div>
                </div>

                <div class="form-group mb-4">
                    <button 
                        v-if="!otpSent"
                        :class="['btn btn-primary w-100', form.loading || loading ? 'btn-loading' : '']" 
                        type="submit"
                        :disabled="form.loading || loading"
                    >
                        <span v-if="!(form.loading || loading)">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In to Dashboard
                        </span>
                    </button>
                    
                    <button 
                        v-if="otpSent"
                        @click.prevent="authenticate" 
                        :class="['btn btn-primary w-100', form.loading || loading ? 'btn-loading' : '']" 
                        type="submit"
                        :disabled="form.loading || loading"
                    >
                        <span v-if="!(form.loading || loading)">
                            <i class="fas fa-shield-alt me-2"></i>Verify & Sign In
                        </span>
                    </button>
                </div>

                <div v-if="otpSent" class="text-center mb-4">
                    <a @click.prevent="otp" href="#" class="gradient-text text-decoration-none fw-semibold">
                        <i class="fas fa-sync-alt me-1"></i>Get new OTP
                    </a>
                </div>

                <div class="text-center">
                    <p class="text-muted mb-3">Don't have an account?</p>
                    <a href="/register" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </a>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import Form from "../../core/form";

export default {
    name: "Login",
    data(){
        return {

            loading : false,
            otpSent : false,
            message : '',

            form : new Form({
                email : '',
                password  :'',
                otp : ''
            })
        };
    },

    methods : {

        submit()
        {
            if (this.otpSent)
            {
                this.authenticate();
                return;
            }
            
            this.message = "";

            if (this.form.email === '')
            {
                this.message = 'Please enter your email address';
                return;
            }

            if (this.form.password === '')
            {
                this.message = 'Please enter your password';
                return;
            }

            // Force OTP flow which handles 2FA disabled users correctly
            this.otp();
        },

        otp()
        {
            this.message = "";

            this.form.submit('/otp').then((response) => {
                this.message = response.data.message;
                
                // Check if user logged in directly (no 2FA required)
                if (response.data.body.login)
                {
                    this.proceed(response.data.body.role);
                    return;
                }

                // Check if OTP is required
                if (response.data.body.requires_otp)
                {
                    this.otpSent = true;
                    return;
                }

                // If neither login nor requires_otp, something went wrong
                this.otpSent = false;

            });
        },

        authenticate()
        {
            this.message = "";
            this.form.submit('/login').then((response) => {
                this.message = response.data.message;
                this.proceed(response.data.body.role);
            });
        },

        proceed(userRole = null)
        {
            this.loading = true;
            
            console.log('Login successful, user role:', userRole);
            console.log('Redirecting to dashboard...');
            
            // Small delay to ensure session is fully established
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 100);
        },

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

.alert-primary {
    background: var(--primary-gradient);
    color: var(--text-white);
    border: none;
    border-radius: var(--radius-md);
}
</style>
