
<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    category: {
        type: Object,
        default: null,
    },
    nextSortOrder: {
        type: Number,
        default: 1,
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    name: '',
    description: '',
    sort_order: 0,
    is_active: true,
});

// Load Edit Data
// Load Edit Data
watch(
    () => [props.category, props.nextSortOrder],
    ([category, nextSortOrder]) => {
        form.clearErrors();

        if (category) {
            form.defaults({
                name: category.name ?? '',
                description: category.description ?? '',
                sort_order: category.sort_order ?? 0,
                is_active: Boolean(category.is_active),
            });
        } else {
            form.defaults({
                name: '',
                description: '',
                sort_order: nextSortOrder,
                is_active: true,
            });
        }

        form.reset();
    },
    { immediate: true }
);

// Close Modal
const closeModal = () => {
    form.reset();
    form.clearErrors();

    emit('close');
};

// Submit Form
const submitCategoryForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.category
                    ? 'Project category updated successfully!'
                    : 'Project category created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.category
                    ? 'Failed to update project category!'
                    : 'Failed to create project category!'
            );
        },
    };

    if (props.category) {
        form.put(
            route('project_categories.update', props.category.id),
            options
        );
    } else {
        form.post(
            route('project_categories.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitCategoryForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.category
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-layer-group'"
                        ></i>

                        {{ props.category
                            ? 'Edit Project Category'
                            : 'Add New Project Category'
                        }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                        aria-label="Close"
                    ></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body project_category_modal_body">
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
                                placeholder="e.g. Web Development"
                                required
                                maxlength="150"
                            >

                            <div
                                v-if="form.errors.name"
                                class="text-danger small"
                            >
                                {{ form.errors.name }}
                            </div>
                        </div>

                        <!-- Sort Order -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Sort Order
                            </label>

                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
                                class="form-control form-control-sm"
                                placeholder="e.g. 1"
                            >

                            <div
                                v-if="form.errors.sort_order"
                                class="text-danger small"
                            >
                                {{ form.errors.sort_order }}
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                v-model="form.description"
                                class="form-control form-control-sm"
                                rows="3"
                                placeholder="Enter category description"
                            ></textarea>

                            <div
                                v-if="form.errors.description"
                                class="text-danger small"
                            >
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- Active Status -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="is_active"
                                    >
                                        Is Active
                                    </label>
                                </div>

                            </div>

                            <div
                                v-if="form.errors.is_active"
                                class="text-danger small"
                            >
                                {{ form.errors.is_active }}
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Modal Footer -->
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
                        <i
                            :class="props.category
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.category
                                ? 'Update Category'
                                : 'Save Category'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.project_category_modal_body {
    padding: 20px;
}
</style>
