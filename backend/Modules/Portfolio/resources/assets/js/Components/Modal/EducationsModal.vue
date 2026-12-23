
<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    education: {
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
    institution: '',
    degree: '',
    field_of_study: '',
    location: '',
    start_date: '',
    end_date: '',
    is_current: false,
    description: '',
    sort_order: 0,
    is_active: true,
});

// Load Edit Data
watch(
    () => [props.education, props.nextSortOrder],
    ([education, nextSortOrder]) => {
        form.clearErrors();

        if (education) {
            form.defaults({
                institution: education.institution ?? '',
                degree: education.degree ?? '',
                field_of_study: education.field_of_study ?? '',
                location: education.location ?? '',
                start_date: education.start_date
                    ? String(education.start_date).substring(0, 10)
                    : '',
                end_date: education.end_date
                    ? String(education.end_date).substring(0, 10)
                    : '',
                is_current: Boolean(education.is_current),
                description: education.description ?? '',
                sort_order: education.sort_order ?? 0,
                is_active: Boolean(education.is_active),
            });
        } else {
            form.defaults({
                institution: '',
                degree: '',
                field_of_study: '',
                location: '',
                start_date: '',
                end_date: '',
                is_current: false,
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
const submitEducationForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.education
                    ? 'Education updated successfully!'
                    : 'Education created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.education
                    ? 'Failed to update education!'
                    : 'Failed to create education!'
            );
        },
    };

    if (props.education) {
        form.put(
            route('educations.update', props.education.id),
            options
        );
    } else {
        form.post(
            route('educations.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitEducationForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.education
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-graduation-cap'"
                        ></i>

                        {{ props.education
                            ? 'Edit Education'
                            : 'Add New Education'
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
                <div class="modal-body education_modal_body">
                    <div class="row g-3">

                        <!-- Institution -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Institution Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.institution"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. University of Dhaka"
                                required
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.institution"
                                class="text-danger small"
                            >
                                {{ form.errors.institution }}
                            </div>
                        </div>

                        <!-- Degree -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Degree
                            </label>

                            <input
                                v-model="form.degree"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Bachelor of Science"
                                maxlength="150"
                            >

                            <div
                                v-if="form.errors.degree"
                                class="text-danger small"
                            >
                                {{ form.errors.degree }}
                            </div>
                        </div>

                        <!-- Field of Study -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Field of Study
                            </label>

                            <input
                                v-model="form.field_of_study"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Computer Science"
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.field_of_study"
                                class="text-danger small"
                            >
                                {{ form.errors.field_of_study }}
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Location
                            </label>

                            <input
                                v-model="form.location"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Dhaka, Bangladesh"
                                maxlength="255"
                            >

                            <div
                                v-if="form.errors.location"
                                class="text-danger small"
                            >
                                {{ form.errors.location }}
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Start Date
                            </label>

                            <input
                                v-model="form.start_date"
                                type="date"
                                class="form-control form-control-sm"
                            >

                            <div
                                v-if="form.errors.start_date"
                                class="text-danger small"
                            >
                                {{ form.errors.start_date }}
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-md-6">
                            <label class="form-label">
                                End Date
                            </label>

                            <input
                                v-model="form.end_date"
                                type="date"
                                class="form-control form-control-sm"
                                :disabled="form.is_current"
                            >

                            <div
                                v-if="form.errors.end_date"
                                class="text-danger small"
                            >
                                {{ form.errors.end_date }}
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
                                placeholder="Describe your academic achievements, activities and relevant information..."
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

                        <!-- Current & Active -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_current"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="education_is_current"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="education_is_current"
                                    >
                                        Currently Studying
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="education_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="education_is_active"
                                    >
                                        Is Active
                                    </label>
                                </div>

                            </div>

                            <div
                                v-if="form.errors.is_current"
                                class="text-danger small"
                            >
                                {{ form.errors.is_current }}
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
                            :class="props.education
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.education
                                ? 'Update Education'
                                : 'Save Education'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.education_modal_body {
    padding: 20px;
}
</style>
