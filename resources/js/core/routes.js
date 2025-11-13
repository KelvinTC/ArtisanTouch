import { createRouter , createWebHashHistory } from "vue-router";

/************************************************************
 * Dashboard
 */

import dashboard from '../components/dashboard/index.vue';

// Artisan Components
import PortfolioManager from '../components/artisan/PortfolioManager.vue';
import OrderManager from '../components/artisan/OrderManager.vue';
import MessagingSystem from '../components/artisan/MessagingSystem.vue';
import AnalyticsDashboard from '../components/artisan/AnalyticsDashboard.vue';
import ArtisanDiscovery from '../components/artisan/ArtisanDiscovery.vue';

// Client Components
import BrowsePortfolio from '../components/client/BrowsePortfolio.vue';
import StartProject from '../components/client/StartProject.vue';

// Public Components
import ArtisanLanding from '../components/public/ArtisanLanding.vue';

// Route guard to check user role
function requireRole(allowedRoles) {
    return (to, from, next) => {
        if (!window.user) {
            // User not authenticated, redirect to login
            window.location.href = '/login';
            return;
        }

        const userRole = window.user.role;
        
        if (allowedRoles.includes(userRole)) {
            next(); // User has required role, allow access
        } else {
            // User doesn't have required role, redirect to appropriate dashboard
            switch (userRole) {
                case 'admin':
                    next('/');
                    break;
                case 'artisan':
                    next('/');
                    break;
                case 'client':
                    next('/');
                    break;
                default:
                    window.location.href = '/login';
            }
        }
    };
}

let routes = [

    {
        path : '/',
        component: ArtisanLanding,
        meta: { requiresAuth: false }
    },

    {
        path : '/dashboard',
        component: dashboard,
        meta: { requiresAuth: true }
    },

    // Artisan Routes
    {
        path: '/portfolio',
        component: PortfolioManager,
        beforeEnter: requireRole(['artisan']),
        meta: { requiresRole: ['artisan'] }
    },
    {
        path: '/orders',
        component: OrderManager,
        beforeEnter: requireRole(['artisan']),
        meta: { requiresRole: ['artisan'] }
    },
    {
        path: '/messages',
        component: MessagingSystem,
        beforeEnter: requireRole(['artisan', 'client']),
        meta: { requiresRole: ['artisan', 'client'] }
    },
    {
        path: '/artisan/analytics',
        component: AnalyticsDashboard,
        beforeEnter: requireRole(['artisan']),
        meta: { requiresRole: ['artisan'] }
    },
    {
        path: '/discover',
        component: ArtisanDiscovery,
        // No auth required - public discovery page
        meta: { requiresAuth: false }
    },
    {
        path: '/landing',
        component: ArtisanLanding,
        // Public landing page - no auth required
        meta: { requiresAuth: false }
    },

    // Client Routes
    {
        path: '/browse-portfolio',
        component: BrowsePortfolio,
        beforeEnter: requireRole(['client']),
        meta: { requiresRole: ['client'] }
    },
    {
        path: '/projects/create',
        component: StartProject,
        beforeEnter: requireRole(['client']),
        meta: { requiresRole: ['client'] }
    },

];

/*************************************************************
 * Users
 *
 */

import UsersIndex from '../components/users/index.vue';
import UsersOpen from '../components/users/open.vue';
import UsersCreate from '../components/users/create.vue';
import UsersView from '../components/users/view.vue';
import UsersEdit from '../components/users/edit.vue';
import UsersDocuments from '../components/users/documents.vue';
import UsersGallery from '../components/users/gallery.vue';
import UsersTimeline from '../components/users/timeline.vue';
import UsersActivity from '../components/users/activity.vue';


