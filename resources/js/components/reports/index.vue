<script>
    import PageIndex from "../core/page-index.vue";
    import Can from "../core/can.vue";
    export default {
        components: {Can, PageIndex},
        methods: {
            async generateReport(reportId) {
                try {
                    const response = await axios.get(`/reports/${reportId}/generate`);
                    if (window.Swal) {
                        window.Swal.fire('Success!', 'Report generated successfully', 'success');
                    }
                } catch (error) {
                    console.error('Failed to generate report:', error);
                    if (window.Swal) {
                        window.Swal.fire('Error!', 'Failed to generate report', 'error');
                    }
                }
            },
            async downloadReport(reportId) {
                try {
                    const response = await axios.get(`/reports/${reportId}/download`, {
                        responseType: 'blob'
                    });
                    const url = window.URL.createObjectURL(new Blob([response.data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = `report-${reportId}.pdf`;
                    link.click();
                    window.URL.revokeObjectURL(url);
                } catch (error) {
                    console.error('Failed to download report:', error);
                    if (window.Swal) {
                        window.Swal.fire('Error!', 'Failed to download report', 'error');
                    }
                }
            }
        }
    }
</script>
<template>
    <page-index url="/reports" prefix="reports" name="Reports">
        <template #filters="{ filters , data }">
        </template>
        <template #sort-fields>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>
            <th>Name</th>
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
                {{ $filters.string_limit(row.description, 50) }}
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.updated_at) }}</strong>
            </td>
            <td>
                <strong>{{ $filters.date_limit(row.created_at) }}</strong>
            </td>
            <td class="text-center">
                <div class="action-buttons-group">
                    <router-link :to="`/reports/${row.id}/view`" class="action-icon" title="View Report">
                        <i class="fas fa-eye"></i>
                    </router-link>
                    <a href="#" @click.prevent="generateReport(row.id)" class="action-icon" title="Generate Report">
                        <i class="fas fa-file-export"></i>
                    </a>
                    <a href="#" @click.prevent="downloadReport(row.id)" class="action-icon" title="Download Report">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
            </td>
        </template>
    </page-index>
</template>
