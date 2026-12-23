
<script setup>
import { watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    achievement: {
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
    issuer: '',
    description: '',
    achievement_date: '',
    credential_url: '',
    media_id: null,
    sort_order: 0,
    is_active: true,
});

// Selected Media
const selectedImage = computed(() => {
    return props.media.find(
        item => Number(item.id) === Number(form.media_id)
    );
});

// Load Edit Data
watch(
    () => [props.achievement, props.nextSortOrder],
    ([achievement, nextSortOrder]) => {
        form.clearErrors();

        if (achievement) {
            form.defaults({
                title: achievement.title ?? '',
                issuer: achievement.issuer ?? '',
                description: achievement.description ?? '',
                achievement_date: achievement.achievement_date
                    ? String(achievement.achievement_date).substring(0, 10)
                    : '',
                credential_url: achievement.credential_url ?? '',
                media_id: achievement.media_id ?? null,
                sort_order: achievement.sort_order ?? 0,
                is_active: Boolean(achievement.is_active),
            });
        } else {
            form.defaults({
                title: '',
                issuer: '',
                description: '',
                achievement_date: '',
                credential_url: '',
                media_id: null,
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
const submitAchievementForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.achievement
                    ? 'Achievement updated successfully!'
                    : 'Achievement created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.achievement
                    ? 'Failed to update achievement!'
                    : 'Failed to create achievement!'
            );
        },
    };

    if (props.achievement) {
        form.put(
            route('achievements.update', props.achievement.id),
            options
        );
    } else {
        form.post(
            route('achievements.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitAchievementForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.achievement
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-award'"
                        ></i>

                        {{ props.achievement
                            ? 'Edit Achievement'
                            : 'Add New Achievement'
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
                <div class="modal-body achievement_modal_body">
                    <div class="row g-3">

                        <!-- Achievement Title -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Achievement Title
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Laravel Certification"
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

                        <!-- Issuer -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Issuer
                            </label>

                            <input
                                v-model="form.issuer"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Coursera"
                                maxlength="200"
                            >

                            <div
                                v-if="form.errors.issuer"
                                class="text-danger small"
                            >
                                {{ form.errors.issuer }}
                            </div>
                        </div>

                        <!-- Achievement Date -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Achievement Date
                            </label>

                            <input
                                v-model="form.achievement_date"
                                type="date"
                                class="form-control form-control-sm"
                            >

                            <div
                                v-if="form.errors.achievement_date"
                                class="text-danger small"
                            >
                                {{ form.errors.achievement_date }}
                            </div>
                        </div>

                        <!-- Credential URL -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Credential URL
                            </label>

                            <input
                                v-model="form.credential_url"
                                type="url"
                                class="form-control form-control-sm"
                                placeholder="https://example.com/credential"
                                maxlength="255"
                            >

                            <div
                                v-if="form.errors.credential_url"
                                class="text-danger small"
                            >
                                {{ form.errors.credential_url }}
                            </div>
                        </div>

                        <!-- Achievement Image -->
                        <div class="col-md-12">
                            <label class="form-label">
                                Achievement Image
                            </label>

                            <select
                                v-model="form.media_id"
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
                                v-if="form.errors.media_id"
                                class="text-danger small"
                            >
                                {{ form.errors.media_id }}
                            </div>

                            <!-- Image Preview -->
                            <div
                                v-if="selectedImage"
                                class="mt-2"
                            >
                                <img
                                    :src="selectedImage.url"
                                    alt="Achievement Image"
                                    class="achievement_image_preview"
                                >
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
                                placeholder="Enter achievement description"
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

                        <!-- Active Status -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_active"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="achievement_is_active"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="achievement_is_active"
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
                            :class="props.achievement
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.achievement
                                ? 'Update Achievement'
                                : 'Save Achievement'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.achievement_modal_body {
    padding: 20px;
}

.achievement_image_preview {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
    border: 1px solid #ddd;
    padding: 3px;
}
</style>
