<script setup>
import { watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    category: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

// Get next display order
const nextOrder = computed(() => {
    const orders = props.categories
        .map(category => Number(category.sort_order))
        .filter(order => Number.isFinite(order));

    return orders.length
        ? Math.max(...orders) + 1
        : 1;
});

// Form
const form = useForm({
    name: '',
    description: '',
    sort_order: 1,
    is_active: true,
});

// Close Modal
const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

// Watch Category for Edit/Create
watch(
    () => props.category,
    (category) => {
        if (category) {
            form.name = category.name ?? '';
            form.description = category.description ?? '';
            form.sort_order = category.sort_order ?? 1;
            form.is_active = Boolean(category.is_active);
        } else {
            form.reset();
            form.sort_order = nextOrder.value;
        }

        form.clearErrors();
    },
    { immediate: true }
);

// Submit Form
const submitCategoryForm = () => {
    const submitOptions = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.category
                    ? 'Media category updated successfully!'
                    : 'Media category created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.category
                    ? 'Failed to update media category!'
                    : 'Failed to create media category!'
            );
        },
    };

    form.transform(data => ({
        ...data,
        sort_order: Number(data.sort_order),
        is_active: Boolean(data.is_active),
    }));

    if (props.category) {
        form.put(
            route('media_category.update', props.category.id),
            submitOptions
        );
    } else {
        form.post(
            route('media_category.store'),
            submitOptions
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitCategoryForm">

                <!-- Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i :class="props.category
                            ? 'fa-solid fa-pen'
                            : 'fa-solid fa-folder-plus'">
                        </i>

                        {{ props.category
                            ? 'Edit Media Category'
                            : 'Add New Media Category' }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                        aria-label="Close"
                    ></button>
                </div>

                <!-- Body -->
                <div class="modal-body menu_modal_body">
                    <div class="row g-3">

                        <!-- Category Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Category Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Portfolio Images"
                                required
                            >

                            <div
                                v-if="form.errors.name"
                                class="text-danger small"
                            >
                                {{ form.errors.name }}
                            </div>
                        </div>

                        <!-- Display Order -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Display Order
                            </label>

                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
                                class="form-control form-control-sm"
                            >

                            <div
                                v-if="form.errors.sort_order"
                                class="text-danger small"
                            >
                                {{ form.errors.sort_order }}
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                v-model="form.description"
                                class="form-control form-control-sm"
                                rows="4"
                                placeholder="Enter category description"
                            ></textarea>

                            <div
                                v-if="form.errors.description"
                                class="text-danger small"
                            >
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="media_category_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="media_category_is_active"
                                    >
                                        Is Active
                                    </label>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer me-1">

                    <button
                        type="button"
                        class="btn btn-danger btn-sm bg-gradient customs_btn"
                        @click="closeModal"
                        :disabled="form.processing"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        &nbsp;Close
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary btn-sm bg-gradient customs_btn"
                        :disabled="form.processing"
                    >
                        <i :class="props.category
                            ? 'fa-regular fa-pen-to-square'
                            : 'fa-regular fa-floppy-disk'">
                        </i>

                        &nbsp;{{ props.category
                            ? 'Update Category'
                            : 'Save Category' }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>


<style scoped>
.menu_modal_body {
    padding: 20px;
}
</style>
