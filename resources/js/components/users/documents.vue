<script>
    import Documents from "../core/documents.vue";
    export default {
        components: { Documents }
    }
</script>
<template>
   <documents :id="$route.params.id" type="user" :company="$route.params.id" />
</template>
