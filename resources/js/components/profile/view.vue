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
            init()
            {
                this.loading = true;
                window.axios.get(`${window.location.origin}/users/profile`).then((response) => {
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
            <div class="row">
                <div class="col-lg-12">
                    <div class="ribbon-box ">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3 flex-wrap">
                                <h4 class="header-title m-0 flex-fill">Profile Information</h4>
                                <div class="">
                                    <button @click="init"  type="button" class="btn btn-light m-1">
                                        <i class="mdi mdi-refresh mr-1"></i> Refresh
                                    </button>
                                </div>
                            </div>
                            <div class="text-left">
                                <p>
                                    <strong class="me-2">Name :</strong>
                                    <span>{{ model.name }}</span>
                                </p>
                                <p>
                                    <strong class="me-2">Last Name :</strong>
                                    <span>{{ model.last_name }}</span>
                                </p>
                                <p>
                                    <strong class="me-2">Phone Number :</strong>
                                    <span>{{ model.phone }}</span>
                                </p>

                                <p>
                                    <strong class="me-2">2 Factor :</strong>
                                    <span>{{ model.two_factor }}</span>
                                </p>

                                <p>
                                    <strong class="me-2">Email :</strong>
                                    <span>{{ model.email }}</span>
                                </p>

                                <p v-if="model.roles">
                                    <strong class="me-2">Roles :</strong>
                                    <span class="me-2 badge badge-light px-2 font-14 py-2" v-for="role in model.roles">{{ role.name }}</span>
                                </p>

                                <p>
                                    <strong class="me-2">Status :</strong>
                                    <i :class="['mdi mdi-square' , model.status ? 'text-success' : 'text-danger']"></i>
                                </p>
                                <p>
                                    <strong class="me-2">Created :</strong>
                                    <span>{{ $filters.date_limit(model.created_at)  }}</span>
                                </p>
                                <p>
                                    <strong class="me-2">Update :</strong>
                                    <span>{{ $filters.date_limit(model.updated_at) }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
