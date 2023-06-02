<script>
    import PageIndex from "../core/page-index.vue";
    import Can from "../core/can.vue";
    export default {
        components: {Can, PageIndex}
    }
</script>
<template>
    <page-index url="/reports/queue" prefix="queue" name="Queue">
        <template #filters="{ filters , data }">
        </template>
        <template #sort>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>
            <th>Report</th>
            <th>User</th>
            <th>Requested</th>
            <th>Progress</th>
            <th>Download</th>
            <th class="text-center"></th>
        </template>
        <template #table-row="{ row , data }">
            <td>
                <span class="text-primary">#{{ row.id }}</span>
            </td>
            <td>{{ row.report.name }} <br> {{ row.report.description }}</td>
            <td>{{ row.user.name }} {{ row.user.last_name }} <br>  {{ row.user.email }} </td>
            <td>{{ row.created_at }}</td>
            <td>Start : {{ row.start }} <br> End : {{ row.end }} </td>
            <td>
                <a v-if="row.path" target="_blank" :href="`/reports/${row.id}/download`" class="btn btn-light font-12">
                    <i class="mdi mdi-download mr-1"/> Download
                </a>
                <span v-else><i class="mdi mdi-refresh mdi-spin mr-2"/> Loading...</span>
            </td>
        </template>
    </page-index>
</template>
