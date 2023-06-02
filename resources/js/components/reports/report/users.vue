<template>
    <report-index :url="`/reports/${$route.params.id}/data`" :report="`/reports/${$route.params.id}/generate`"
                  prefix="data" name="Users" other="statistics">
        <template #statistics="{ statistics }">
            <div class="col-lg-12">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="chart-content-bg">
                            <div class="row text-center align-items-center">
                                <div class="col-md-4"><p class="text-muted mb-0 mt-3">Total Count</p>
                                    <h2 class="font-weight-normal mb-3 text-primary"><span>{{ statistics.total }}</span></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <template #filters="{filters}">
            <div class="d-flex form-group flex-fill">

                <div class="me-3">
                    <select v-model="filters['group']" class="form-select form-select-sm">
                        <option :value="undefined">Group By</option>
                        <option value="month">Month</option>
                        <option value="week">Week</option>
                        <option value="days">Days</option>
                    </select>
                </div>

                <div class="me-3 d-flex align-items-center flex-fill">
                    <span class="mr-2 text-right filter-label">Created Start</span>
                    <input type="date" v-model="filters['startDate']" class="form-control form-control-sm" placeholder="ID">
                </div>

                <div class="me-3 d-flex align-items-center flex-fill">
                    <span class="mr-2 text-right filter-label">Created End</span>
                    <input type="date" v-model="filters['endDate']" class="form-control form-control-sm" placeholder="ID">
                </div>

            </div>
        </template>
        <template #sort>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>
            <th class="text-center"></th>
            <th>Name</th>
            <th>Last Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-center"></th>
        </template>
        <template #table-row="{ row , data }">
            <td>
                <span class="text-primary">#{{ row.id }}</span>
            </td>
            <td>
                <div v-if="row.logo">
                    <img :src="data.row.logo.small" style="width:60px;" alt="" class="img-thumbnail">
                </div>
                <div v-else class="avatar-sm">
                    <span class="avatar-title bg-light text-dark font-15 rounded-circle">
                        <strong>{{ row.avatar_name }}</strong>
                    </span>
                </div>
            </td>
            <td>
                {{ row.name }}
            </td>
            <td>
                {{ row.last_name }}
            </td>
            <td>
                {{ row.phone }}
            </td>
            <td>
                {{ row.email }}
            </td>
            <td>
                <i :class="['mdi mdi-square' , row.status ? 'text-success' : 'text-danger']"></i>
            </td>
            <td>
                Created : <strong>{{ $filters.date_limit(row.created_at) }}</strong> <br>
                Updated : <strong>{{ $filters.date_limit(row.updated_at) }}</strong> <br>
            </td>
            <td>
                <router-link :to="`/users/${row.id}/view`" class="action-icon text-primary">
                    <i class="mdi mdi-eye mdi-24px"/>
                </router-link>
            </td>
        </template>
    </report-index>
</template>

<script>
    import ReportIndex from "../../core/report-index.vue";

    export default {
        name: "customers",
        components: {
            ReportIndex,
        }
    }
</script>

<style scoped>

</style>