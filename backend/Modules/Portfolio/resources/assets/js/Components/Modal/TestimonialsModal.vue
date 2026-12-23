
<script setup>
import { watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    testimonial: {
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
    client_name: '',
    client_position: '',
    company_name: '',
    client_image_id: null,
    content: '',
    rating: null,
    sort_order: 0,
    is_featured: false,
    is_active: true,
});

// Selected Image
const selectedImage = computed(() => {
    return props.media.find(
        item => Number(item.id) === Number(form.client_image_id)
    );
});

// Load Edit Data
watch(
    () => [props.testimonial, props.nextSortOrder],
    ([testimonial, nextSortOrder]) => {
        form.clearErrors();

        if (testimonial) {
            form.defaults({
                client_name: testimonial.client_name ?? '',
                client_position: testimonial.client_position ?? '',
                company_name: testimonial.company_name ?? '',
                client_image_id: testimonial.client_image_id ?? null,
                content: testimonial.content ?? '',
                rating: testimonial.rating ?? null,
                sort_order: testimonial.sort_order ?? 0,
                is_featured: Boolean(testimonial.is_featured),
                is_active: Boolean(testimonial.is_active),
            });
        } else {
            form.defaults({
                client_name: '',
                client_position: '',
                company_name: '',
                client_image_id: null,
                content: '',
                rating: null,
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
const submitTestimonialForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.testimonial
                    ? 'Testimonial updated successfully!'
                    : 'Testimonial created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.testimonial
                    ? 'Failed to update testimonial!'
                    : 'Failed to create testimonial!'
            );
        },
    };

    if (props.testimonial) {
        form.put(
            route('testimonials.update', props.testimonial.id),
            options
        );
    } else {
        form.post(
            route('testimonials.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitTestimonialForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.testimonial
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-comments'"
                        ></i>

                        {{ props.testimonial
                            ? 'Edit Testimonial'
                            : 'Add New Testimonial'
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
                <div class="modal-body testimonial_modal_body">
                    <div class="row g-3">

                        <!-- Client Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Client Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.client_name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. John Smith"
                                required
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.client_name"
                                class="text-danger small"
                            >
                                {{ form.errors.client_name }}
                            </div>
                        </div>

                        <!-- Client Position -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Client Position
                            </label>

                            <input
                                v-model="form.client_position"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. CEO, Project Manager"
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.client_position"
                                class="text-danger small"
                            >
                                {{ form.errors.client_position }}
                            </div>
                        </div>

                        <!-- Company Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Company Name
                            </label>

                            <input
                                v-model="form.company_name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. ABC Technologies"
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.company_name"
                                class="text-danger small"
                            >
                                {{ form.errors.company_name }}
                            </div>
                        </div>

                        <!-- Client Image -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Client Image
                            </label>

                            <select
                                v-model="form.client_image_id"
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
                                v-if="form.errors.client_image_id"
                                class="text-danger small"
                            >
                                {{ form.errors.client_image_id }}
                            </div>

                            <div
                                v-if="selectedImage"
                                class="mt-2"
                            >
                                <img
                                    :src="selectedImage.url"
                                    :alt="selectedImage.alt_text || 'Client Image'"
                                    class="testimonial_image_preview"
                                >
                            </div>
                        </div>

                        <!-- Testimonial Content -->
                        <div class="col-12">
                            <label class="form-label">
                                Testimonial Content
                                <span class="text-danger">*</span>
                            </label>

                            <textarea
                                v-model="form.content"
                                class="form-control form-control-sm"
                                rows="4"
                                placeholder="Write client testimonial..."
                                required
                            ></textarea>

                            <div
                                v-if="form.errors.content"
                                class="text-danger small"
                            >
                                {{ form.errors.content }}
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Rating
                            </label>

                            <select
                                v-model.number="form.rating"
                                class="form-select form-select-sm"
                            >
                                <option :value="null">
                                    No Rating
                                </option>

                                <option :value="1">1 Star</option>
                                <option :value="2">2 Stars</option>
                                <option :value="3">3 Stars</option>
                                <option :value="4">4 Stars</option>
                                <option :value="5">5 Stars</option>
                            </select>

                            <div
                                v-if="form.errors.rating"
                                class="text-danger small"
                            >
                                {{ form.errors.rating }}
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
                                        id="testimonial_is_featured"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="testimonial_is_featured"
                                    >
                                        Is Featured
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="testimonial_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="testimonial_is_active"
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
                            :class="props.testimonial
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.testimonial
                                ? 'Update Testimonial'
                                : 'Save Testimonial'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.testimonial_modal_body {
    padding: 20px;
}

.testimonial_image_preview {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 50%;
    border: 1px solid #ddd;
}
</style>
