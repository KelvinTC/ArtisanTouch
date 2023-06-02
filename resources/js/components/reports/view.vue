<script>
    import DataSelect from "../core/DataSelect.vue";
    import Users from "./report/users.vue";

    export default {
        name: "report-view",
        components: {
            DataSelect ,
            users  : Users,
        },
        data() {
            return {
                report: {},
                loading: false,
            };
        },
        methods : {
            init()
            {
                this.loading = true;
                window.axios.get(`${window.location.origin}/reports/${this.$route.params.id}/view`).then((response) => {
                    this.report = response.data.body.report;
                }).finally(() => {
                    this.loading = false;
                });
            },
        },
        mounted() {
            this.init();
        }
    }
</script>
<template>
    <div :class="['dimmer' , loading  ? 'active' : '']">
        <div class="loader"></div>
        <div class="dimmer-content">
            <component :is="report.component"></component>
        </div>
    </div>
</template>
