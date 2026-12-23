
<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    experience: {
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
    company_name: '',
    position: '',
    employment_type: '',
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
    () => [props.experience, props.nextSortOrder],
    ([experience, nextSortOrder]) => {
        form.clearErrors();

        if (experience) {
            form.defaults({
                company_name: experience.company_name ?? '',
                position: experience.position ?? '',
                employment_type: experience.employment_type ?? '',
                location: experience.location ?? '',
                start_date: experience.start_date
                    ? String(experience.start_date).substring(0, 10)
                    : '',
                end_date: experience.end_date
                    ? String(experience.end_date).substring(0, 10)
                    : '',
                is_current: Boolean(experience.is_current),
                description: experience.description ?? '',
                sort_order: experience.sort_order ?? 0,
                is_active: Boolean(experience.is_active),
            });
        } else {
            form.defaults({
                company_name: '',
                position: '',
                employment_type: '',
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
const submitExperienceForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.experience
                    ? 'Experience updated successfully!'
                    : 'Experience created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.experience
                    ? 'Failed to update experience!'
                    : 'Failed to create experience!'
            );
        },
    };

    if (props.experience) {
        form.put(
            route('experiences.update', props.experience.id),
            options
        );
    } else {
        form.post(
            route('experiences.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitExperienceForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.experience
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-briefcase'"
                        ></i>

                        {{ props.experience
                            ? 'Edit Experience'
                            : 'Add New Experience'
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
                <div class="modal-body experience_modal_body">
                    <div class="row g-3">

                        <!-- Company Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Company Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.company_name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. ABC Technologies"
                                required
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.company_name"
                                class="text-danger small"
                            >
                                {{ form.errors.company_name }}
                            </div>
                        </div>

                        <!-- Position -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Position / Job Title
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.position"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Software Developer"
                                required
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.position"
                                class="text-danger small"
                            >
                                {{ form.errors.position }}
                            </div>
                        </div>

                        <!-- Employment Type -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Employment Type
                            </label>

                            <select
                                v-model="form.employment_type"
                                class="form-select form-select-sm"
                            >
                                <option value="">Select Employment Type</option>
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Internship">Internship</option>
                                <option value="Freelance">Freelance</option>
                                <option value="Remote">Remote</option>
                            </select>

                            <div
                                v-if="form.errors.employment_type"
                                class="text-danger small"
                            >
                                {{ form.errors.employment_type }}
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
                                placeholder="Describe your responsibilities and achievements..."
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
                                        id="experience_is_current"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="experience_is_current"
                                    >
                                        Currently Working Here
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="experience_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="experience_is_active"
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
                            :class="props.experience
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.experience
                                ? 'Update Experience'
                                : 'Save Experience'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.experience_modal_body {
    padding: 20px;
}
</style>
