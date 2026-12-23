
<script setup>
import { ref, h } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import AppLayout from '@modules/Core/resources/assets/js/Layouts/AppLayout.vue';
import BaseModal from '@/shared/components/modal/BaseModal.vue';
import AchievementsModal from '../Components/Modal/AchievementsModal.vue';
import DataTable from '@/shared/Components/DataTable/DataTable.vue';

import {
    confirmDelete,
    alertSuccess,
    alertError
} from '@/shared/Helpers/sweetAlert';

const props = defineProps({
    achievements: {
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
const editingAchievement = ref(null);
const modalKey = ref(0);

// Create Modal
const openCreateModal = () => {
    editingAchievement.value = null;
    modalKey.value++;
    showModal.value = true;
};

// Edit Modal
const openEditModal = (achievement) => {
    editingAchievement.value = { ...achievement };
    modalKey.value++;
    showModal.value = true;
};

// Close Modal
const closeModal = () => {
    showModal.value = false;
    editingAchievement.value = null;
};

// Delete Achievement
const deleteAchievement = async (id) => {
    const confirmed = await confirmDelete(
        'Are you sure?',
        'You will not be able to recover this achievement!'
    );

    if (!confirmed) return;

    router.delete(route('achievements.destroy', id), {
        preserveScroll: true,

        onSuccess: () => {
            alertSuccess('Achievement deleted successfully.');
        },

        onError: () => {
            alertError('Failed to delete achievement.');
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
        header: 'Achievement Title',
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
        accessorKey: 'issuer',
        header: 'Issuer',
        enableSorting: true,
        enableGlobalFilter: true,
        size: 30,
        cell: ({ getValue }) => getValue() || '-',
    },

    {
        accessorKey: 'achievement_date',
        header: 'Date',
        enableSorting: true,
        enableGlobalFilter: false,
        size: 25,
        cell: ({ getValue }) => {
            const date = getValue();

            return date
                ? new Date(date).toLocaleDateString('en-GB')
                : '-';
        },
    },

    {
        accessorKey: 'credential_url',
        header: 'Credential',
        enableSorting: false,
        enableGlobalFilter: false,
        size: 25,
        cell: ({ getValue }) => {
            const url = getValue();

            return url
                ? h(
                    'a',
                    {
                        href: url,
                        target: '_blank',
                        rel: 'noopener noreferrer',
                        class: 'btn btn-sm btn-soft-info',
                        title: 'View Credential',
                    },
                    [
                        h('i', {
                            class: 'fa-solid fa-arrow-up-right-from-square',
                        }),
                    ]
                )
                : '-';
        },
    },

    {
        accessorKey: 'image_url',
        header: 'Image',
        enableGlobalFilter: false,
        size: 20,
        cell: ({ getValue }) => {
            const image = getValue();

            return image
                ? h('img', {
                    src: image,
                    alt: 'Achievement Image',
                    style: 'width:45px;height:40px;object-fit:cover;border-radius:5px;',
                })
                : '-';
        },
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
            const achievement = row.original;

            return h(
                'div',
                { class: 'd-flex justify-content-center gap-1' },
                [
                    h(
                        'button',
                        {
                            class: 'btn btn-sm btn-soft-primary',
                            type: 'button',
                            onClick: () => openEditModal(achievement),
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
                            onClick: () => deleteAchievement(achievement.id),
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
    <Head title="Achievements || Premium Portfolio" />

    <AppLayout>
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">

                    <div
                        class="card-header border-bottom border-dashed d-flex justify-content-between align-items-center"
                    >
                        <h4 class="card-title mb-0">
                            <i class="fa-solid fa-award"></i>
                            &nbsp;Achievements Manage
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
                        :rows="props.achievements"
                    />

                </div>
            </div>
        </div>

        <!-- ACHIEVEMENT MODAL -->
        <BaseModal
            :modalValue="showModal"
            @update:modalValue="closeModal"
        >
            <AchievementsModal
                :key="modalKey"
                :achievement="editingAchievement"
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
