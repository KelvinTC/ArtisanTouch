<script>
    import Timeline from "../core/timeline.vue";
    export default {
        components: { Timeline },
    }
</script>
<template>
    <div class="card">
        <div class="card-body">
            <timeline :url="`/audits`" name="Activity" :wide="true" />
        </div>
    </div>
</template>
