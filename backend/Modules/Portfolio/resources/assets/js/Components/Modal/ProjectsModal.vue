
<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';

const toast = useToast();

const props = defineProps({
    project: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    media: {
        type: Array,
        default: () => [],
    },
    skills: {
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
    category_id: '',
    thumbnail_id: '',
    title: '',
    short_description: '',
    description: '',
    project_url: '',
    github_url: '',
    client_name: '',
    project_date: '',
    is_featured: false,
    status: 'draft',
    sort_order: 0,

    skills: [],
    images: [],
});

// Selected Thumbnail
const selectedThumbnail = computed(() => {
    return props.media.find(
        item => Number(item.id) === Number(form.thumbnail_id)
    ) || null;
});

// Skill Validation Errors
const skillErrors = computed(() => {
    return Object.entries(form.errors)
        .filter(([key]) => key.startsWith('skills.'))
        .map(([, error]) => error);
});

// Image Validation Errors
const imageErrors = computed(() => {
    return Object.entries(form.errors)
        .filter(([key]) => key.startsWith('images.'))
        .map(([, error]) => error);
});

// Check Skill Selected
const isSkillSelected = (skillId) => {
    return form.skills.includes(Number(skillId));
};

// Toggle Skill
const toggleSkill = (skillId) => {
    const id = Number(skillId);

    if (form.skills.includes(id)) {
        form.skills = form.skills.filter(item => item !== id);
    } else {
        form.skills.push(id);
    }

    form.clearErrors('skills');
};

// Check Image Selected
const isImageSelected = (mediaId) => {
    return form.images.some(
        image => Number(image.media_id) === Number(mediaId)
    );
};

// Add / Remove Project Image
const toggleImage = (item) => {
    const existingIndex = form.images.findIndex(
        image => Number(image.media_id) === Number(item.id)
    );

    if (existingIndex !== -1) {
        form.images.splice(existingIndex, 1);
    } else {
        form.images.push({
            media_id: Number(item.id),
            caption: '',
            sort_order: form.images.length + 1,
        });
    }

    form.clearErrors('images');
};

// Get Selected Image Details
const getSelectedMedia = (mediaId) => {
    return props.media.find(
        item => Number(item.id) === Number(mediaId)
    ) || null;
};

// Load Edit Data
watch(
    () => [props.project, props.nextSortOrder],
    ([project, nextSortOrder]) => {
        form.clearErrors();

        if (project) {
            form.defaults({
                category_id: project.category_id ?? '',
                thumbnail_id: project.thumbnail_id ?? '',
                title: project.title ?? '',
                short_description: project.short_description ?? '',
                description: project.description ?? '',
                project_url: project.project_url ?? '',
                github_url: project.github_url ?? '',
                client_name: project.client_name ?? '',
                project_date: project.project_date
                    ? String(project.project_date).substring(0, 10)
                    : '',
                is_featured: Boolean(project.is_featured),
                status: project.status ?? 'draft',
                sort_order: project.sort_order ?? 0,

                skills: (project.skills || []).map(
                    skill => Number(skill.id)
                ),

                images: (project.images || []).map(image => ({
                    media_id: Number(image.media_id),
                    caption: image.caption ?? '',
                    sort_order: image.sort_order ?? 0,
                })),
            });
        } else {
            form.defaults({
                category_id: '',
                thumbnail_id: '',
                title: '',
                short_description: '',
                description: '',
                project_url: '',
                github_url: '',
                client_name: '',
                project_date: '',
                is_featured: false,
                status: 'draft',
                sort_order: nextSortOrder,

                skills: [],
                images: [],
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
const submitProjectForm = () => {
    const options = {
        preserveScroll: true,

        onSuccess: () => {
            toast.success(
                props.project
                    ? 'Project updated successfully!'
                    : 'Project created successfully!'
            );

            closeModal();
        },

        onError: () => {
            toast.error(
                props.project
                    ? 'Failed to update project!'
                    : 'Failed to create project!'
            );
        },
    };

    if (props.project) {
        form.put(
            route('projects.update', props.project.id),
            options
        );
    } else {
        form.post(
            route('projects.store'),
            options
        );
    }
};
</script>

<template>
    <div class="modal-dialog modal-xl">
        <div class="modal-content customs_modal_content">

            <form @submit.prevent="submitProjectForm">

                <!-- Modal Header -->
                <div class="modal-header customs_modal_header bg-gradient">
                    <h4 class="modal-title">
                        <i
                            :class="props.project
                                ? 'fa-solid fa-pen'
                                : 'fa-solid fa-diagram-project'"
                        ></i>

                        {{ props.project
                            ? 'Edit Project'
                            : 'Add New Project'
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
                <div class="modal-body project_modal_body">
                    <div class="row g-3">

                        <!-- Project Title -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Project Title
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. Premium Portfolio Website"
                                maxlength="200"
                                required
                            >

                            <div v-if="form.errors.title" class="text-danger small">
                                {{ form.errors.title }}
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label class="form-label">Project Category</label>

                            <select
                                v-model="form.category_id"
                                class="form-select form-select-sm"
                            >
                                <option value="">Select Category</option>

                                <option
                                    v-for="category in props.categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>

                            <div v-if="form.errors.category_id" class="text-danger small">
                                {{ form.errors.category_id }}
                            </div>
                        </div>

                        <!-- Thumbnail -->
                        <div class="col-md-6">
                            <label class="form-label">Project Thumbnail</label>

                            <select
                                v-model="form.thumbnail_id"
                                class="form-select form-select-sm"
                            >
                                <option value="">No Thumbnail</option>

                                <option
                                    v-for="item in props.media"
                                    :key="item.id"
                                    :value="item.id"
                                >
                                    {{ item.original_name }}
                                </option>
                            </select>

                            <div v-if="form.errors.thumbnail_id" class="text-danger small">
                                {{ form.errors.thumbnail_id }}
                            </div>

                            <div
                                v-if="selectedThumbnail"
                                class="mt-2"
                            >
                                <img
                                    :src="selectedThumbnail.url"
                                    alt="Project thumbnail preview"
                                    class="thumbnail_preview"
                                >
                            </div>
                        </div>

                        <!-- Client Name -->
                        <div class="col-md-6">
                            <label class="form-label">Client Name</label>

                            <input
                                v-model="form.client_name"
                                type="text"
                                class="form-control form-control-sm"
                                placeholder="e.g. ABC Company"
                            >

                            <div v-if="form.errors.client_name" class="text-danger small">
                                {{ form.errors.client_name }}
                            </div>
                        </div>

                        <!-- Short Description -->
                        <div class="col-12">
                            <label class="form-label">Short Description</label>

                            <textarea
                                v-model="form.short_description"
                                class="form-control form-control-sm"
                                rows="2"
                                maxlength="500"
                                placeholder="Write a short project summary"
                            ></textarea>

                            <div v-if="form.errors.short_description" class="text-danger small">
                                {{ form.errors.short_description }}
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="form-label">Description</label>

                            <textarea
                                v-model="form.description"
                                class="form-control form-control-sm"
                                rows="4"
                                placeholder="Write project details"
                            ></textarea>

                            <div v-if="form.errors.description" class="text-danger small">
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <!-- Project URL -->
                        <div class="col-md-6">
                            <label class="form-label">Live Project URL</label>

                            <input
                                v-model="form.project_url"
                                type="url"
                                class="form-control form-control-sm"
                                placeholder="https://example.com"
                            >

                            <div v-if="form.errors.project_url" class="text-danger small">
                                {{ form.errors.project_url }}
                            </div>
                        </div>

                        <!-- Github URL -->
                        <div class="col-md-6">
                            <label class="form-label">GitHub URL</label>

                            <input
                                v-model="form.github_url"
                                type="url"
                                class="form-control form-control-sm"
                                placeholder="https://github.com/username/project"
                            >

                            <div v-if="form.errors.github_url" class="text-danger small">
                                {{ form.errors.github_url }}
                            </div>
                        </div>

                        <!-- Project Date -->
                        <div class="col-md-6">
                            <label class="form-label">Project Date</label>

                            <input
                                v-model="form.project_date"
                                type="date"
                                class="form-control form-control-sm"
                            >

                            <div v-if="form.errors.project_date" class="text-danger small">
                                {{ form.errors.project_date }}
                            </div>
                        </div>

                        <!-- Sort Order -->
                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>

                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
                                class="form-control form-control-sm"
                            >

                            <div v-if="form.errors.sort_order" class="text-danger small">
                                {{ form.errors.sort_order }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                v-model="form.status"
                                class="form-select form-select-sm"
                                required
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>

                            <div v-if="form.errors.status" class="text-danger small">
                                {{ form.errors.status }}
                            </div>
                        </div>

                        <!-- Featured -->
                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-4 p-2 bg-light rounded border">

                                <div class="form-check form-switch">
                                    <input
                                        v-model="form.is_featured"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="project_is_featured"
                                    >

                                    <label
                                        class="form-check-label fw-medium"
                                        for="project_is_featured"
                                    >
                                        Is Featured
                                    </label>
                                </div>

                            </div>

                            <div v-if="form.errors.is_featured" class="text-danger small">
                                {{ form.errors.is_featured }}
                            </div>
                        </div>

                        <!-- Project Skills -->
                        <div class="col-12">
                            <hr>

                            <label class="form-label fw-semibold">
                                <i class="fa-solid fa-code me-1"></i>
                                Project Skills
                            </label>

                            <div
                                class="border rounded p-3 project_selection_box"
                                :class="{ 'border-danger': form.errors.skills || skillErrors.length }"
                            >
                                <div
                                    v-if="props.skills.length === 0"
                                    class="text-muted text-center py-2"
                                >
                                    No skills available. Please add skills first.
                                </div>

                                <div class="row">
                                    <div
                                        v-for="skill in props.skills"
                                        :key="skill.id"
                                        class="col-md-4 col-sm-6 mb-2"
                                    >
                                        <div class="form-check">
                                            <input
                                                :id="`project-skill-${skill.id}`"
                                                class="form-check-input"
                                                type="checkbox"
                                                :checked="isSkillSelected(skill.id)"
                                                @change="toggleSkill(skill.id)"
                                            >

                                            <label
                                                class="form-check-label"
                                                :for="`project-skill-${skill.id}`"
                                            >
                                                <i
                                                    v-if="skill.icon"
                                                    :class="skill.icon"
                                                    class="me-1"
                                                ></i>

                                                {{ skill.name }}

                                                <small
                                                    v-if="skill.category"
                                                    class="text-muted"
                                                >
                                                    ({{ skill.category }})
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <small class="text-muted d-block mt-2">
                                Selected Skills: {{ form.skills.length }}
                            </small>

                            <div
                                v-if="form.errors.skills"
                                class="text-danger small mt-1"
                            >
                                {{ form.errors.skills }}
                            </div>

                            <div
                                v-for="(error, index) in skillErrors"
                                :key="index"
                                class="text-danger small mt-1"
                            >
                                {{ error }}
                            </div>
                        </div>

                        <!-- Project Images -->
                        <div class="col-12">
                            <hr>

                            <label class="form-label fw-semibold">
                                <i class="fa-regular fa-images me-1"></i>
                                Project Gallery Images
                            </label>

                            <div
                                class="border rounded p-3 project_selection_box"
                                :class="{ 'border-danger': form.errors.images || imageErrors.length }"
                            >
                                <div
                                    v-if="props.media.length === 0"
                                    class="text-muted text-center py-2"
                                >
                                    No images available in Media Library.
                                </div>

                                <div class="row">
                                    <div
                                        v-for="item in props.media"
                                        :key="item.id"
                                        class="col-md-3 col-sm-4 col-6 mb-3"
                                    >
                                        <label
                                            class="project_image_choice"
                                            :class="{ 'selected': isImageSelected(item.id) }"
                                        >
                                            <input
                                                type="checkbox"
                                                class="form-check-input"
                                                :checked="isImageSelected(item.id)"
                                                @change="toggleImage(item)"
                                            >

                                            <img
                                                :src="item.url"
                                                :alt="item.alt_text || item.original_name"
                                                class="project_gallery_thumbnail"
                                            >

                                            <span class="small text-truncate d-block mt-1">
                                                {{ item.original_name }}
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <small class="text-muted d-block mt-2">
                                Selected Images: {{ form.images.length }}
                            </small>

                            <div
                                v-if="form.errors.images"
                                class="text-danger small mt-1"
                            >
                                {{ form.errors.images }}
                            </div>

                            <div
                                v-for="(error, index) in imageErrors"
                                :key="index"
                                class="text-danger small mt-1"
                            >
                                {{ error }}
                            </div>

                            <!-- Selected Image Details -->
                            <div
                                v-if="form.images.length"
                                class="mt-3"
                            >
                                <label class="form-label fw-semibold">
                                    Selected Image Details
                                </label>

                                <div
                                    v-for="(image, index) in form.images"
                                    :key="image.media_id"
                                    class="border rounded p-3 mb-2"
                                >
                                    <div class="row g-2 align-items-center">

                                        <div class="col-md-2 col-4">
                                            <img
                                                v-if="getSelectedMedia(image.media_id)"
                                                :src="getSelectedMedia(image.media_id).url"
                                                class="project_selected_preview"
                                                alt="Selected project image"
                                            >
                                        </div>

                                        <div class="col-md-5 col-8">
                                            <label class="form-label small">
                                                Caption
                                            </label>

                                            <input
                                                v-model="image.caption"
                                                type="text"
                                                class="form-control form-control-sm"
                                                placeholder="Image caption"
                                                maxlength="255"
                                            >
                                        </div>

                                        <div class="col-md-3 col-6">
                                            <label class="form-label small">
                                                Sort Order
                                            </label>

                                            <input
                                                v-model.number="image.sort_order"
                                                type="number"
                                                min="0"
                                                class="form-control form-control-sm"
                                            >
                                        </div>

                                        <div class="col-md-2 col-6 text-end">
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm mt-3"
                                                @click="toggleImage(getSelectedMedia(image.media_id))"
                                            >
                                                <i class="fa-solid fa-trash"></i>
                                                Remove
                                            </button>
                                        </div>

                                    </div>
                                </div>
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
                            :class="props.project
                                ? 'fa-regular fa-pen-to-square'
                                : 'fa-regular fa-floppy-disk'"
                        ></i>

                        &nbsp;

                        {{ form.processing
                            ? 'Processing...'
                            : props.project
                                ? 'Update Project'
                                : 'Save Project'
                        }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</template>

<style scoped>
.project_modal_body {
    padding: 20px;
}

.thumbnail_preview {
    width: 120px;
    height: 80px;
    object-fit: cover;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.project_selection_box {
    max-height: 300px;
    overflow-y: auto;
}

.project_image_choice {
    display: block;
    cursor: pointer;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 8px;
    height: 100%;
}

.project_image_choice.selected {
    border-color: var(--bs-primary);
    background: rgba(var(--bs-primary-rgb), 0.06);
}

.project_gallery_thumbnail {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 4px;
    margin-top: 5px;
}

.project_selected_preview {
    width: 100%;
    height: 65px;
    object-fit: cover;
    border-radius: 4px;
}
</style>
