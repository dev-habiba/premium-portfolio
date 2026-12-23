
<script setup>
import { ref, h } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import AppLayout from '../Layouts/AppLayout.vue';
import BaseModal from '@/shared/components/modal/BaseModal.vue';
import SettingsModal from '../Components/Modal/SettingsModal.vue';
import DataTable from '@/shared/Components/DataTable/DataTable.vue';

import {confirmDelete, alertSuccess, alertError} from '@/shared/Helpers/sweetAlert';

const showModal = ref(false);
const editingSetting = ref(null);

// Create Modal
const openCreateModal = () => {
    editingSetting.value = null;
    showModal.value = true;
};

// Edit Modal
const openEditModal = (setting) => {
    editingSetting.value = { ...setting };
    showModal.value = true;
};

// Close Modal
const closeModal = () => {
    showModal.value = false;
    editingSetting.value = null;
};

// Delete Setting
const deleteSetting = async (id) => {
    const confirmed = await confirmDelete(
        'Are you sure?',
        'You will not be able to recover this setting!'
    );

    if (!confirmed) return;

    router.delete(route('settings.destroy', id), {
        preserveScroll: true,

        onSuccess: () => {
            alertSuccess('Setting deleted successfully.');
        },

        onError: () => {
            alertError('Failed to delete setting.');
        },
    });
};

// Settings Data
const props = defineProps({
    settings: {
        type: Array,
        default: () => [],
    },
});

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
            const indexOnPage = currentPageRows.findIndex(r => r.id === row.id);

            return pagination.pageIndex * pagination.pageSize + indexOnPage + 1;
        },
    },
    {
        accessorKey: 'group_name',
        header: 'Group',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 25,
        cell: ({ getValue }) =>
            h('span', { class: 'text-start fw-medium d-block text-center' }, getValue()),
    },
    {
        accessorKey: 'setting_key',
        header: 'Setting Key',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 40,
        cell: ({ getValue }) =>
            h('span', { class: 'badge bg-light text-dark border' }, getValue()),
    },


    
    {
        accessorKey: 'setting_value',
        header: 'Value',
        enableGlobalFilter: true,
        cell: ({ getValue }) => {
            const value = getValue();

            return h(
                'span',
                {
                    class: 'text-start d-block text-wrap text-break',
                    style: 'white-space: normal; overflow-wrap: anywhere;',
                },
                value ?? '-'
            );
        },
    },


    {
        accessorKey: 'type',
        header: 'Type',
        enableGlobalFilter: true,
        size: 25,
        cell: ({ getValue }) =>
            h('span', { class: 'badge bg-light text-dark border' }, getValue()),
    },
    {
        accessorKey: 'label',
        header: 'Label',
        enableGlobalFilter: true,
        size: 50,
        cell: ({ getValue }) => getValue() || '-',
    },
    {
        id: 'image',
        header: 'Image',
        enableGlobalFilter: false,
        enableSorting: false,
        size: 30,
        cell: ({ row }) => {
            const setting = row.original;

            if (setting.type !== 'image' || !setting.setting_value) {
                return '-';
            }

            const imageUrl = setting.setting_value.startsWith('http')
                ? setting.setting_value
                : `/storage/${setting.setting_value.replace(/^\/+/, '')}`;

            return h('img', {
                src: imageUrl,
                alt: setting.label || setting.setting_key,
                class: 'img-thumbnail',
                style: 'width: 60px; height: 45px; object-fit: contain;',
            });
        },
    },
    {
        accessorKey: 'is_public',
        header: 'Visibility',
        enableGlobalFilter: false,
        size: 25,
        cell: ({ getValue }) => {
            const isPublic = getValue() == 1;

            return h(
                'span',
                {
                    class: isPublic ? 'badge bg-success' : 'badge bg-secondary',
                },
                isPublic ? 'Public' : 'Private'
            );
        },
    },
    {
        id: 'actions',
        header: 'Actions',
        enableGlobalFilter: false,
        size: 30,
        cell: ({ row }) => {
            const setting = row.original;

            return h('div', { class: 'd-flex justify-content-center gap-1' }, [
                h('button', {
                    class: 'btn btn-sm w-25 btn-soft-primary me-1',
                    type: 'button',
                    onClick: () => openEditModal(setting),
                }, [
                    h('i', { class: 'fa-regular fa-pen-to-square' }),
                ]),

                h('button', {
                    class: 'btn btn-sm w-25 btn-danger',
                    type: 'button',
                    onClick: () => deleteSetting(setting.id),
                }, [
                    h('i', { class: 'fa-solid fa-trash' }),
                ]),
            ]);
        },
    },
];


</script>

<template>
    <Head title="Settings || Premium Portfolio" />

    <AppLayout>
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header border-bottom border-dashed d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="fa-solid fa-gears"></i>&nbsp;Settings Manage
                        </h4>

                        <button
                            @click="openCreateModal"
                            class="btn btn-sm btn-primary bg-gradient customs_btn"
                            type="button"
                        >
                            <i class="fa-solid fa-plus fs-10"></i>&nbsp;Add New
                        </button>
                    </div>

                    <!-- LOAD DATA TABLE -->
                    <DataTable :columns="columns" :rows="settings" />
                </div>
            </div>
        </div>

        <BaseModal
            :modalValue="showModal"
            @update:modalValue="closeModal"
        >
            <SettingsModal
                :setting="editingSetting"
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
    background-image: linear-gradient(to bottom, #f1f4f8, #e6ebf2) !important;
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
