<script setup>
import { FlexRender } from '@tanstack/vue-table'

defineProps({
    table: {
        type: Object,
        required: true,
    },
})
</script>

<template>
    <thead>
        <tr
            v-for="headerGroup in table.getHeaderGroups()"
            :key="headerGroup.id"
        >
            <th
                v-for="header in headerGroup.headers"
                :key="header.id"
                :style="{
                    width: header.column.getSize() + 'px',
                    cursor: header.column.getCanSort() ? 'pointer' : 'default',
                }"
                @click="header.column.getToggleSortingHandler()?.($event)"
            >
                <template v-if="!header.isPlaceholder">
                    <FlexRender :header="header" />

                    <i
                        v-if="header.column.getIsSorted() === 'asc'"
                        class="fa-solid fa-sort-up ms-1"
                    ></i>

                    <i
                        v-else-if="header.column.getIsSorted() === 'desc'"
                        class="fa-solid fa-sort-down ms-1"
                    ></i>
                </template>
            </th>
        </tr>
    </thead>
</template>