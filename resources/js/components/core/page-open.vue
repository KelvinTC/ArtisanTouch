<template>
    <div class="admin-page-container">
        <div class="card modern-card">
            <div class="user-detail-layout">
                <!-- Navigation Sidebar -->
                <div class="user-nav-sidebar">
                    <div class="nav-section">
                        <div class="nav-header">
                            <i class="fas fa-plus-circle me-2"></i>Actions
                        </div>
                        <div class="nav-links">
                            <slot name="create"/>
                        </div>
                    </div>
                    <div class="nav-section" v-if="$route.params.id !== 'open'">
                        <div class="nav-header">
                            <i class="fas fa-user me-2"></i>User Details
                        </div>
                        <div class="nav-links">
                            <slot name="links"/>
                        </div>
                    </div>
                </div>
                
                <!-- Main Content Area -->
                <div class="user-main-content">
                    <router-view v-slot="{ Component, route }">
                        <transition name="slide-in-left">
                            <component :is="Component" :key="route.path" />
                        </transition>
                    </router-view>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "page-open",
    }
</script>