routes = routes.concat([

    {
        path : '/users',
        component: UsersIndex,
        beforeEnter: requireRole(['admin']),
        meta: { requiresRole: ['admin'] }
    },

    {
        path: '/users/:id/create',
        component: UsersOpen,
        beforeEnter: requireRole(['admin']),
        meta: { requiresRole: ['admin'] },
        children: [

            {
                path: '/users/:id/create',
                component: UsersCreate
            },

            {
                path: '/users/:id/view',
                component: UsersView,
            },
            {
                path: '/users/:id/edit',
                component: UsersEdit,
            },
            {
                path: '/users/:id/documents',
                component: UsersDocuments,
            },
            {
                path: '/users/:id/gallery',
                component: UsersGallery,
            },
            {
                path: '/users/:id/timeline',
                component: UsersTimeline,
            },
            {
                path: '/users/:id/activity',
                component: UsersActivity,
            },
        ]
    },

]);

/*************************************************************
 * System
 *
 */

import SystemIndex from '../components/system/index.vue';
import SystemOpen from '../components/system/open.vue';
import SystemCreate from '../components/system/create.vue';
import SystemView from '../components/system/view.vue';
import SystemEdit from '../components/system/edit.vue';
import SystemTimeline from '../components/system/timeline.vue';

routes = routes.concat([


    {
        path : '/system',
        component: SystemIndex,
        beforeEnter: requireRole(['admin']),
        meta: { requiresRole: ['admin'] }
    },

    {
        path: '/system/:id/create',
        component: SystemOpen,
        beforeEnter: requireRole(['admin']),
        meta: { requiresRole: ['admin'] },
        children: [

            {
                path: '/system/:id/create',
                component: SystemCreate
            },

            {
                path: '/system/:id/view',
                component: SystemView,
            },
            {
                path: '/system/:id/edit',
                component: SystemEdit,
            },
            {
                path: '/system/:id/timeline',
                component: SystemTimeline,
            },
        ]
    },

]);

/*************************************************************
 * Timeline
 *
 */

import TimelineIndex from '../components/timeline/index.vue';

routes = routes.concat([

    {
        path : '/timeline',
        component: TimelineIndex,
    },

]);

/*************************************************************
 * Profile
 *
 */

import Profile from "../components/profile/open.vue";
import ProfileView from "../components/profile/view.vue";
import ProfileEdit from "../components/profile/edit.vue";
import ProfilePassword from "../components/profile/password.vue";
import ProfileActivity from "../components/profile/activity.vue";



routes = routes.concat([

    {
        path : '/profile',
        component: Profile,
        children : [
            {
                path : '/profile',
                component : ProfileView
            },
            {
                path : '/profile/edit',
                component : ProfileEdit
            },
            {
                path : '/profile/password',
                component : ProfilePassword
            },
            {
                path : '/profile/activity',
                component : ProfileActivity
            },
        ]
    },

]);

/*************************************************************
 * Reports
 *
 */

import ReportsIndex from '../components/reports/index.vue';
import ReportsView from '../components/reports/view.vue';
import ReportsQueue from '../components/reports/queue.vue';

routes = routes.concat([

    {
        path : '/reports',
        component: ReportsIndex,
    },
    {
        path : '/reports/:id/view',
        component: ReportsView,
    },
    {
        path : '/queue',
        component: ReportsQueue,
    },

]);


const router = createRouter({
    history: createWebHashHistory(),
    routes: routes
});

// Global router guard
router.beforeEach((to, from, next) => {
    // Check if route requires authentication
    if (to.meta.requiresAuth || to.meta.requiresRole) {
        if (!window.user) {
            // User not authenticated
            window.location.href = '/login';
            return;
        }

        // Check specific role requirements
        if (to.meta.requiresRole) {
            const userRole = window.user.role;
            if (!to.meta.requiresRole.includes(userRole)) {
                // User doesn't have required role, redirect to dashboard
                next('/dashboard');
                return;
            }
        }
    }

    // Redirect authenticated users from landing page to dashboard
    if (to.path === '/' && window.user && window.user.role) {
        next('/dashboard');
        return;
    }

    next(); // Continue to route
});

export default router;
