<script>
    import Timeline from "../core/timeline.vue";
    export default {
        components: { Timeline },
        data()
        {
           return {
               user  : window.user
           };
        }
    }
</script>
<template>
   <timeline :url="`/audits`" :user_id="user.id"  type="user" name="Activity" :wide="false" />
</template>
