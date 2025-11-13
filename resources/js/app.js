import './core/bootstrap';
import './core/alerts';
import './core/helpers';
import '../css/app.css';
import '../css/theme.css';

import { createApp } from 'vue';
import router from './core/routes';

// Instantiate Application

const app = createApp({

    data : function(){
        return {
            html : document.getElementsByTagName('html')[0],
        }
    },

    methods : {
        logout : function ()
        {
            const logoutForm = document.getElementById('logout-form');
            if (logoutForm) {
                logoutForm.submit();
            } else {
                // Fallback: redirect to logout URL directly
                window.location.href = '/logout';
            }
        },

        goHome : function(event)
        {
            if (event) {
                event.preventDefault();
            }
            
            // Smart home navigation based on user state and current location
            if (window.user && window.user.role) {
                // User is authenticated
                const currentPath = this.$route ? this.$route.path : window.location.pathname;
                
                if (currentPath === '/dashboard') {
                    // Already on dashboard, go to landing page to see the public site
                    this.$router.push('/').catch(() => {
                        window.location.href = '/';
                    });
                } else {
                    // Not on dashboard, go to dashboard
                    this.$router.push('/dashboard').catch(() => {
                        window.location.href = '/dashboard';
                    });
                }
            } else {
                // User not authenticated, go to landing page
                this.$router.push('/').catch(() => {
                    window.location.href = '/';
                });
            }
        },

        openSideMenu : function ()
        {
            this.html.classList.add('sidebar-enable');
            if (this.html.getAttribute('data-sidenav-size') === "full")
            {
                this.showBackdrop();
            }
        },

        closeSideMenu : function () {
            this.html.classList.remove('sidebar-enable');
            this.hideBackdrop();
        },

        showBackdrop() {
            const backdrop = document.createElement('div');
            backdrop.id = 'custom-backdrop';
            // noinspection JSValidateTypes
            backdrop.classList = 'offcanvas-backdrop fade show';
            document.body.appendChild(backdrop);
            document.body.style.overflow = "hidden";
            if (window.innerWidth > 767) {
                document.body.style.paddingRight = "15px";
            }
            const self = this;
            backdrop.addEventListener('click', function () {
                self.html.classList.remove('sidebar-enable');
                self.hideBackdrop();
            })
        },

        hideBackdrop() {
            let backdrop = document.getElementById('custom-backdrop');
            if (backdrop) {
                document.body.removeChild(backdrop);
                document.body.style.overflow = null;
                document.body.style.paddingRight = null;
            }
        }
    }
});

// Load Router

app.use(router);

// Load Global Components

// Auth Components
import Login from './components/auth/Login.vue';
app.component('login-form', Login);

import Registration from './components/auth/Registration.vue';
app.component('registration-form', Registration);

import Reset from './components/auth/Reset.vue';
app.component('reset-form', Reset);

import Change from './components/auth/ChangePassword.vue';
app.component('change-password-form', Change);

// Filters

app.config.globalProperties.$filters = {

    string_limit : function (value , limit = 20   , preceding = '...' ) {

        if (value)
        {
            return value.length > limit ? value.substr(0, limit) + preceding : value;
        }

        return "";
    },

    date_limit : function (value) {

        if (value)
        {
            return value.length >= 10 ? value.substr(0, 10 ) : value;
        }

        return "";
    }
};


// Mount Application
app.mount('#app');

// Redirect authenticated users from root to dashboard
if (window.location.pathname === '/' && window.user && window.user.role) {
    console.log('Authenticated user on root path, redirecting to dashboard');
    setTimeout(() => {
        window.location.href = '/dashboard';
    }, 100);
}
