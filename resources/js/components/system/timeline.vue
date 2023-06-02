<script>
    import Timeline from "../core/timeline.vue";
    export default {
        components: { Timeline },
    }
</script>
<template>
   <timeline :url="`/audits`" auditable_type="App\Models\System" :auditable_id="$route.params.id" name="Timeline" :wide="false" />
</template>
