<script>
    import PageIndex from "../core/page-index.vue";
    import Can from "../core/can.vue";
    export default {
        components: {Can, PageIndex}
    }
</script>
<template>
    <page-index url="/system" prefix="list" name="System">
        <template #actions>
            <router-link to="/system/open/create" class="btn btn-primary ms-2">New System</router-link>
        </template>
        <template #filters="{ filters , data }">
        </template>
        <template #sort>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>
            <th>Name</th>
            <th>Value</th>
            <th>Description</th>
            <th>Updated</th>
            <th>Created</th>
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
                {{ row.value }}
            </td>
            <td>
                {{ $filters.string_limit( row.description ) }}
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.updated_at) }}</strong> <br>
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.created_at) }}</strong> <br>
            </td>
            <td>
                <router-link :to="`/system/${row.id}/edit`" class="action-icon text-primary me-2">
                    <i class="mdi mdi-square-edit-outline mdi-24px"/>
                </router-link>
                <router-link :to="`/system/${row.id}/view`" class="action-icon text-primary">
                    <i class="mdi mdi-eye mdi-24px"/>
                </router-link>
            </td>
        </template>
    </page-index>
</template>
