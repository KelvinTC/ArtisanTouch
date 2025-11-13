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
            <router-link to="/system/open/create" class="btn btn-primary ms-2">
                <i class="fas fa-cog me-2"></i>New System Config
            </router-link>
        </template>
        <template #filters="{ filters , data }">
        </template>
        <template #sort-fields>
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
                <strong>{{ $filters.date_limit(row.updated_at) }}</strong>
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.created_at) }}</strong>
            </td>
            <td class="text-center">
                <div class="action-buttons-group">
                    <router-link :to="`/system/${row.id}/view`" class="action-icon" title="View Configuration">
                        <i class="fas fa-eye"></i>
                    </router-link>
                    <router-link :to="`/system/${row.id}/edit`" class="action-icon" title="Edit Configuration">
                        <i class="fas fa-edit"></i>
                    </router-link>
                </div>
            </td>
        </template>
    </page-index>
</template>
