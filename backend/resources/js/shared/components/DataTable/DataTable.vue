<script setup>
import { ref, computed } from 'vue'
import {
    useTable,
    tableFeatures,
    FlexRender,
    columnFilteringFeature,
    globalFilteringFeature,
    rowSortingFeature,
    rowPaginationFeature,
    columnSizingFeature,
    createFilteredRowModel,
    createSortedRowModel,
    createPaginatedRowModel,
    filterFn_includesString,
} from '@tanstack/vue-table'

import TableHeader from '@/shared/Components/DataTable/TableHeader.vue'
import TableBody from '@/shared/Components/DataTable/TableBody.vue'

const props = defineProps({
    columns: {
        type: Array,
        default: () => [],
    },
    rows: {
        type: Array,
        default: () => [],
    },
    loading: Boolean,
})

const globalFilter = ref('')
const sorting = ref([])

const pagination = ref({
    pageIndex: 0,
    pageSize: 10,
})

const features = tableFeatures({
    columnFilteringFeature,
    globalFilteringFeature,
    rowSortingFeature,
    rowPaginationFeature,
    columnSizingFeature,

    filteredRowModel: createFilteredRowModel(),
    sortedRowModel: createSortedRowModel(),
    paginatedRowModel: createPaginatedRowModel(),

    filterFns: {
        includesString: filterFn_includesString,
    },
})

const table = useTable({
    features,

    get data() {
        return props.rows
    },

    get columns() {
        return props.columns
    },

    state: {
        get globalFilter() {
            return globalFilter.value
        },

        get sorting() {
            return sorting.value
        },

        get pagination() {
            return pagination.value
        },
    },

    onGlobalFilterChange: (updater) => {
        globalFilter.value =
            typeof updater === 'function'
                ? updater(globalFilter.value)
                : updater

        pagination.value = {
            ...pagination.value,
            pageIndex: 0,
        }
    },

    onSortingChange: (updater) => {
        sorting.value =
            typeof updater === 'function'
                ? updater(sorting.value)
                : updater
    },

    onPaginationChange: (updater) => {
        pagination.value =
            typeof updater === 'function'
                ? updater(pagination.value)
                : updater
    },

    globalFilterFn: 'includesString',
})

const filteredRows = computed(() =>
    table.getFilteredRowModel().rows
)

const currentRows = computed(() =>
    table.getRowModel().rows
)

const totalEntries = computed(() =>
    filteredRows.value.length
)

const pageCount = computed(() =>
    table.getPageCount()
)

const pageNumbers = computed(() =>
    Array.from({ length: pageCount.value }, (_, index) => index + 1)
)

const showingFrom = computed(() => {
    if (!totalEntries.value) return 0

    return pagination.value.pageIndex * pagination.value.pageSize + 1
})

const showingTo = computed(() => {
    return Math.min(
        (pagination.value.pageIndex + 1) * pagination.value.pageSize,
        totalEntries.value
    )
})

const setSearch = (value) => {
    table.setGlobalFilter(value)
}

const setPageSize = (value) => {
    table.setPageSize(Number(value))
}


</script>

<template>
    <div class="card-body">
        <!-- TOP CONTROLS -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <!-- SEARCH -->
            <div style="width: 350px" class="d-flex align-items-center gap-2">
                <span>Search</span>

                <input
                    :value="globalFilter"
                    @input="setSearch($event.target.value)"
                    type="text"
                    class="form-control form-control-sm"
                    placeholder="Search..."
                >
            </div>

            <!-- PAGE SIZE -->
            <div class="d-flex align-items-center gap-2">
                <span>Show</span>

                <select
                    class="form-select form-select-sm"
                    style="width: 80px"
                    :value="pagination.pageSize"
                    @change="setPageSize($event.target.value)"
                >
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                    <option :value="100">100</option>
                </select>

                <span>entries</span>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table
                class="table table-striped table-bordered table-hover align-middle mb-0"
                style="table-layout: fixed; width: 100%;"
            >
                <TableHeader :table="table" />

                <TableBody
                    :table="table"
                    :loading="loading"
                />
            </table>
        </div>
    </div>

    <!-- PAGINATION -->
    <div class="card-footer bg-transparent table_footer_pagination">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <template v-if="totalEntries">
                    Showing {{ showingFrom }} to {{ showingTo }}
                    of {{ totalEntries }} entries
                </template>

                <template v-else>
                    Showing 0 to 0 of 0 entries
                </template>
            </div>

            <div class="d-flex align-items-center gap-1">
                <button
                    class="btn btn-sm btn-outline-secondary page_angle_btn"
                    @click="table.setPageIndex(0)"
                    :disabled="!table.getCanPreviousPage()"
                >
                    <i class="fa-solid fa-angles-left"></i>
                </button>

                <button
                    class="btn btn-sm btn-outline-secondary page_angle_btn"
                    @click="table.previousPage()"
                    :disabled="!table.getCanPreviousPage()"
                >
                    <i class="fa-solid fa-angle-left"></i>
                </button>

                <button
                    v-for="pageNumber in pageNumbers"
                    :key="pageNumber"
                    class="btn btn-sm page_no_btn"
                    :class="
                        pagination.pageIndex === pageNumber - 1
                            ? 'btn-primary bg-gradient text-white fw-medium'
                            : 'btn-outline-secondary'
                    "
                    @click="table.setPageIndex(pageNumber - 1)"
                >
                    {{ pageNumber }}
                </button>

                <button
                    class="btn btn-sm btn-outline-secondary page_angle_btn"
                    @click="table.nextPage()"
                    :disabled="!table.getCanNextPage()"
                >
                    <i class="fa-solid fa-angle-right"></i>
                </button>

                <button
                    class="btn btn-sm btn-outline-secondary page_angle_btn"
                    @click="table.setPageIndex(pageCount - 1)"
                    :disabled="!table.getCanNextPage()"
                >
                    <i class="fa-solid fa-angles-right"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.table_footer_pagination {
    border-top: 1px solid #ddd;
    background-image: linear-gradient(to bottom, #f1f4f8, #e6ebf2) !important;
}

.page_no_btn {
    padding: 1px 8px;
}

.page_angle_btn {
    padding: 3.67px 2px;
}
</style>