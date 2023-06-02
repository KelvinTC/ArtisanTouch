<template>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="py-0">
                    <!-- Left sidebar -->
                    <div class="page-aside-left p-0 z-100 border-bottom">
                        <div class="email-menu-list mt-3 mb-3">
                            <slot name="create"/>
                        </div>
                        <div :class="[ 'email-menu-list' ,  $route.params.id === 'open' ? 'disabled' : '']">
                            <slot name="links"/>
                        </div>
                    </div>
                    <div class="page-aside-right mh-80vh px-3" style="min-height:80vh">
                        <div class="">
                            <div class="">
                                <router-view v-slot="{ Component, route }">
                                    <transition name="slide-in-left">
                                        <component :is="Component" :key="route.path" />
                                    </transition>
                                </router-view>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "page-open",
    }
</script>

