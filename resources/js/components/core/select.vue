<script>
    export default {
        name: "default-select",
        props  : ['row' , 'name'],
    }
</script>
<template>
    <div class="d-flex align-items-center">
        <div class="me-3 text-primary">
            <strong>#{{ row.id }}</strong>
        </div>
        <div class="my-0 ms-2">
            <div v-if="name !== ''" class="font-weight-bold">{{ row.select_name}}</div>
            <div v-else class="font-weight-bold">{{ row[name]}}</div>
            <div class="text-muted font-12">Created : {{ row.created_at }}</div>
        </div>
    </div>
</template>
