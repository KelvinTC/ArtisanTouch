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
    <div class="row">
        <div class="col-lg-12">
            <div  class="card">
                <div class="card-body d-flex flex-wrap flex-fill pb-1">
                    <slot :filters="data.filters" :data="data" name="filters"></slot>
                    <div class="flex-fill form-group me-2">
                        <div class="app-search">
                            <form @submit.prevent="data.fetch()">
                                <div class="input-group">
                                    <input type="search" v-model="data.filters.search" class="form-control dropdown-toggle" placeholder="Search..." id="top-search">
                                    <span class="mdi mdi-magnify search-icon text-primary"></span>
                                    <button @click.prevent="data.fetch()" class="input-group-text btn btn-primary" type="submit">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="form-group">
                        <button @click.prevent="data.fetch()" :class="['btn btn-primary' , data.loading ? 'btn-loading' : '' ]">
                            <i class="mdi mdi-autorenew"></i>
                        </button>
                        <slot name="actions"></slot>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card">

                <div class="card-body">
                    <div class="d-flex align-items-center flex-wrap">
                        <div class="h4 m-o">
                            {{ name }}
                        </div>

                        <div class="ms-auto me-3 d-flex align-items-center">
                            <div class="me-2">Showing</div>
                            <div class="form-group mb-0">
                                <select @change="data.fetch()" v-model="data.filters.size" class="form-select form-select-sm">
                                    <option value="10">10</option>
                                    <option value="15">15</option>
                                    <option value="25">25</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>

                        <div class="me-3 d-flex align-items-center">
                            <div class="me-2">Sort By</div>
                            <div class="form-group mb-0">
                                <select @change="data.fetch()" v-model="data.sort.field" class="form-select form-select-sm">
                                    <option value="id">ID</option>
                                    <slot name="sort-fields"/>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="form-group mb-0">
                                <select @change="data.fetch()" v-model="data.sort.direction" class="form-select form-select-sm">
                                    <option value="asc">Ascending</option>
                                    <option value="desc">Descending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-centered table-nowrap mb-0">
                        <thead class="table-light">
                        <tr>
                            <th/>
                                <slot name="table-header"/>
                            <th/>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="row in data.content.data">
                            <td/>
                                <slot name="table-row" :row="row" :data="data"/>
                            <td/>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-body d-flex align-items-center">

                    <div class="me-auto font-weight-bolder">
                        Showing {{ data.content.data.length }} of {{ data.content.total }} Records
                    </div>

                    <div v-if="data.content.total !== data.content.to && data.content.data.length > 0" >
                        <button @click="data.append()" :class="['btn btn-primary' , data.loading ? 'btn-loading' : '' ]" >Load More</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


