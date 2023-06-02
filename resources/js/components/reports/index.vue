<script>
    import PageIndex from "../core/page-index.vue";
    import Can from "../core/can.vue";
    export default {
        components: {Can, PageIndex}
    }
</script>
<template>
    <page-index url="/reports" prefix="reports" name="Reports">
        <template #filters="{ filters , data }">
        </template>
        <template #sort>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>
            <th>Name</th>
            <th>Description</th>
            <th>Date</th>
            <th class="text-center"></th>
        </template>
        <template #table-row="{ row , data }">
            <td>
                <span class="text-primary">#{{ row.id }}</span>
            </td>
            <td>
                {{ row.name }}
            </td>
            <td>
                {{ row.description }}
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.updated_at) }}</strong> <br>
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.created_at) }}</strong> <br>
            </td>
            <td>
                <router-link :to="`/reports/${row.id}/view`" class="action-icon text-primary">
                    <i class="mdi mdi-eye mdi-24px"/>
                </router-link>
            </td>
        </template>
    </page-index>
</template>
