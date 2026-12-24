
<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    blogCategory: {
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
    slug: '',
    description: '',
    sort_order: 0,
    is_active: true,
});

// Load Edit Data
watch(
    () => [props.blogCategory, props.nextSortOrder],
    ([blogCategory, nextSortOrder]) => {
        form.clearErrors();

        if (blogCategory) {
            form.defaults({
                name: blogCategory.name ?? '',
                slug: blogCategory.slug ?? '',
                description: blogCategory.description ?? '',
                sort_order: blogCategory.sort_order ?? 0,
                is_active: Boolean(blogCategory.is_active),
            });
        } else {
            form.defaults({
                name: '',
                slug: '',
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
const submitBlogCategoryForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.blogCategory
                    ? 'Blog category updated successfully!'
                    : 'Blog category created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.blogCategory
                    ? 'Failed to update blog category!'
                    : 'Failed to create blog category!'
            );
        },
    };

    if (props.blogCategory) {
        form.put(
            route('blog_categories.update', props.blogCategory.id),
            options
        );
    } else {
        form.post(
            route('blog_categories.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitBlogCategoryForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.blogCategory
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-folder-plus'"
                        ></i>

                        {{ props.blogCategory
                            ? 'Edit Blog Category'
                            : 'Add New Blog Category'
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
                <div class="modal-body blog_category_modal_body">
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

                        <!-- Slug -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Slug
                            </label>

                            <input
                                v-model="form.slug"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. web-development"
                                maxlength="180"
                            >

                            <small class="text-muted">
                                Empty রাখলে category name থেকে automatically তৈরি হবে।
                            </small>

                            <div
                                v-if="form.errors.slug"
                                class="text-danger small"
                            >
                                {{ form.errors.slug }}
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
                                rows="4"
                                placeholder="Write category description..."
                            ></textarea>

                            <div
                                v-if="form.errors.description"
                                class="text-danger small"
                            >
                                {{ form.errors.description }}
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

                        <!-- Active -->
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input
                                    v-model="form.is_active"
                                    class="form-check-input"
                                    type="checkbox"
                                    id="blog_category_is_active"
                                >

                                <label
                                    class="form-check-label fw-medium"
                                    for="blog_category_is_active"
                                >
                                    Is Active
                                </label>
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
                            :class="props.blogCategory
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.blogCategory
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
.blog_category_modal_body {
    padding: 20px;
}
</style>
