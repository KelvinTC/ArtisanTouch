<script>
    export default {
        name: "user-view",
        data() {
            return {
                model: {

                },
                loading: true
            };
        },
        methods : {
            init()
            {
                this.loading = true;
                window.axios.get(`${window.location.origin}/system/${this.$route.params.id}/view`).then((response) => {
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
                                <h4 class="header-title m-0 flex-fill">System Information</h4>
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
                                    <strong class="me-2">Value :</strong>
                                    <span>{{ model.value }}</span>
                                </p>
                                <p>
                                    <strong class="me-2">Description :</strong>
                                    <span>{{ model.description }}</span>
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
