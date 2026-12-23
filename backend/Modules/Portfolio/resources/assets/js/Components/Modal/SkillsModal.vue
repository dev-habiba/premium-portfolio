
<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    skill: {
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
    category: '',
    icon: '',
    proficiency: null,
    sort_order: 0,
    is_featured: false,
    is_active: true,
});

// Load Edit Data
watch(
    () => [props.skill, props.nextSortOrder],
    ([skill, nextSortOrder]) => {
        form.clearErrors();

        if (skill) {
            form.defaults({
                name: skill.name ?? '',
                category: skill.category ?? '',
                icon: skill.icon ?? '',
                proficiency: skill.proficiency ?? null,
                sort_order: skill.sort_order ?? 0,
                is_featured: Boolean(skill.is_featured),
                is_active: Boolean(skill.is_active),
            });
        } else {
            form.defaults({
                name: '',
                category: '',
                icon: '',
                proficiency: null,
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
const submitSkillForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.skill
                    ? 'Skill updated successfully!'
                    : 'Skill created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.skill
                    ? 'Failed to update skill!'
                    : 'Failed to create skill!'
            );
        },
    };

    if (props.skill) {
        form.put(
            route('skills.update', props.skill.id),
            options
        );
    } else {
        form.post(
            route('skills.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitSkillForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.skill
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-code'"
                        ></i>

                        {{ props.skill
                            ? 'Edit Skill'
                            : 'Add New Skill'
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
                <div class="modal-body skill_modal_body">
                    <div class="row g-3">

                        <!-- Skill Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Skill Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Laravel"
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

                        <!-- Category -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Category
                            </label>

                            <input
                                v-model="form.category"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Backend"
                                maxlength="100"
                            >

                            <div
                                v-if="form.errors.category"
                                class="text-danger small"
                            >
                                {{ form.errors.category }}
                            </div>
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
                                placeholder="e.g. fa-brands fa-laravel"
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

                        <!-- Proficiency -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Proficiency (%)
                            </label>

                            <input
                                v-model.number="form.proficiency"
                                type="number"
                                class="form-control form-control-sm"
                                placeholder="e.g. 85"
                                min="0"
                                max="100"
                            >

                            <div
                                v-if="form.errors.proficiency"
                                class="text-danger small"
                            >
                                {{ form.errors.proficiency }}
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
                                        id="skill_is_featured"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="skill_is_featured"
                                    >
                                        Is Featured
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="skill_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="skill_is_active"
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
                            :class="props.skill
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.skill
                                ? 'Update Skill'
                                : 'Save Skill'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.skill_modal_body {
    padding: 20px;
}
</style>
