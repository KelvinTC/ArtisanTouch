<script>
    export default {
        name: "user-view",
        data() {
            return {
                model: {
                    roles : []
                },
                loading: true
            };
        },
        methods : {
            action(action)
            {
                window.action(action , 'User' , `${window.location.origin}/users/${this.$route.params.id}/${action}`).then((response) => {
                    this.model = response.data.body.model;
                });
            },
            init()
            {
                this.loading = true;
                window.axios.get(`${window.location.origin}/users/${this.$route.params.id}/view`).then((response) => {
                    this.model = response.data.body.model;
                }).finally(() => {
                    this.loading = false;
                });
            }
        },
        mounted() {
            this.init();
        }
    }
</script>
<template>
    <div :class="['dimmer' , loading ? 'active' : '']">
        <div class="loader"></div>
        <div class="dimmer-content">
            <div class="user-view-container">
                <div class="user-info-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">
                            <i class="fas fa-user-circle me-2 text-primary"></i>
                            {{ model.name }} {{ model.last_name }}
                        </h4>
                        <div class="user-actions">
                            <button @click="action('reset')" type="button" class="btn btn-outline-warning btn-sm me-2">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                            <button v-if="!model.status" @click="action('activate')" type="button" class="btn btn-outline-success btn-sm me-2">
                                <i class="fas fa-toggle-on me-1"></i> Activate
                            </button>
                            <button v-if="model.status" @click="action('deactivate')" type="button" class="btn btn-outline-danger btn-sm me-2">
                                <i class="fas fa-toggle-off me-1"></i> Deactivate
                            </button>
                            <button @click="init" type="button" class="btn btn-secondary btn-sm">
                                <i class="fas fa-sync-alt me-1"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>
                <div class="user-info-grid">
                    <div class="user-info-card">
                        <div class="info-section">
                            <h6 class="section-title">
                                <i class="fas fa-user me-2"></i>Personal Information
                            </h6>
                            <div class="info-items">
                                <div class="info-item">
                                    <label>Full Name:</label>
                                    <span>{{ model.name }} {{ model.last_name }}</span>
                                </div>
                                <div class="info-item">
                                    <label>Email Address:</label>
                                    <span>{{ model.email }}</span>
                                </div>
                                <div class="info-item">
                                    <label>Phone Number:</label>
                                    <span>{{ model.phone || 'Not provided' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="info-section">
                            <h6 class="section-title">
                                <i class="fas fa-cog me-2"></i>Account Settings
                            </h6>
                            <div class="info-items">
                                <div class="info-item">
                                    <label>Two Factor Authentication:</label>
                                    <span :class="['badge', model.two_factor === 'enabled' ? 'badge-success' : 'badge-secondary']">
                                        {{ model.two_factor || 'Disabled' }}
                                    </span>
                                </div>
                                <div class="info-item">
                                    <label>Account Status:</label>
                                    <span :class="['badge', model.status ? 'badge-success' : 'badge-danger']">
                                        {{ model.status ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <div class="info-item" v-if="model.roles && model.roles.length">
                                    <label>Roles:</label>
                                    <div>
                                        <span class="badge badge-info me-1" v-for="role in model.roles" :key="role.id">
                                            {{ role.name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="info-section">
                            <h6 class="section-title">
                                <i class="fas fa-clock me-2"></i>Timestamps
                            </h6>
                            <div class="info-items">
                                <div class="info-item">
                                    <label>Created:</label>
                                    <span>{{ $filters.date_limit(model.created_at) }}</span>
                                </div>
                                <div class="info-item">
                                    <label>Last Updated:</label>
                                    <span>{{ $filters.date_limit(model.updated_at) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
