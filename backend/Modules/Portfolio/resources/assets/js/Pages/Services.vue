
<script setup>
import { ref, h } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import AppLayout from '@modules/Core/resources/assets/js/Layouts/AppLayout.vue';
import BaseModal from '@/shared/components/modal/BaseModal.vue';
import ServicesModal from '../Components/Modal/ServicesModal.vue';
import DataTable from '@/shared/Components/DataTable/DataTable.vue';

import {
    confirmDelete,
    alertSuccess,
    alertError
} from '@/shared/Helpers/sweetAlert';

const props = defineProps({
    services: {
        type: Array,
        default: () => [],
    },
    media: {
        type: Array,
        default: () => [],
    },
    nextSortOrder: {
        type: Number,
        default: 1,
    },
});

const showModal = ref(false);
const editingService = ref(null);
const modalKey = ref(0);

// Create Modal
const openCreateModal = () => {
    editingService.value = null;
    modalKey.value++;
    showModal.value = true;
};

// Edit Modal
const openEditModal = (service) => {
    editingService.value = { ...service };
    modalKey.value++;
    showModal.value = true;
};

// Close Modal
const closeModal = () => {
    showModal.value = false;
    editingService.value = null;
};

// Delete Service
const deleteService = async (id) => {
    const confirmed = await confirmDelete(
        'Are you sure?',
        'You will not be able to recover this service!'
    );

    if (!confirmed) return;

    router.delete(route('services.destroy', id), {
        preserveScroll: true,

        onSuccess: () => {
            alertSuccess('Service deleted successfully.');
        },

        onError: () => {
            alertError('Failed to delete service.');
        },
    });
};

// DataTable Columns
const columns = [
    {
        id: 'sn',
        header: 'SN',
        enableGlobalFilter: false,
        size: 10,
        cell: ({ row, table }) => {
            const pagination = table.atoms.pagination.get();
            const currentPageRows = table.getRowModel().rows;

            const indexOnPage = currentPageRows.findIndex(
                r => r.id === row.id
            );

            return pagination.pageIndex * pagination.pageSize
                + indexOnPage + 1;
        },
    },

    {
        accessorKey: 'title',
        header: 'Service Title',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 35,
        cell: ({ getValue }) =>
            h(
                'span',
                { class: 'text-start fw-medium d-block' },
                getValue() || '-'
            ),
    },

    {
        accessorKey: 'slug',
        header: 'Slug',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 35,
        cell: ({ getValue }) =>
            h(
                'span',
                { class: 'badge bg-light text-dark border' },
                getValue() || '-'
            ),
    },

    {
        accessorKey: 'icon',
        header: 'Icon',
        enableGlobalFilter: false,
        enableSorting: false,
        size: 20,
        cell: ({ getValue }) => {
            const icon = getValue();

            return icon
                ? h('i', { class: icon })
                : '-';
        },
    },

    {
        accessorKey: 'image_url',
        header: 'Image',
        enableGlobalFilter: false,
        enableSorting: false,
        size: 25,
        cell: ({ getValue, row }) => {
            const imageUrl = getValue();

            return imageUrl
                ? h('img', {
                    src: imageUrl,
                    alt: row.original.title || 'Service Image',
                    style: {
                        width: '45px',
                        height: '40px',
                        objectFit: 'cover',
                        borderRadius: '5px',
                    },
                })
                : '-';
        },
    },

    {
        accessorKey: 'price',
        header: 'Price',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 25,
        cell: ({ getValue }) => getValue() || '-',
    },

    {
        accessorKey: 'duration',
        header: 'Duration',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 25,
        cell: ({ getValue }) => getValue() || '-',
    },

    {
        accessorKey: 'sort_order',
        header: 'Order',
        enableSorting: true,
        enableGlobalFilter: false,
        size: 15,
        cell: ({ getValue }) =>
            h(
                'span',
                { class: 'badge bg-light text-dark border' },
                getValue() ?? 0
            ),
    },

    {
        accessorKey: 'is_featured',
        header: 'Featured',
        enableGlobalFilter: false,
        size: 20,
        cell: ({ getValue }) => {
            const featured = Boolean(getValue());

            return h(
                'span',
                {
                    class: featured
                        ? 'badge bg-warning text-dark'
                        : 'badge bg-light text-dark border',
                },
                featured ? 'Yes' : 'No'
            );
        },
    },

    {
        accessorKey: 'is_active',
        header: 'Status',
        enableGlobalFilter: false,
        size: 20,
        cell: ({ getValue }) => {
            const isActive = Boolean(getValue());

            return h(
                'span',
                {
                    class: isActive
                        ? 'badge bg-success'
                        : 'badge bg-danger',
                },
                isActive ? 'Active' : 'Inactive'
            );
        },
    },

    {
        id: 'actions',
        header: 'Actions',
        enableGlobalFilter: false,
        enableSorting: false,
        size: 25,
        cell: ({ row }) => {
            const service = row.original;

            return h(
                'div',
                { class: 'd-flex justify-content-center gap-1' },
                [
                    h(
                        'button',
                        {
                            class: 'btn btn-sm btn-soft-primary',
                            type: 'button',
                            onClick: () => openEditModal(service),
                        },
                        [
                            h('i', {
                                class: 'fa-regular fa-pen-to-square',
                            }),
                        ]
                    ),

                    h(
                        'button',
                        {
                            class: 'btn btn-sm btn-danger',
                            type: 'button',
                            onClick: () => deleteService(service.id),
                        },
                        [
                            h('i', {
                                class: 'fa-solid fa-trash',
                            }),
                        ]
                    ),
                ]
            );
        },
    },
];
</script>

<template>
    <Head title="Services || Premium Portfolio" />

    <AppLayout>
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">

                    <div
                        class="card-header border-bottom border-dashed d-flex justify-content-between align-items-center"
                    >
                        <h4 class="card-title mb-0">
                            <i class="fa-solid fa-briefcase"></i>
                            &nbsp;Services Manage
                        </h4>

                        <button
                            @click="openCreateModal"
                            class="btn btn-sm btn-primary bg-gradient customs_btn"
                            type="button"
                        >
                            <i class="fa-solid fa-plus fs-10"></i>
                            &nbsp;Add New
                        </button>
                    </div>

                    <!-- LOAD DATA TABLE -->
                    <DataTable
                        :columns="columns"
                        :rows="props.services"
                    />

                </div>
            </div>
        </div>

        <!-- SERVICE MODAL -->
        <BaseModal
            :modalValue="showModal"
            @update:modalValue="closeModal"
        >
            <ServicesModal
                :key="modalKey"
                :service="editingService"
                :media="props.media"
                :next-sort-order="props.nextSortOrder"
                @close="closeModal"
            />
        </BaseModal>

    </AppLayout>
</template>

<style scoped>
.card {
    border: 1px solid #ddd;
}

.card-header {
    border-bottom: 1px solid #c8b3fa !important;
    border-radius: 5px 5px 0 0;
    background-image: linear-gradient(
        to bottom,
        #f1f4f8,
        #e6ebf2
    ) !important;
}

:deep(.table-responsive) {
    font-size: 14px;
    padding: 0 !important;
}

:deep(table) {
    border: 3px solid #ddd !important;
    width: 100% !important;
    table-layout: fixed !important;
}

:deep(table thead) {
    background: #4a5d7e !important;
}

:deep(table thead tr th) {
    color: #fff !important;
    padding: 5px 4px !important;
    text-align: center;
}

:deep(table tbody tr td) {
    text-align: center;
    vertical-align: middle;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
