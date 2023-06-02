<script>
    import Timeline from "../core/timeline.vue";
    export default {
        components: { Timeline },
    }
</script>
<template>
   <timeline :url="`/audits`" :user_id="$route.params.id"  type="user" name="Activity" :wide="false" />
</template>
