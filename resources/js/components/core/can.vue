<template>
        <template v-if="can">
            <slot />
        </template>
</template>
<script>

    export default {
        components: {},
        name: "can",
        props: ['permission' , 'override'],
        computed : {
            can : function ()
            {
                return window.user.permissions.filter(e => e.name === this.permission ).length  >  0 || this.override;
            }
        }
    }
</script>
