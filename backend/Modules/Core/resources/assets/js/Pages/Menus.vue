
<script setup>
import { ref, h } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import AppLayout from '../Layouts/AppLayout.vue';
import BaseModal from '@/shared/components/modal/BaseModal.vue';
import MenuModal from '../Components/Modal/MenuModal.vue';
import DataTable from '@/shared/Components/DataTable/DataTable.vue';

import { confirmDelete, alertSuccess, alertError } from '@/shared/Helpers/sweetAlert';

const props = defineProps({
    menus: {
        type: Array,
        default: () => [],
    },
    parentMenus: {
        type: Array,
        default: () => [],
    },
});

const showModal = ref(false);
const editingMenu = ref(null);

// Create Modal
const openCreateModal = () => {
    editingMenu.value = null;
    showModal.value = true;
};

// Edit Modal
const openEditModal = (menu) => {
    editingMenu.value = { ...menu };
    showModal.value = true;
};

// Close Modal
const closeModal = () => {
    showModal.value = false;
    editingMenu.value = null;
};

// Delete Menu
const deleteMenu = async (id) => {
    const confirmed = await confirmDelete(
        'Are you sure?',
        'This menu and its child menus will be deleted!'
    );

    if (!confirmed) return;

    router.delete(route('menus.destroy', id), {
        preserveScroll: true,

        onSuccess: () => {
            alertSuccess('Menu deleted successfully!');
        },

        onError: () => {
            alertError('Failed to delete menu!');
        },
    });
};

// DataTable Columns
const columns = [
    {
        id: 'sn',
        header: 'SN',
        enableGlobalFilter: false,
        size: 30,
        cell: ({ row }) => {
            return row.index + 1;
        },
    },
    {
        accessorKey: 'title',
        header: 'Title',
        enableSorting: true,
        enableGlobalFilter: true,
        cell: ({ getValue }) =>
            h('span', {
                class: 'text-start fw-medium d-block',
            }, getValue()),
    },
    {
        accessorKey: 'icon',
        header: 'Icon',
        enableGlobalFilter: false,
        size: 50,
        cell: ({ getValue }) => {
            const iconClass = getValue();

            return iconClass
                ? h('i', { class: [iconClass, 'fs-20'] })
                : h('span', '-');
        },
    },
    {
        accessorKey: 'url',
        header: 'URL',
        enableGlobalFilter: true,
        size: 120,
        cell: ({ getValue }) =>
            h('span', {
                class: 'badge bg-light text-dark border',
            }, getValue() || '-'),
    },
    {
        accessorKey: 'route',
        header: 'Route',
        enableGlobalFilter: true,
        size: 120,
        cell: ({ getValue }) =>
            h('span', {
                class: 'badge bg-light text-dark border',
            }, getValue() || '-'),
    },
    {
        accessorKey: 'sort_order',
        header: 'Order',
        enableGlobalFilter: false,
        size: 40,
        cell: ({ getValue }) =>
            h('span', {
                class: 'badge bg-light text-dark border',
            }, getValue() ?? 0),
    },
    {
        accessorKey: 'is_active',
        header: 'Status',
        enableGlobalFilter: false,
        size: 50,
        cell: ({ getValue }) => {
            const isActive = Boolean(getValue());

            return h('span', {
                class: isActive
                    ? 'badge bg-success'
                    : 'badge bg-danger',
            }, isActive ? 'Active' : 'Inactive');
        },
    },
    {
        id: 'actions',
        header: 'Actions',
        enableGlobalFilter: false,
        size: 60,
        cell: ({ row }) => {
            const menu = row.original;

            return h('div', {
                class: 'd-flex justify-content-center gap-1',
            }, [
                h('button', {
                    class: 'btn btn-sm btn-soft-primary',
                    type: 'button',
                    onClick: () => openEditModal(menu),
                }, [
                    h('i', {
                        class: 'fa-regular fa-pen-to-square',
                    }),
                ]),

                h('button', {
                    class: 'btn btn-sm btn-danger',
                    type: 'button',
                    onClick: () => deleteMenu(menu.id),
                }, [
                    h('i', {
                        class: 'fa-solid fa-trash',
                    }),
                ]),
            ]);
        },
    },
];
</script>

<template>
    <Head title="Menus || News Portal" />

    <AppLayout>
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">

                    <div class="card-header border-bottom border-dashed d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="fa-solid fa-bars"></i>
                            &nbsp;Menu Manage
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

                    <!-- DATA TABLE -->
                    <DataTable
                        :columns="columns"
                        :rows="props.menus"
                    />

                </div>
            </div>
        </div>

        <BaseModal
            :modalValue="showModal"
            @update:modalValue="closeModal"
        >
            <MenuModal
                :menu="editingMenu"
                :parentMenus="props.parentMenus"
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
