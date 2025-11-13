<script>
    import PageIndex from "../core/page-index.vue";
    import Can from "../core/can.vue";
    export default {
        components: {Can, PageIndex},
        methods: {
            async activateUser(userId) {
                if (confirm('Are you sure you want to activate this user?')) {
                    try {
                        await axios.get(`/users/${userId}/activate`);
                        this.$refs.pageIndex?.data.fetch();
                        if (window.Swal) {
                            window.Swal.fire('Success!', 'User activated successfully', 'success');
                        }
                    } catch (error) {
                        console.error('Failed to activate user:', error);
                        if (window.Swal) {
                            window.Swal.fire('Error!', 'Failed to activate user', 'error');
                        }
                    }
                }
            },
            async deactivateUser(userId) {
                if (confirm('Are you sure you want to deactivate this user?')) {
                    try {
                        await axios.get(`/users/${userId}/deactivate`);
                        this.$refs.pageIndex?.data.fetch();
                        if (window.Swal) {
                            window.Swal.fire('Success!', 'User deactivated successfully', 'success');
                        }
                    } catch (error) {
                        console.error('Failed to deactivate user:', error);
                        if (window.Swal) {
                            window.Swal.fire('Error!', 'Failed to deactivate user', 'error');
                        }
                    }
                }
            }
        }
    }
</script>
<template>
    <page-index url="/users" prefix="list" name="Users">
        <template #actions>
            <router-link to="/users/open/create" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>New User
            </router-link>
        </template>
        <template #filters="{ filters , data }">
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <label class="form-label">Status Filter</label>
                    <select v-model="filters['status']" class="form-select">
                        <option :value="undefined">All Users</option>
                        <option :value="1">Active Users</option>
                        <option :value="false">Inactive Users</option>
                    </select>
                </div>
            </div>
        </template>
        <template #sort-fields>
            <option value="name">Name</option>
            <option value="email">Email</option>
            <option value="role">Role</option>
            <option value="status">Status</option>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>
            <th class="text-center"></th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Created</th>
            <th class="text-center"></th>
        </template>
        <template #table-row="{ row , data }">
            <td>
                <span class="text-primary">#{{ row.id }}</span>
            </td>
            <td>
                <div v-if="row.logo">
                    <img :src="data.row.logo.small" style="width:50px;" alt="" class="img-thumbnail">
                </div>
                <div v-else class="avatar-sm">
                    <span class="avatar-title">
                        <strong>{{ row.avatar_name }}</strong>
                    </span>
                </div>
            </td>
            <td>
                <strong>{{ row.name }} {{ row.last_name }}</strong><br>
                <small class="text-muted">{{ row.role }}</small>
            </td>
            <td>
                {{ row.email }}
            </td>
            <td>
                {{ row.phone }}
            </td>
            <td>
                <span :class="['badge', row.status ? 'badge-success' : 'badge-danger']">
                    {{ row.status ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.created_at) }}</strong>
            </td>
            <td class="text-center">
                <div class="action-buttons-group">
                    <router-link :to="`/users/${row.id}/view`" class="action-icon" title="View User">
                        <i class="fas fa-eye"></i>
                    </router-link>
                    <router-link :to="`/users/${row.id}/edit`" class="action-icon" title="Edit User">
                        <i class="fas fa-edit"></i>
                    </router-link>
                    <a v-if="row.status" href="#" @click.prevent="deactivateUser(row.id)" class="action-icon text-warning" title="Deactivate User">
                        <i class="fas fa-user-slash"></i>
                    </a>
                    <a v-else href="#" @click.prevent="activateUser(row.id)" class="action-icon text-success" title="Activate User">
                        <i class="fas fa-user-check"></i>
                    </a>
                </div>
            </td>
        </template>
    </page-index>
</template>
