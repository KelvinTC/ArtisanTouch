<script>

    import Data from "../../core/Data";

    export default {
        name: "timeline",
        props : ['url' , 'name' , 'wide' , 'auditable_type' , 'auditable_id' , 'user_id'],
        data() {
            return {
                loading: false,
                data : new Data({
                    url : this.url,
                    prefix : 'audits',
                }),
            };
        },
        methods : {
            init()
            {
                let fields = ['auditable_type' , 'auditable_id' , 'user_id'];
                let i = 0;
                while (i < fields.length)
                {
                    this.data.filters[fields[i]] = this[fields[i]];
                    i++;
                }

                this.data.fetch();
            },
        },

        mounted()
        {
            this.init();
        }
    }
</script>
<template>
    <div :class="['dimmer' , loading  ? 'active' : '']">
        <div class="loader"></div>
        <div class="dimmer-content">
            <div class="row py-3 justify-content-center">
                <div class="col-lg-12 px-0">
                    <div class="">
                        <form @submit.prevent="data.fetch()" class="">
                            <div class="d-flex flex-fill mb-2 py-1 px-3">
                                <div class="me-3 flex-fill" v-if="wide">
                                    <input type="text" v-model="data.filters['user_id']" class="form-control form-control-sm" placeholder="User ID">
                                </div>
                                <div class="me-3 flex-fill" v-if="wide">
                                    <input type="text" v-model="data.filters['auditable_id']" class="form-control form-control-sm" placeholder="Model ID">
                                </div>
                                <div class="me-3 flex-fill" v-if="wide">
                                    <select v-model="data.filters['auditable_type']" class="form-select form-select-sm">
                                        <option :value="undefined">Choose Type</option>
                                        <option value="App\Models\User">User</option>
                                    </select>
                                </div>
                                <div class="me-3 flex-fill" v-if="wide">
                                    <select v-model="data.filters['event']" class="form-select form-select-sm">
                                        <option :value="undefined">Choose Event</option>
                                        <option value="create">Create</option>
                                        <option value="update">Update</option>
                                    </select>
                                </div>
                                <div class="me-3 d-flex align-items-center flex-fill">
                                    <span class="me-3 text-right filter-label">Created Start</span>
                                    <input type="date" v-model="data.filters['startDate']" class="form-control form-control-sm" placeholder="ID">
                                </div>
                                <div class="d-flex align-items-center flex-fill">
                                    <span class="me-3 text-right filter-label">Created End</span>
                                    <input type="date" v-model="data.filters['endDate']" class="form-control form-control-sm" placeholder="ID">
                                </div>
                            </div>
                            <div class="d-flex flex-fill mb-2 px-3 pb-3">
                                <div class="me-3 flex-fill">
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
                                <div class="">
                                    <button @click="data.fetch()" :class="['btn btn-primary px-3' , data.loading ? 'btn-loading' : '' ]">
                                        <i class="mdi mdi-autorenew"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-12 px-3">
                    <div class="">
                        <div class="">
                            <div class="d-flex align-items-center flex-wrap">
                                <div class="h4 m-o me-3">
                                    {{ name }}
                                </div>
                                <div class="me-auto me-3 d-flex align-items-center">
                                    <div class="me-3">
                                        {{ data.content.data.length }} of {{ data.content.total }} Records
                                    </div>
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
                    </div>
                </div>
                <div class="col-lg-12 border-top my-3 pt-3">
                    <div class="">
                        <div class="media d-block">
                            <div class="media-body">
                                <div class="timeline-group tx-13 font-13">
                                    <div class="timeline-label pt-3"></div>
                                    <div :key="item.id" v-for="item in data.content.data" class="timeline-item">
                                        <div class="timeline-time">
                                            <strong>{{ item.created_at_read }} <br> {{ item.last_update }}</strong>
                                        </div>
                                        <div class="timeline-body">
                                            <div class="border border-primary">
                                                <div class="card-body">
                                                    <div class="h6 mg-b-0 d-flex">
                                                        <div>
                                                            {{ item.event }} : {{ item.user ? item.user.name + ' ' + item.user.last_name   : 'Root System' }} - {{ item.user ? item.user.email : 'root@steward.co.zw' }} - <span class="text-primary">#{{ item.user ? item.user.id : 'ROOT' }}</span>
                                                        </div>
                                                    </div>
                                                    <h6 class="mg-b-0"><span class="text-primary">#{{ item.auditable_id }}</span> {{ item.auditable_type }}</h6>
                                                    <p class="mb-3">
                                                        <span class="text-muted">IP : </span> {{ item.ip_address }}<br>
                                                        <span class="text-muted">User Agent : </span> {{ item.user_agent }}<br>
                                                        <span class="text-muted">Url : </span> <span class="text-primary font-weight-bolder"> {{ item.url }} </span> <br>
                                                    </p>
                                                    <table v-if="Object.entries(item.old_values).length > 0 || Object.entries(item.new_values).length > 0 " class="table border-bottom border-right border-left">
                                                        <thead>
                                                        <tr>
                                                            <th v-if="Object.entries(item.old_values).length > 0" class="w-50">Old</th>
                                                            <th v-if="Object.entries(item.new_values).length > 0 " class="w-50">New</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr>
                                                            <td  v-if="Object.entries(item.old_values).length > 0"  class="">
                                                                <div :key="`${i}-${k}-${item.id}-old-values`" v-for="(i , k ) in item.old_values"><span class="text-muted">{{ k.replace('_',' ') }} : </span>{{ $filters.string_limit(i) }}</div>
                                                            </td>

                                                            <td v-if="Object.entries(item.new_values).length > 0 "  class="">
                                                                <div :key="`${i}-${k}-${item.id}-new-values`" v-for="(i , k ) in item.new_values"><span class="text-muted">{{ k.replace('_',' ') }} : </span>{{ $filters.string_limit(i)  }}</div>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                    <div class="timeline-label pb-4 pt-4">
                                        <button @click="data.append()" v-if="data.content.total !== data.content.to && data.content.data.length > 0" :class="['btn btn-primary btn-sm' , data.loading ? 'btn-loading' :'']">
                                            <i class="mdi mdi-arrow-down mr-1"></i> Load More
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>
