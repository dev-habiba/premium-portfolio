<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    media: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

// Form
const form = useForm({
    category_id: null,
    file: null,
    alt_text: '',
    caption: '',
    is_public: false,
});

// Close Modal
const closeModal = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

// Watch Media for Edit/Create
watch(
    () => props.media,
    (media) => {
        if (media) {
            form.category_id = media.category_id ?? null;
            form.file = null;
            form.alt_text = media.alt_text ?? '';
            form.caption = media.caption ?? '';
            form.is_public = Boolean(media.is_public);
        } else {
            form.reset();
            form.is_public = false;
        }

        form.clearErrors();
    },
    { immediate: true }
);

// File Change
const handleFileChange = (event) => {
    form.file = event.target.files[0] ?? null;
};

// Submit Form
const submitMediaForm = () => {
    const submitOptions = {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.media
                    ? 'Media updated successfully!'
                    : 'Media uploaded successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.media
                    ? 'Failed to update media!'
                    : 'Failed to upload media!'
            );
        },
    };

    form.transform(data => ({
        ...data,
        category_id: data.category_id || null,
        is_public: Boolean(data.is_public),
    }));

    if (props.media) {
        form
            .transform(data => ({
                ...data,
                _method: 'put',
                category_id: data.category_id || null,
                is_public: Boolean(data.is_public),
            }))
            .post(
                route('media.update', props.media.id),
                submitOptions
            );
    } else {
        form.post(
            route('media.store'),
            submitOptions
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitMediaForm">

                <!-- Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i :class="props.media
                            ? 'fa-solid fa-pen'
                            : 'fa-solid fa-cloud-arrow-up'">
                        </i>

                        {{ props.media
                            ? 'Edit Media'
                            : 'Upload New Media' }}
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

                        <!-- Category -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Media Category
                            </label>

                            <select
                                v-model="form.category_id"
                                class="form-select form-select-sm"
                            >
                                <option :value="null">
                                    Select Category
                                </option>

                                <option
                                    v-for="category in props.categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>

                            <div
                                v-if="form.errors.category_id"
                                class="text-danger small"
                            >
                                {{ form.errors.category_id }}
                            </div>
                        </div>

                        <!-- File Upload -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Upload File

                                <span
                                    v-if="!props.media"
                                    class="text-danger"
                                >*</span>
                            </label>

                            <input
                                type="file"
                                class="form-control form-control-sm"
                                @change="handleFileChange"
                                :required="!props.media"
                            >

                            <div
                                v-if="form.errors.file"
                                class="text-danger small"
                            >
                                {{ form.errors.file }}
                            </div>

                            <small
                                v-if="props.media"
                                class="text-muted"
                            >
                                Leave empty to keep the existing file.
                            </small>
                        </div>

                        <!-- Current File -->
                        <div
                            v-if="props.media"
                            class="col-md-12"
                        >
                            <div class="alert alert-light border mb-0">
                                <strong>Current File:</strong>
                                {{ props.media.original_name }}
                            </div>
                        </div>

                        <!-- Alt Text -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Alt Text
                            </label>

                            <input
                                v-model="form.alt_text"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="Enter image alt text"
                            >

                            <div
                                v-if="form.errors.alt_text"
                                class="text-danger small"
                            >
                                {{ form.errors.alt_text }}
                            </div>
                        </div>

                        <!-- Caption -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Caption
                            </label>

                            <textarea
                                v-model="form.caption"
                                class="form-control form-control-sm"
                                rows="4"
                                placeholder="Enter media caption"
                            ></textarea>

                            <div
                                v-if="form.errors.caption"
                                class="text-danger small"
                            >
                                {{ form.errors.caption }}
                            </div>
                        </div>

                        <!-- Visibility -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_public"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="media_is_public"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="media_is_public"
                                    >
                                        Is Public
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
                        <i :class="props.media
                            ? 'fa-regular fa-pen-to-square'
                            : 'fa-solid fa-cloud-arrow-up'">
                        </i>

                        &nbsp;{{ props.media
                            ? 'Update Media'
                            : 'Upload Media' }}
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