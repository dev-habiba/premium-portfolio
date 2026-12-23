<script setup>
import { ref, h } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import AppLayout from '../Layouts/AppLayout.vue';
import BaseModal from '@/shared/components/modal/BaseModal.vue';
import MediaModal from '../Components/Modal/MediaModal.vue';
import DataTable from '@/shared/Components/DataTable/DataTable.vue';

import {
    confirmDelete,
    alertSuccess,
    alertError
} from '@/shared/Helpers/sweetAlert';

const props = defineProps({
    media: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const showModal = ref(false);
const editingMedia = ref(null);

// Create Modal
const openCreateModal = () => {
    editingMedia.value = null;
    showModal.value = true;
};

// Edit Modal
const openEditModal = (media) => {
    editingMedia.value = { ...media };
    showModal.value = true;
};

// Close Modal
const closeModal = () => {
    showModal.value = false;
    editingMedia.value = null;
};

// Format File Size
const formatFileSize = (bytes) => {
    if (!bytes) return '0 B';

    const units = ['B', 'KB', 'MB', 'GB'];
    const index = Math.floor(Math.log(bytes) / Math.log(1024));

    return `${(bytes / Math.pow(1024, index)).toFixed(2)} ${units[index]}`;
};

// Delete Media
const deleteMedia = async (id) => {
    const confirmed = await confirmDelete(
        'Are you sure?',
        'This media file will be permanently deleted!'
    );

    if (!confirmed) return;

    router.delete(route('media.destroy', id), {
        preserveScroll: true,

        onSuccess: () => {
            alertSuccess('Media deleted successfully!');
        },

        onError: () => {
            alertError('Failed to delete media!');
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
        id: 'preview',
        header: 'Preview',
        enableGlobalFilter: false,
        size: 70,
        cell: ({ row }) => {
            const media = row.original;

            if (media.mime_type?.startsWith('image/')) {
                return h('img', {
                    src: `/storage/${media.file_path}`,
                    alt: media.alt_text || media.original_name,
                    class: 'rounded border',
                    style: 'width:50px;height:45px;object-fit:cover;',
                });
            }

            return h('i', {
                class: 'fa-solid fa-file fs-3 text-secondary',
            });
        },
    },
    {
        accessorKey: 'original_name',
        header: 'File Name',
        enableSorting: true,
        enableGlobalFilter: true,
        cell: ({ getValue }) =>
            h('span', {
                class: 'text-start fw-medium d-block',
                title: getValue() || '',
            }, getValue() || '-'),
    },
    {
        id: 'category',
        header: 'Category',
        enableGlobalFilter: true,
        cell: ({ row }) =>
            h('span', {
                class: 'badge bg-light text-dark border',
            }, row.original.category?.name || '-'),
    },
    {
        accessorKey: 'mime_type',
        header: 'File Type',
        enableGlobalFilter: true,
        cell: ({ getValue }) =>
            h('span', {
                class: 'badge bg-light text-dark border',
            }, getValue() || '-'),
    },
    {
        accessorKey: 'file_size',
        header: 'File Size',
        enableGlobalFilter: false,
        cell: ({ getValue }) =>
            h('span', {
                class: 'text-nowrap',
            }, formatFileSize(getValue())),
    },
    {
        accessorKey: 'is_public',
        header: 'Visibility',
        enableGlobalFilter: false,
        size: 70,
        cell: ({ getValue }) => {
            const isPublic = Boolean(getValue());

            return h('span', {
                class: isPublic
                    ? 'badge bg-success'
                    : 'badge bg-secondary',
            }, isPublic ? 'Public' : 'Private');
        },
    },
    {
        id: 'actions',
        header: 'Actions',
        enableGlobalFilter: false,
        size: 60,
        cell: ({ row }) => {
            const media = row.original;

            return h('div', {
                class: 'd-flex justify-content-center gap-1',
            }, [
                h('button', {
                    class: 'btn btn-sm btn-soft-primary',
                    type: 'button',
                    onClick: () => openEditModal(media),
                }, [
                    h('i', {
                        class: 'fa-regular fa-pen-to-square',
                    }),
                ]),

                h('button', {
                    class: 'btn btn-sm btn-danger',
                    type: 'button',
                    onClick: () => deleteMedia(media.id),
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
    <Head title="Media Manage || Portfolio" />

    <AppLayout>
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">

                    <div class="card-header border-bottom border-dashed d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="fa-solid fa-photo-film"></i>
                            &nbsp;Media Manage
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
                        :rows="props.media"
                    />

                </div>
            </div>
        </div>

        <BaseModal
            :modalValue="showModal"
            @update:modalValue="closeModal"
        >
            <MediaModal
                :media="editingMedia"
                :categories="props.categories"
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