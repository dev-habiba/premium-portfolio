<script setup>
import { FlexRender } from '@tanstack/vue-table'

defineProps({
    table: {
        type: Object,
        required: true,
    },
    loading: Boolean,
})
</script>

<template>
    <tbody>
        <!-- LOADING STATE -->
        <tr v-if="loading">
            <td
                :colspan="table.getAllLeafColumns().length"
                class="text-center py-4"
            >
                <div
                    class="spinner-border spinner-border-sm text-primary me-2"
                    role="status"
                ></div>

                Loading...
            </td>
        </tr>

        <!-- NO DATA FOUND -->
        <template v-else-if="table.getRowModel().rows.length === 0">
            <tr>
                <td
                    :colspan="table.getAllLeafColumns().length"
                    class="text-center py-1 fw-medium text-muted"
                >
                    No data found
                </td>
            </tr>

            <tr style="height: 0; border: none;">
                <td
                    v-for="column in table.getAllLeafColumns()"
                    :key="column.id"
                    :style="{
                        width: column.getSize() + 'px',
                        padding: '0',
                        border: 'none',
                        height: '0',
                    }"
                ></td>
            </tr>
        </template>

        <!-- DATA ROWS -->
        <tr
            v-else
            v-for="row in table.getRowModel().rows"
            :key="row.id"
        >
            <td
                v-for="cell in row.getAllCells()"
                :key="cell.id"
                :style="{
                    width: cell.column.getSize() + 'px',
                }"
            >
                <FlexRender :cell="cell" />
            </td>
        </tr>
    </tbody>
</template>