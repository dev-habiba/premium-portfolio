
<script setup>
import { watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    service: {
        type: Object,
        default: null,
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

const emit = defineEmits(['close']);

const form = useForm({
    title: '',
    slug: '',
    icon: '',
    image_id: null,
    short_description: '',
    description: '',
    price: '',
    duration: '',
    sort_order: 0,
    is_featured: false,
    is_active: true,
});

// Selected Image
const selectedImage = computed(() => {
    if (!form.image_id) return null;

    return props.media.find(
        item => Number(item.id) === Number(form.image_id)
    ) || null;
});

// Load Edit Data
watch(
    () => [props.service, props.nextSortOrder],
    ([service, nextSortOrder]) => {
        form.clearErrors();

        if (service) {
            form.defaults({
                title: service.title ?? '',
                slug: service.slug ?? '',
                icon: service.icon ?? '',
                image_id: service.image_id ?? null,
                short_description: service.short_description ?? '',
                description: service.description ?? '',
                price: service.price ?? '',
                duration: service.duration ?? '',
                sort_order: service.sort_order ?? 0,
                is_featured: Boolean(service.is_featured),
                is_active: Boolean(service.is_active),
            });
        } else {
            form.defaults({
                title: '',
                slug: '',
                icon: '',
                image_id: null,
                short_description: '',
                description: '',
                price: '',
                duration: '',
                sort_order: nextSortOrder,
                is_featured: false,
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
const submitServiceForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.service
                    ? 'Service updated successfully!'
                    : 'Service created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.service
                    ? 'Failed to update service!'
                    : 'Failed to create service!'
            );
        },
    };

    if (props.service) {
        form.put(
            route('services.update', props.service.id),
            options
        );
    } else {
        form.post(
            route('services.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitServiceForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.service
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-briefcase'"
                        ></i>

                        {{ props.service
                            ? 'Edit Service'
                            : 'Add New Service'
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
                <div class="modal-body service_modal_body">
                    <div class="row g-3">

                        <!-- Service Title -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Service Title
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Web Development"
                                required
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.title"
                                class="text-danger small"
                            >
                                {{ form.errors.title }}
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
                                maxlength="220"
                            >

                            <div
                                v-if="form.errors.slug"
                                class="text-danger small"
                            >
                                {{ form.errors.slug }}
                            </div>

                            <small class="text-muted">
                                Leave empty to generate automatically.
                            </small>
                        </div>

                        <!-- Icon -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Icon Class
                            </label>

                            <input
                                v-model="form.icon"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. fa-solid fa-code"
                                maxlength="255"
                            >

                            <div
                                v-if="form.errors.icon"
                                class="text-danger small"
                            >
                                {{ form.errors.icon }}
                            </div>

                            <small class="text-muted">
                                Font Awesome icon class ব্যবহার করতে পারো।
                            </small>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Service Image
                            </label>

                            <select
                                v-model="form.image_id"
                                class="form-select form-select-sm"
                            >
                                <option :value="null">
                                    Select Image
                                </option>

                                <option
                                    v-for="item in props.media"
                                    :key="item.id"
                                    :value="item.id"
                                >
                                    {{ item.original_name }}
                                </option>
                            </select>

                            <div
                                v-if="form.errors.image_id"
                                class="text-danger small"
                            >
                                {{ form.errors.image_id }}
                            </div>

                            <!-- Image Preview -->
                            <div
                                v-if="selectedImage"
                                class="mt-2"
                            >
                                <img
                                    :src="selectedImage.url"
                                    :alt="selectedImage.alt_text || selectedImage.original_name"
                                    class="service_image_preview"
                                >
                            </div>
                        </div>

                        <!-- Short Description -->
                        <div class="col-12">
                            <label class="form-label">
                                Short Description
                            </label>

                            <textarea
                                v-model="form.short_description"
                                class="form-control form-control-sm"
                                rows="2"
                                placeholder="Write a short description..."
                            ></textarea>

                            <div
                                v-if="form.errors.short_description"
                                class="text-danger small"
                            >
                                {{ form.errors.short_description }}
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
                                placeholder="Write service details..."
                            ></textarea>

                            <div
                                v-if="form.errors.description"
                                class="text-danger small"
                            >
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Price
                            </label>

                            <input
                                v-model="form.price"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Starting from $100"
                                maxlength="255"
                            >

                            <div
                                v-if="form.errors.price"
                                class="text-danger small"
                            >
                                {{ form.errors.price }}
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Duration
                            </label>

                            <input
                                v-model="form.duration"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. 2-3 Weeks"
                                maxlength="255"
                            >

                            <div
                                v-if="form.errors.duration"
                                class="text-danger small"
                            >
                                {{ form.errors.duration }}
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

                        <!-- Featured & Active -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_featured"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="service_is_featured"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="service_is_featured"
                                    >
                                        Is Featured
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="service_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="service_is_active"
                                    >
                                        Is Active
                                    </label>
                                </div>

                            </div>

                            <div
                                v-if="form.errors.is_featured"
                                class="text-danger small"
                            >
                                {{ form.errors.is_featured }}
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
                            :class="props.service
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.service
                                ? 'Update Service'
                                : 'Save Service'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.service_modal_body {
    padding: 20px;
}

.service_image_preview {
    width: 100px;
    height: 80px;
    object-fit: cover;
    border: 1px solid #ddd;
    border-radius: 5px;
}
</style>
