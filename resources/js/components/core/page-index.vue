<script>
    import Data from "../../core/Data"
    export default {
        name: "page-index",
        props : ['url', 'prefix' , 'name'],
        data()
        {
            return {
                data :  new Data({
                    url : this.url,
                    prefix : this.prefix
                })
            };
        },
        mounted() {
            this.data.fetch()
        }
    }
</script>

<template>
    <div class="admin-page-container">
        <!-- Search & Filters Card -->
        <div class="card modern-card mb-4">
            <div class="card-header admin-bg text-white">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i>Search & Filters</h5>
            </div>
            <div class="card-body">
                <!-- Filters Row -->
                <div class="row mb-3" v-if="$slots.filters">
                    <div class="col-12">
                        <slot :filters="data.filters" :data="data" name="filters"></slot>
                    </div>
                </div>
                
                <!-- Search & Actions Row -->
                <div class="row g-3 align-items-end">
                    <div class="col-lg-6">
                        <label class="form-label">Search Records</label>
                        <input type="search" v-model="data.filters.search" class="form-control" placeholder="Search records..." @keyup.enter="data.fetch()">
                    </div>
                    <div class="col-lg-6">
                        <div class="admin-action-buttons justify-content-lg-end">
                            <button @click="data.fetch()" class="btn btn-primary" type="button">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                            <button @click="data.fetch()" class="btn btn-secondary" :disabled="data.loading">
                                <i :class="['fas', data.loading ? 'fa-spinner fa-spin' : 'fa-sync-alt', 'me-2']"></i>
                                {{ data.loading ? 'Loading...' : 'Refresh' }}
                            </button>
                            <slot name="actions"></slot>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="card modern-card">
            <div class="card-header admin-bg text-white">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2"></i>{{ name }}
                        </h5>
                    </div>
                    <div class="col-sm-6">
                        <div class="admin-controls-wrapper">
                            <div class="admin-control-group">
                                <label class="admin-control-label">Show:</label>
                                <select @change="data.fetch()" v-model="data.filters.size" class="admin-header-select">
                                    <option value="10">10</option>
                                    <option value="15">15</option>
                                    <option value="25">25</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="admin-control-group">
                                <label class="admin-control-label">Sort:</label>
                                <select @change="data.fetch()" v-model="data.sort.field" class="admin-header-select">
                                    <option value="id">ID</option>
                                    <slot name="sort-fields"/>
                                </select>
                            </div>

                            <div class="admin-control-group">
                                <select @change="data.fetch()" v-model="data.sort.direction" class="admin-header-select admin-direction-select">
                                    <option value="asc">↑ Asc</option>
                                    <option value="desc">↓ Desc</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover modern-table mb-0">
                    <thead class="table-header-modern">
                    <tr>
                        <slot name="table-header"/>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="row in data.content.data" :key="row.id" class="table-row-modern">
                        <slot name="table-row" :row="row" :data="data"/>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-light">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Showing <strong>{{ data.content.data.length }}</strong> of <strong>{{ data.content.total }}</strong> records
                    </div>

                    <div v-if="data.content.total !== data.content.to && data.content.data.length > 0" >
                        <button @click="data.append()" :class="['btn btn-outline-primary' , data.loading ? 'btn-loading' : '' ]" >
                            <i class="fas fa-plus-circle me-1"></i>Load More
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


