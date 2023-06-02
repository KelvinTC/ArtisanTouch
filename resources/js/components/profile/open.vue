<script>
    import PageOpen from "../core/page-open.vue";
    import Can from "../core/can.vue";
    export default {
        name: "user-open",
        components: {Can, PageOpen},
    }
</script>
<template>
    <page-open>
        <template #links>
            <router-link exact to="/profile" class="side-nav-link px-4 py-2 d-flex align-items-center" exact-active-class="open-link-active">
                <i class="mdi mdi-account me-2"></i> <span> Account Profile </span>
            </router-link>
            <router-link exact  to="/profile/edit"  class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-account-edit me-2"></i> Edit
            </router-link>
            <router-link exact  to="/profile/password" class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-account-lock me-2"></i>
                <span>Password</span>
            </router-link>
            <router-link exact  to="/profile/activity" class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-chart-line me-2"></i>
                <span>Activity</span>
            </router-link>
        </template>
    </page-open>
</template>

