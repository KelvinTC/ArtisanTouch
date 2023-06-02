<script>
    import Form from "../../core/form";
    import DataSelect from "../core/DataSelect.vue";
    import MultiDataSelect from "../core/MultiDataSelect.vue";
    import DefaultSelect from "../core/select.vue"

    export default {
        name: "user-form",
        components: {DefaultSelect, MultiDataSelect, DataSelect  },
        data() {
            return {
                user : window.user,
                form: new Form({
                    old_password : '',
                    password : '',
                    password_confirmation : '',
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
            },
            create() {
                window.Swal.fire({
                    title: 'Are you sure ?',
                    text: `You want to update your password`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#673c7a',
                    cancelButtonColor: '#d33',
                    confirmButtonText: `Yes, Change Password!`
                }).then((result) => {
                    if (result.value) {
                        this.form.submit('/users/password').then((response) => {
                            window.alerts.success(response);
                            this.form.reset();
                        }).catch((error) => {
                        });
                    }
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
                            <h4 class="mb-3">Password</h4>
                            <div class="form-horizontal">
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Old Password</label>
                                    <div class="col-lg-9">
                                        <input type="password" name="old_password" v-model="form.old_password"
                                               :class="[ 'form-control mw-400' , form.errors.get('old_password') ? 'is-invalid' : '' ]"
                                               placeholder="Password">
                                        <div v-text="form.errors.get('old_password')" class="invalid-feedback"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">New Password</label>
                                    <div class="col-lg-9">
                                        <input type="password" name="password" v-model="form.password"
                                               :class="[ 'form-control mw-400' , form.errors.get('password') ? 'is-invalid' : '' ]"
                                               placeholder="Password">
                                        <div v-text="form.errors.get('password')" class="invalid-feedback"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Confirm Password</label>
                                    <div class="col-lg-9">
                                        <input type="password" name="password" v-model="form.password_confirmation"
                                               :class="[ 'form-control mw-400' , form.errors.get('password_confirmation') ? 'is-invalid' : '' ]"
                                               placeholder="Password">
                                        <div v-text="form.errors.get('password_confirmation')" class="invalid-feedback"/>
                                    </div>
                                </div>

                                <div class="form-group mb-0 justify-content-end row">
                                    <div class="col-lg-9">
                                        <button type="submit" @click.prevent="create"
                                                :class="['btn btn-primary' , form.loading ? 'btn-loading' : '']">
                                            Change Password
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
