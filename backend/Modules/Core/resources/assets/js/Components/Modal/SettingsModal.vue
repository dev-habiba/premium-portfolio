
<script setup>
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    setting: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);

const imagePreview = ref(null);
const imageInput = ref(null);
const objectUrl = ref(null);

const form = useForm({
    group_name: '',
    setting_key: '',
    setting_value: '',
    image: null,
    type: 'string',
    label: '',
    description: '',
    is_public: 0,
});

const isImageType = computed(() => form.type === 'image');

const existingImageUrl = computed(() => {
    const path = props.setting?.setting_value;

    if (!path || props.setting?.type !== 'image') {
        return null;
    }

    if (/^(https?:\/\/|\/)/i.test(path)) {
        return path;
    }

    return `/storage/${path}`;
});

const clearObjectUrl = () => {
    if (objectUrl.value) {
        URL.revokeObjectURL(objectUrl.value);
        objectUrl.value = null;
    }
};

const resetImage = () => {
    clearObjectUrl();
    imagePreview.value = null;
    form.image = null;

    if (imageInput.value) {
        imageInput.value.value = '';
    }
};

const handleImageChange = (event) => {
    const file = event.target.files?.[0];

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        toast.error('Please select a valid image file!');
        event.target.value = '';
        return;
    }

    resetImage();

    form.image = file;
    objectUrl.value = URL.createObjectURL(file);
    imagePreview.value = objectUrl.value;
};

const closeModal = () => {
    resetImage();
    form.reset();
    form.clearErrors();

    emit('close');
};

// Load Edit Data
watch(
    () => props.setting,
    (setting) => {
        resetImage();

        if (setting) {
            form.group_name = setting.group_name ?? '';
            form.setting_key = setting.setting_key ?? '';
            form.setting_value = setting.setting_value ?? '';
            form.type = setting.type ?? 'string';
            form.label = setting.label ?? '';
            form.description = setting.description ?? '';
            form.is_public = setting.is_public ? 1 : 0;
        } else {
            form.reset();
        }

        form.clearErrors();
    },
    { immediate: true }
);

// Submit Form
const submitSettingForm = () => {
    const options = {
        preserveScroll: true,
        forceFormData: true,

        onSuccess: () => {
            toast.success(
                props.setting
                    ? 'Setting updated successfully!'
                    : 'Setting created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.setting
                    ? 'Failed to update setting!'
                    : 'Failed to create setting!'
            );
        },
    };

    if (props.setting) {
        form.put(
            route('settings.update', props.setting.id),
            options
        );
    } else {
        form.post(route('settings.store'), options);
    }
};

onBeforeUnmount(() => {
    clearObjectUrl();
});
</script>

<template>
    <div class="modal-dialog modal-lg">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitSettingForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i :class="props.setting
                            ? 'fa-solid fa-pen'
                            : 'fa-solid fa-gears'">
                        </i>
                        {{ props.setting ? 'Edit Setting' : 'Add New Setting' }}
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        @click="closeModal"
                        aria-label="Close"
                    ></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body settings_modal_body">
                    <div class="row g-3">

                        <!-- Group Name -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Group Name <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.group_name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. general"
                                required
                            >

                            <div v-if="form.errors.group_name" class="text-danger small">
                                {{ form.errors.group_name }}
                            </div>
                        </div>

                        <!-- Setting Key -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Setting Key <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.setting_key"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. site_logo"
                                required
                            >

                            <div v-if="form.errors.setting_key" class="text-danger small">
                                {{ form.errors.setting_key }}
                            </div>
                        </div>

                        <!-- Setting Value -->
                        <div class="col-md-6">
                            <label class="form-label">Setting Value</label>

                            <!-- Image Upload -->
                            <div v-if="isImageType" class="image-upload-wrapper">

                                <div
                                    v-if="imagePreview || existingImageUrl"
                                    class="image-preview-box mb-2"
                                >
                                    <img
                                        :src="imagePreview || existingImageUrl"
                                        alt="Setting image preview"
                                        class="setting-image-preview"
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger remove-image-btn"
                                        @click="resetImage"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>

                                <input
                                    ref="imageInput"
                                    type="file"
                                    class="form-control form-control-sm"
                                    accept="image/*"
                                    @change="handleImageChange"
                                >

                                <small class="text-muted d-block mt-1">
                                    Select an image to upload.
                                </small>

                                <div v-if="form.errors.image" class="text-danger small">
                                    {{ form.errors.image }}
                                </div>
                            </div>

                            <!-- Normal Setting Value -->
                            <textarea
                                v-else
                                v-model="form.setting_value"
                                class="form-control form-control-sm"
                                rows="3"
                                placeholder="Enter setting value"
                            ></textarea>

                            <div v-if="form.errors.setting_value" class="text-danger small">
                                {{ form.errors.setting_value }}
                            </div>
                        </div>

                        <!-- Type -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Type <span class="text-danger">*</span>
                            </label>

                            <select
                                v-model="form.type"
                                class="form-select form-select-sm"
                                required
                            >
                                <option value="string">String</option>
                                <option value="text">Text</option>
                                <option value="number">Number</option>
                                <option value="boolean">Boolean</option>
                                <option value="json">JSON</option>
                                <option value="array">Array</option>
                                <option value="email">Email</option>
                                <option value="url">URL</option>
                                <option value="image">Image</option>
                            </select>

                            <div v-if="form.errors.type" class="text-danger small">
                                {{ form.errors.type }}
                            </div>
                        </div>

                        <!-- Label -->
                        <div class="col-md-6">
                            <label class="form-label">Label</label>

                            <input
                                v-model="form.label"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Website Logo"
                            >

                            <div v-if="form.errors.label" class="text-danger small">
                                {{ form.errors.label }}
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-6">
                            <label class="form-label">Description</label>

                            <textarea
                                v-model="form.description"
                                class="form-control form-control-sm"
                                rows="2"
                                placeholder="Enter setting description"
                            ></textarea>

                            <div v-if="form.errors.description" class="text-danger small">
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- Public Visibility -->
                        <div class="col-12 mt-3">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">
                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_public"
                                        :true-value="1"
                                        :false-value="0"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_public"
                                    >

                                    <label class="form-check-label fw-medium" for="is_public">
                                        Is Public
                                    </label>
                                </div>
                            </div>

                            <div v-if="form.errors.is_public" class="text-danger small">
                                {{ form.errors.is_public }}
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
                    >
                        <i class="fa-solid fa-xmark"></i>&nbsp;Close
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary btn-sm bg-gradient customs_btn"
                        :disabled="form.processing"
                    >
                        <i :class="props.setting
                            ? 'fa-regular fa-pen-to-square'
                            : 'fa-regular fa-floppy-disk'">
                        </i>

                        &nbsp;{{ props.setting ? 'Update Setting' : 'Save Setting' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.settings_modal_body {
    padding: 20px;
}

.image-preview-box {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
    border: 1px dashed #ced4da;
    border-radius: 6px;
    background: #f8f9fa;
    min-width: 120px;
    min-height: 100px;
}

.setting-image-preview {
    display: block;
    max-width: 220px;
    max-height: 130px;
    object-fit: contain;
}

.remove-image-btn {
    position: absolute;
    top: 3px;
    right: 3px;
    padding: 2px 6px;
}
</style>
