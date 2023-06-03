<script>
    import Form from "../../core/form";
    import DataSelect from "../core/DataSelect.vue";
    import MultiDataSelect from "../core/MultiDataSelect.vue";
    import DefaultSelect from "../core/select.vue"

    export default {
        name: "system-form",
        components: {DefaultSelect, MultiDataSelect, DataSelect  },
        props: ['edit', 'id'],
        data() {
            return {
                form: new Form({
                    name: 'dss',
                    value: 'sss',
                    description: 'ss',
                }, {
                }),
            };
        },
        mounted() {
            if (this.edit)
            {
                this.init();
            }
        },
        methods: {
            init() {
                this.form.loading = true;
                window.axios.get(`/system/${this.id}/view`).then((response) => {
                    this.form.extract(response.data.body.model);
                    this.form.loading = false;
                });
            },
            create() {
                this.form.submit(this.edit ? `/system/${this.id}/update` : '/system/create').then((response) => {
                    window.alerts.success(response).then((response) => {
                        if (!this.edit)
                            this.$router.push(`/system/${response.data.body.model.id}/view`);
                    });
                }).catch((error) => {
                }).finally(() => {
                });
            }
        }
    }
</script>
<template>
    <div class="row">
        <div class="col-lg-12">
            <div :class="['dimmer' , form.loading ? 'active' : '']">
                <div class="loader"></div>
                <div class="dimmer-content">
                    <div class="">
                        <div class="card-body">
                            <h4 class="mb-3"> {{ this.edit ? 'Edit' : 'Create' }} System</h4>
                            <div class="form-horizontal">
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Name</label>
                                    <div class="col-lg-9">
                                        <input type="text" name="name" v-model="form.name"
                                               :class="[ 'form-control mw-400' , form.errors.get('name') ? 'is-invalid' : '' ]"
                                               placeholder="Name">
                                        <div v-text="form.errors.get('name')" class="invalid-feedback"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Value</label>
                                    <div class="col-lg-9">
                                        <input type="text" name="value" v-model="form.value"
                                               :class="[ 'form-control mw-400' , form.errors.get('value') ? 'is-invalid' : '' ]"
                                               placeholder="Value">
                                        <div v-text="form.errors.get('value')" class="invalid-feedback"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Description</label>
                                    <div class="col-lg-9">
                                        <input type="text" name="description" v-model="form.description"
                                               :class="[ 'form-control mw-400' , form.errors.get('description') ? 'is-invalid' : '' ]"
                                               placeholder="Description">
                                        <div v-text="form.errors.get('description')" class="invalid-feedback"/>
                                    </div>
                                </div>

                                <div class="form-group mb-0 justify-content-end row">
                                    <div class="col-lg-9">
                                        <button type="submit" @click.prevent="create"
                                                :class="['btn btn-primary' , form.loading ? 'btn-loading' : '']">{{
                                            this.edit ? 'Edit' : 'Create' }} System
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
